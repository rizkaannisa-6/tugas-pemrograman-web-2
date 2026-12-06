<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <a class="btn btn-warning mb-3" href="{{ route('dokter.index') }}" role="button">
        Back To Dokter</a>

    <ul class="list-group">

        <li class="list-group-item"><strong>Nama : </strong>{{ $dokters->nama_dokter }}</li>
        <li class="list-group-item"><strong>Nomor SIP : </strong>{{ $dokters->nomor_sip }}</li>
        <li class="list-group-item"><strong>Spesialisasi : </strong>{{ $dokters->spesialisasi }}</li>
        <li class="list-group-item"><strong>Nomor HP : </strong>{{ $dokters->no_hp }}</li>
        <li class="list-group-item"><strong>Alamat : </strong>{{ $dokters->alamat }}</li>
        <li class="list-group-item"><strong>Status : </strong>{{ $dokters->status }}</li>
    </ul>

</x-app>
