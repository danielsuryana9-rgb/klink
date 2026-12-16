<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use App\Models\Obat;
use App\Models\PerusahaanAsuransi;
use App\Models\Tindakan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** CRUD generik untuk data master: obat, tindakan, diagnosis, perusahaan asuransi. */
class MasterController extends Controller
{
    // field: [nama, label, tipe, aturan, unik?]
    private function defs(): array
    {
        return [
            'obat' => [
                'model' => Obat::class, 'tabel' => 'obat', 'judul' => 'Obat', 'ikon' => 'pill',
                'desk' => 'Stok obat klinik. Obat dengan stok 0 tetap bisa diresepkan, dokter hanya diberi peringatan.',
                'fields' => [
                    ['kode', 'Kode', 'text', 'required|string|max:20', true],
                    ['nama', 'Nama obat', 'text', 'required|string|max:120'],
                    ['satuan', 'Satuan', 'text', 'required|string|max:20'],
                    ['harga', 'Harga satuan (Rp)', 'number', 'required|integer|min:0'],
                    ['stok', 'Stok', 'number', 'required|integer|min:0'],
                ],
                'kolom' => ['kode', 'nama', 'satuan', 'harga:rp', 'stok:stok'],
            ],
            'tindakan' => [
                'model' => Tindakan::class, 'tabel' => 'tindakan', 'judul' => 'Tindakan', 'ikon' => 'bandage',
                'desk' => 'Tarif tindakan medis. Tindakan yang tidak ditanggung asuransi akan masuk ke tanggungan pasien.',
                'fields' => [
                    ['kode', 'Kode', 'text', 'required|string|max:20', true],
                    ['nama', 'Nama tindakan', 'text', 'required|string|max:160'],
                    ['tarif', 'Tarif (Rp)', 'number', 'required|integer|min:0'],
                    ['ditanggung_asuransi', 'Dapat ditanggung asuransi', 'checkbox', 'boolean'],
                ],
                'kolom' => ['kode', 'nama', 'tarif:rp', 'ditanggung_asuransi:bool'],
            ],
            'diagnosis' => [
                'model' => Diagnosis::class, 'tabel' => 'diagnosis', 'judul' => 'Diagnosis', 'ikon' => 'clipboard',
                'desk' => 'Daftar kode dan nama penyakit yang dipilih dokter saat pemeriksaan.',
                'fields' => [
                    ['kode', 'Kode (ICD-10)', 'text', 'required|string|max:20', true],
                    ['nama', 'Nama diagnosis', 'text', 'required|string|max:160'],
                ],
                'kolom' => ['kode', 'nama'],
            ],
            'asuransi' => [
                'model' => PerusahaanAsuransi::class, 'tabel' => 'perusahaan_asuransi', 'judul' => 'Perusahaan asuransi', 'ikon' => 'shield',
                'desk' => 'Perusahaan asuransi yang polisnya dapat didaftarkan pada data pasien.',
                'fields' => [
                    ['nama', 'Nama perusahaan', 'text', 'required|string|max:120'],
                    ['kontak', 'Kontak', 'text', 'nullable|string|max:120'],
                ],
                'kolom' => ['nama', 'kontak'],
            ],
        ];
    }

    private function def(string $jenis): array
    {
        return $this->defs()[$jenis] ?? abort(404);
    }

    public function index(Request $r, string $jenis)
    {
        $def = $this->def($jenis);
        $q = trim((string) $r->query('q'));
        $model = $def['model'];
        $kolomCari = $def['fields'][0][0] === 'kode' ? ['kode', 'nama'] : ['nama'];
        $rows = $model::query()
            ->when($q, function ($x) use ($q, $kolomCari) {
                $x->where(function ($y) use ($q, $kolomCari) {
                    foreach ($kolomCari as $c) {
                        $y->orWhere($c, 'like', "%$q%");
                    }
                });
            })
            ->orderBy($kolomCari[0] === 'kode' ? 'kode' : 'nama')->paginate(15)->withQueryString();

        return view('master.index', compact('jenis', 'def', 'rows', 'q'));
    }

    public function create(string $jenis)
    {
        $def = $this->def($jenis);

        return view('master.form', ['jenis' => $jenis, 'def' => $def, 'row' => new ($def['model'])()]);
    }

    public function edit(string $jenis, int $id)
    {
        $def = $this->def($jenis);

        return view('master.form', ['jenis' => $jenis, 'def' => $def, 'row' => $def['model']::findOrFail($id)]);
    }

    private function validasi(Request $r, array $def, ?int $id): array
    {
        $rules = [];
        foreach ($def['fields'] as $f) {
            $aturan = explode('|', $f[3]);
            if (! empty($f[4])) {
                $aturan[] = Rule::unique($def['tabel'], $f[0])->ignore($id);
            }
            $rules[$f[0]] = $aturan;
        }
        $data = $r->validate($rules);
        foreach ($def['fields'] as $f) {
            if ($f[2] === 'checkbox') {
                $data[$f[0]] = $r->boolean($f[0]);
            }
        }

        return $data;
    }

    public function store(Request $r, string $jenis)
    {
        $def = $this->def($jenis);
        $def['model']::create($this->validasi($r, $def, null));

        return redirect()->route('master.index', $jenis)->with('success', $def['judul'] . ' ditambahkan.');
    }

    public function update(Request $r, string $jenis, int $id)
    {
        $def = $this->def($jenis);
        $def['model']::findOrFail($id)->update($this->validasi($r, $def, $id));

        return redirect()->route('master.index', $jenis)->with('success', 'Perubahan tersimpan.');
    }

    public function destroy(string $jenis, int $id)
    {
        $def = $this->def($jenis);

        return $this->aksi(fn () => $def['model']::findOrFail($id)->delete(), 'Data dihapus.');
    }
}
