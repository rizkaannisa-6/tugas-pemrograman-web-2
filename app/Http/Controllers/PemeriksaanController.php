<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use Illuminate\Http\Request;

class PemeriksaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pemeriksaan.index', [
            'title' => 'Pemeriksaan',
            'pemeriksaans' => Pemeriksaan::with('dokter', 'pasien')->latest('tanggal_pemeriksaan')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dokters = Dokter::orderBy('nama')->get();
        $pasiens = Pasien::orderBy('nama')->get();

        return view('pemeriksaan.create', ['title' => 'Create Pemeriksaan'], compact('dokters', 'pasiens'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'dokter_id' => 'required',
        'pasien_id' => 'required',
        'tanggal_pemeriksaan' => 'required',
        'keluhan' => 'required',
        'diagnosis' => 'required',
        'tindakan' => 'required',
        'biaya' => 'required|numeric|min:10000',
        'catatan' => 'required',
    ],
    [
        'dokter_id.required' => 'Nama Dokter wajib diisi',
        'pasien_id.required' => 'Nama Pasien wajib diisi',
        'tanggal_pemeriksaan.required' => 'Tanggal Pemeriksaan wajib diisi',
        'keluhan.required' => 'Keluhan wajib diisi',
        'diagnosis.required' => 'Diagnosis wajib diisi',
        'tindakan.required' => 'Tindakan wajib diisi',
        'biaya.required' => 'Biaya wajib diisi',
        'biaya.numeric' => 'Biaya harus berupa angka',
        'biaya.min' => 'Biaya minimal adalah 10.000',
        'catatan.required' => 'Catatan wajib diisi',
    ]);


    Pemeriksaan::create($validated);
    return to_route('pemeriksaan.index')->withSuccess('Data pemeriksaan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pemeriksaan $pemeriksaan)
    {
        return view('pemeriksaan.show', [
            'title' => 'Detail Pemeriksaan '. $pemeriksaan->pasien->nama_pasien,
            'dokter' => $pemeriksaan->dokter,
            'pasien' => $pemeriksaan->pasien,
            'pemeriksaan' => $pemeriksaan,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pemeriksaan $pemeriksaan)
    {
        $dokters = Dokter::orderBy('nama')->get();
        $pasiens = Pasien::orderBy('nama')->get();

        return view('Pemeriksaan.edit', [
            'title' => 'Edit Pemeriksaan',
            'pemeriksaan' => $pemeriksaan,
            'dokters' => $dokters,
            'pasiens' => $pasiens,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pemeriksaan $pemeriksaan)
    {
        $validated = $request->validate([
        'dokter_id' => 'required',
        'pasien_id' => 'required',
        'tanggal_pemeriksaan' => 'required',
        'keluhan' => 'required',
        'diagnosis' => 'required',
        'tindakan' => 'required',
        'biaya' => 'required|numeric|min:10000',
        'catatan' => 'required',
    ],
    [
        'dokter_id.required' => 'Nama Dokter wajib diisi',
        'pasien_id.required' => 'Nama Pasien wajib diisi',
        'tanggal_pemeriksaan.required' => 'Tanggal Pemeriksaan wajib diisi',
        'keluhan.required' => 'Keluhan wajib diisi',
        'diagnosis.required' => 'Diagnosis wajib diisi',
        'tindakan.required' => 'Tindakan wajib diisi',
        'biaya.required' => 'Biaya wajib diisi',
        'biaya.numeric' => 'Biaya harus berupa angka',
        'biaya.min' => 'Biaya minimal adalah 10.000',
        'catatan.required' => 'Catatan wajib diisi',
    ]);

    $pemeriksaan->update($validated);
    return to_route('pemeriksaan.index')->withSuccess('Data pemeriksaan berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pemeriksaan $pemeriksaan)
    {
        $pemeriksaan->delete();
        return to_route('pemeriksaan.index')->withSuccess('Data pemeriksaan berhasil dihapus');
    }
}
