<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\PerusahaanAsuransi;
use App\Models\PolisAsuransi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PasienController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->query('q'));
        $pasien = Pasien::withCount('kunjungan')
            ->when($q, fn ($x) => $x->where(fn ($y) => $y->where('nama', 'like', "%$q%")->orWhere('no_identitas', 'like', "%$q%")))
            ->orderBy('nama')->paginate(12)->withQueryString();

        return view('pasien.index', compact('pasien', 'q'));
    }

    public function create(Request $r)
    {
        return view('pasien.form', ['pasien' => new Pasien(['no_identitas' => $r->query('no_identitas')]), 'kembali' => $r->query('kembali')]);
    }

    private function rules(?int $id = null): array
    {
        return [
            'no_identitas' => ['required', 'string', 'max:30', Rule::unique('pasien', 'no_identitas')->ignore($id)],
            'nama' => 'required|string|max:120',
            'jenis_kelamin' => 'required|in:L,P',
            'tgl_lahir' => 'required|date|before_or_equal:today',
            'alamat' => 'nullable|string|max:300',
            'no_telp' => 'nullable|string|max:20',
            'alergi' => 'nullable|string|max:300',
        ];
    }

    public function store(Request $r)
    {
        $pasien = Pasien::create($r->validate($this->rules()));

        if ($r->input('kembali') === 'pendaftaran') {
            return redirect()->route('pendaftaran.index', ['no_identitas' => $pasien->no_identitas])
                ->with('success', "Data pasien {$pasien->nama} dibuat. Lanjutkan memilih dokter.");
        }

        return redirect()->route('pasien.show', $pasien)->with('success', 'Pasien baru tersimpan.');
    }

    public function show(Pasien $pasien)
    {
        $pasien->load(['polis.perusahaan', 'kunjungan' => fn ($q) => $q->with('dokter')->orderByDesc('tanggal')->orderByDesc('id')]);
        $perusahaan = PerusahaanAsuransi::orderBy('nama')->get();

        return view('pasien.show', compact('pasien', 'perusahaan'));
    }

    public function edit(Pasien $pasien)
    {
        return view('pasien.form', ['pasien' => $pasien, 'kembali' => null]);
    }

    public function update(Request $r, Pasien $pasien)
    {
        $pasien->update($r->validate($this->rules($pasien->id)));

        return redirect()->route('pasien.show', $pasien)->with('success', 'Data pasien diperbarui.');
    }

    public function simpanPolis(Request $r, Pasien $pasien)
    {
        $data = $r->validate([
            'perusahaan_asuransi_id' => 'required|exists:perusahaan_asuransi,id',
            'no_polis' => 'required|string|max:40',
            'prioritas' => ['required', 'in:Primer,Sekunder', Rule::unique('polis_asuransi', 'prioritas')->where('pasien_id', $pasien->id)],
            'persen_tanggungan' => 'required|integer|min:1|max:100',
            'plafon' => 'nullable|integer|min:0',
            'menanggung' => 'required|array|min:1',
            'menanggung.*' => 'in:Daftar,Periksa,Tindakan,Obat',
            'berlaku_sampai' => 'nullable|date',
        ], ['prioritas.unique' => 'Pasien sudah punya polis dengan prioritas ini.']);

        $data['menanggung'] = implode(',', $data['menanggung']);
        $data['plafon'] = $data['plafon'] ?: null;
        $pasien->polis()->create($data);

        return back()->with('success', 'Polis asuransi ditambahkan.');
    }

    public function hapusPolis(PolisAsuransi $polis)
    {
        return $this->aksi(fn () => $polis->delete(), 'Polis dihapus.');
    }
}
