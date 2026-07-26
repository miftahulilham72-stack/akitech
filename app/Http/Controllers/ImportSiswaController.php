<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SiswaImport;

class ImportSiswaController extends Controller
{
    // TAMPILAN HALAMAN IMPORT
    public function index()
    {
        return view('guru.import');
    }

    // PROSES IMPORT
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            Excel::import(new SiswaImport, $request->file('file'));
            return redirect()->back()->with('success', '✅ Data siswa berhasil diimport!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', '❌ Gagal import data: ' . $e->getMessage());
        }
    }
}