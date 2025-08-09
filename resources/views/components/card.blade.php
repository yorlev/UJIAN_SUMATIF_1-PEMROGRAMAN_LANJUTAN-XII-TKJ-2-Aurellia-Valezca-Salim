@props(['id'])
@props(['username'])
@props(['nama'])
@props(['kelas'])
@props(['hobi'])
@props(['foto'])
@props(['deskripsi'])

<style>
    .outer {
        border: 2px solid;
        display: flex;
        flex-direction: column; 
        width: 24rem;
        border-radius: 10px;
        padding: 1rem; 
        gap: 1rem; 
    }

    .header {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .foto {
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        object-fit: cover;
    }

    .nama p {
        margin: 0;
    }

    .desc {
        text-align: left;
    }
     a{
        color: black;
        text-decoration: none;
    }
    a:hover{
        background-color: #B7D5B8;
        transition: ease-in-out 0.2s;
        cursor: pointer;
    }

</style>

<a href="{{ route('students.show', $id) }}" class="outer">
    <div class="inside">
        <div class="header">
                <img class="foto" src="{{ $foto }}" alt="">
                <div class="nama">
                    <p>{{ $username }}</p>
                    <p>{{ $nama }}</p>
                </div>
        </div>
            <div class="desc">
                <p>{{ $deskripsi }}</p>
            </div>
    </div>
</a>