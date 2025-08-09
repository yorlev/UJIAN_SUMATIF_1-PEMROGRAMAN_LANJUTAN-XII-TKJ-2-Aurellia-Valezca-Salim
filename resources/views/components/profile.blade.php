@props (['id', 'username', 'nama', 'kelas', 'hobi', 'foto', 'deskripsi'])

<style>
    .container{
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        flex-wrap: wrap;

    }
    .foto{
        width: 10rem;
        height: 10rem;
        border-radius: 10px;
    }
    .buton{
        display: flex;
        justify-content: center;
        align-items: center;
        border: none;
        border-radius: 5px;
        gap: 2rem;
        width: 18rem;
        height: 3rem;
    }

    .buton:hover{
        cursor: pointer;
        transition: ease-in-out 0.2s;
        color: white;
    }
</style>

<div class="container">
    <img class="foto"src="{{ $foto }}" alt="">
    <p>{{ $username }}</p>
    <h3>{{ $nama }}</h3>
    <p>{{ $kelas. "|" .$hobi}}</p>
    <p>{{ $deskripsi }}</p>
    <div class="buton">
        <x-button backgroundcolor="#B9EABB">Edit Profile</x-button>
        <x-button backgroundcolor="#9FCE66">Delete Account</x-button>
    </div>
</div>