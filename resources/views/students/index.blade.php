@extends('layout.app')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    body {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        background: url('https://images.pexels.com/photos/709552/pexels-photo-709552.jpeg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
    .luaran{
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        border: 2px ;
        height: 33rem;
        width: 66rem;
        border-radius: 10px;
        gap: 1rem;
        box-shadow: 0px 4px 15px rgba(255, 255, 255, 0.2), 
                    0px 8px 30px rgba(255, 255, 255, 0.1);
        background-color: white;
        opacity: 0.95;
    }
</style>
</head>
<body>
    
</body>
</html>


<div class="luaran">
    @foreach($students as $student)
    <x-card id="{{ $student['id'] }}"
        username="{{ $student['username'] }}"
        nama="{{ $student['nama'] }}"
        foto="{{ $student['foto'] }}"
        deskripsi="{{ $student['deskripsi'] }}">
    </x-card>
    @endforeach
</div>
@endsection