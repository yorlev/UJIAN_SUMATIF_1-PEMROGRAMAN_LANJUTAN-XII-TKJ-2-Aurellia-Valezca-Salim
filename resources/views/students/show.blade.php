@extends('layout.app')
@section('content')

    <x-profile id="{{ $student['id'] }}"
        username="{{ $student['username'] }}"
        nama="{{ $student['nama'] }}"
        foto="{{ $student['foto'] }}"
        kelas="{{ $student['kelas'] }}"
        hobi="{{ $student['hobi'] }}"
        deskripsi="{{ $student['deskripsi'] }}">
    </x-profile>

@endsection