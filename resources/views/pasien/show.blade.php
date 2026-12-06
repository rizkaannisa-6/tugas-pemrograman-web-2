<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <a class="btn btn-warning mb-3" href="{{ route('pasien.index') }}" role="button">
        Back To Pasien</a>

    <ul class="list-group">

        <li class="list-group-item">No Rekam Medis : {{ $pasiens->no_rekam_medis }}</li>
        <li class="list-group-item">Nama : {{ $pasiens->nama_pasien }}</li>
        <li class="list-group-item">Jenis Kelamin : {{ $pasiens->jenis_kelamin }}</li>
        <li class="list-group-item">Tanggal Lahir : {{ \Carbon\Carbon::parse($pasiens->tanggal_lahir)->format('d-m-Y') }}
        </li>
        <li class="list-group-item">Alamat : {{ $pasiens->alamat }}</li>
        <li class="list-group-item">No Telepon : {{ $pasiens->no_telepon }}</li>
        <li class="list-group-item">Golongan Darah : {{ $pasiens->golongan_darah }}</li>

        @foreach ($pasiens->pemeriksaans as $pemeriksaan)
            <li class="list-group-item">{{ $pemeriksaan->nama_pemeriksaan }}</li>
        @endforeach


    </ul>

</x-app>
