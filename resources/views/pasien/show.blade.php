<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <a class="btn btn-warning mb-3" href="{{ route('pasien.index') }}" role="button">
        Back To Pasien</a>

    <ul class="list-group">

        <li class="list-group-item"><strong>No Rekam Medis : </strong>{{ $pasiens->no_rekam_medis }}</li>
        <li class="list-group-item"><strong>Nama : </strong>{{ $pasiens->nama_pasien }}</li>
        <li class="list-group-item"><strong>Jenis Kelamin : </strong>{{ $pasiens->jenis_kelamin }}</li>
        <li class="list-group-item"><strong>Tanggal Lahir :
            </strong>{{ \Carbon\Carbon::parse($pasiens->tanggal_lahir)->format('d-m-Y') }}
        </li>
        <li class="list-group-item"><strong>Alamat : </strong>{{ $pasiens->alamat }}</li>
        <li class="list-group-item"><strong>No Telepon : </strong>{{ $pasiens->no_telepon }}</li>
        <li class="list-group-item"><strong>Golongan Darah : </strong>{{ $pasiens->golongan_darah }}</li>

    </ul>

</x-app>
