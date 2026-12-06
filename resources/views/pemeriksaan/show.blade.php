<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <a class="btn btn-warning mb-3" href="{{ route('pemeriksaan.index') }}" role="button">
        Back To Pemeriksaan</a>

    <ul class="list-group">

        <li class="list-group-item"><strong>Nama Dokter : </strong>{{ $pemeriksaan->dokter->nama_dokter }}</li>
        <li class="list-group-item"><strong>Nomor SIP : </strong>{{ $pemeriksaan->dokter->nomor_sip }}</li>
        <li class="list-group-item"><strong>Nama Pasien : </strong>{{ $pemeriksaan->pasien->nama_pasien }}</li>
        <li class="list-group-item"><strong>No Rekam Medis : </strong>{{ $pemeriksaan->pasien->no_rekam_medis }}</li>
        <li class="list-group-item"><strong>Tanggal Pemeriksaan : </strong>
            {{ \Carbon\Carbon::parse($pemeriksaan->tanggal_pemeriksaan)->format('d-m-Y') }}</li>
        <li class="list-group-item"><strong>Keluhan : </strong>{{ $pemeriksaan->keluhan }}</li>
        <li class="list-group-item"><strong>Diagnosis : </strong>{{ $pemeriksaan->diagnosis }}</li>
        <li class="list-group-item"><strong>Tindakan : </strong>{{ $pemeriksaan->tindakan }}</li>
        <li class="list-group-item"><strong>Biaya : </strong>Rp
            {{ number_format((float) $pemeriksaan->biaya, 0, ',', '.') }}</li>
        <li class="list-group-item"><strong>Catatan : </strong>{{ $pemeriksaan->catatan }}</li>
    </ul>

</x-app>
