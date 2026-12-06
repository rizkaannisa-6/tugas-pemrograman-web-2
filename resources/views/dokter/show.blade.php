<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <a class="btn btn-warning mb-3" href="{{ route('dokter.index') }}" role="button">
        Back To Dokter</a>

    <ul class="list-group">

        <li class="list-group-item">Nama : {{ $dokters->nama_dokter }}</li>
        <li class="list-group-item">Nomor SIP : {{ $dokters->nomor_sip }}</li>
        <li class="list-group-item">Spesialisasi : {{ $dokters->spesialisasi }}</li>
        <li class="list-group-item">Nomor HP : {{ $dokters->no_hp }}</li>
        <li class="list-group-item">Alamat : {{ $dokters->alamat }}</li>
        <li class="list-group-item">Status : {{ $dokters->status }}</li>

        @foreach ($dokters->pemeriksaans as $pemeriksaan)
            <li class="list-group-item">{{ $pemeriksaan->nama_pemeriksaan }}</li>
        @endforeach

    </ul>

</x-app>
