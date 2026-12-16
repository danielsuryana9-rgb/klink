<?php

namespace App\Http\Controllers;

use DomainException;
use Illuminate\Database\QueryException;

abstract class Controller
{
    /** Jalankan aksi; DomainException (aturan bisnis) ditampilkan sebagai pesan error. */
    protected function aksi(callable $fn, ?string $sukses = null, $ke = null)
    {
        try {
            $hasil = $fn();
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (QueryException $e) {
            return back()->withInput()->with('error', 'Data tidak bisa disimpan atau dihapus karena masih dipakai data lain.');
        }

        $resp = $ke ? redirect($ke) : back();
        if ($sukses) {
            $resp->with('success', $sukses);
        }
        if (is_array($hasil) && ! empty($hasil)) {
            $resp->with('warning', implode(' ', $hasil));
        }

        return $resp;
    }
}
