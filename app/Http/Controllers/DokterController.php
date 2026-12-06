<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dokter.index', [
            'title' => 'Dokter',
            'dokters' => Dokter::with('pemeriksaans')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dokter.create', ['title' => 'Create Dokter']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'nama_dokter' => 'required',
        'nomor_sip' => 'required|regex:/^SIP-\d{8}$/',
        'spesialisasi' => 'required',
        'no_hp' => 'required|numeric|digits:12',
        'alamat' => 'required',
        'status' => 'required',
    ],
    [
        'nama_dokter.required' => 'Nama Dokter wajib diisi',
        'nomor_sip.required' => 'Nomor SIP wajib diisi',
        'nomor_sip.regex' => 'Nomor SIP harus memiliki format SIP-########',
        'spesialisasi.required' => 'Spesialisasi wajib diisi',
        'no_hp.required' => 'No HP wajib diisi',
        'no_hp.numeric' => 'No HP wajib berupa angka',
        'no_hp.digits' => 'No HP harus memiliki 12 digit',
        'alamat.required' => 'Alamat wajib diisi',
        'status.required' => 'Status wajib diisi',
    ]);


    Dokter::create($validated);
    return to_route('dokter.index')->withSuccess('Data dokter berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dokter $dokter)
    {
        return view('dokter.show', [
            'title' => 'Detail Dokter '.$dokter->nama_dokter,
            'dokters' => $dokter,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dokter $dokter)
    {
            return view('dokter.edit', [
            'title' => 'Edit Dokter',
            'dokter' => $dokter,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dokter $dokter)
    {
        $validated = $request->validate([
        'nama_dokter' => 'required',
        'nomor_sip' => 'required|regex:/^SIP-\d{8}$/',
        'spesialisasi' => 'required',
        'no_hp' => 'required|numeric|digits:12',
        'alamat' => 'required',
        'status' => 'required',
    ],
    [
        'nama_dokter.required' => 'Nama Dokter wajib diisi',
        'nomor_sip.required' => 'Nomor SIP wajib diisi',
        'nomor_sip.regex' => 'Nomor SIP harus memiliki format SIP-########',
        'spesialisasi.required' => 'Spesialisasi wajib diisi',
        'no_hp.required' => 'No HP wajib diisi',
        'no_hp.numeric' => 'No HP wajib berupa angka',
        'no_hp.digits' => 'No HP harus memiliki 12 digit',
        'alamat.required' => 'Alamat wajib diisi',
        'status.required' => 'Status wajib diisi',
    ]);

    $dokter->update($validated);
    return to_route('dokter.index')->withSuccess('Data dokter berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dokter $dokter)
    {
        $dokter->delete();
        return to_route('dokter.index')->withSuccess('Data dokter berhasil dihapus');
    }
}
