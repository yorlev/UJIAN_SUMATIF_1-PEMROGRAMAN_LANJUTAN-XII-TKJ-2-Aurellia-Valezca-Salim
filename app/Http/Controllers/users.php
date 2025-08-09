<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class users extends Controller
{
    public $students= [
            [
        'id' => 1,
        'username' => 'andi_tkj',
        'nama' => 'Andi Pratama',
        'kelas' => '12 TKJ 1',
        'hobi' => 'Futsal',
        'foto' => 'https://i.pinimg.com/736x/53/64/2c/53642c8cbcba13ab374f0ae72f117ad3.jpg',
        'deskripsi' => 'Saya senang berolahraga dan bercita-cita menjadi atlet profesional.'
    ],
    [
        'id' => 2,
        'username' => 'bella_code',
        'nama' => 'Bella Arumsari',
        'kelas' => '12 TKJ 1',
        'hobi' => 'Ngoding',
        'foto' => 'https://i.pinimg.com/736x/3b/be/fb/3bbefb0adec16c2abd6acc9d72383a4b.jpg',
        'deskripsi' => 'Saya suka mempelajari bahasa pemrograman dan ingin menjadi software engineer.'
    ],
    [
        'id' => 3,
        'username' => 'cika_dance',
        'nama' => 'Cika Ramadhani',
        'kelas' => '12 TKJ 1',
        'hobi' => 'Menari',
        'foto' => 'https://i.pinimg.com/736x/8a/38/ac/8a38ac771355c39ce9208cbd065f7b65.jpg',
        'deskripsi' => 'Menari adalah cara saya mengekspresikan diri dan semangat.'
    ],
    [
        'id' => 4,
        'username' => 'dani_design',
        'nama' => 'Dani Saputra',
        'kelas' => '12 TKJ 1',
        'hobi' => 'Desain Grafis',
        'foto' => 'https://i.pinimg.com/736x/3b/82/57/3b8257d87ce6d9d9a597715e15f92484.jpg',
        'deskripsi' => 'Saya senang membuat desain yang estetik dan fungsional.'
    ]
];
    public function index(){
        return view('students.index', [
            'students'=>$this->students,
        ]);
    }

    public function show($id){
        $result = array_filter($this->students, function($item) use ($id){
            return $item['id'] == $id;
        });
        $student = reset($result);
            return view('students.show', [
                'students'=> $this->students,
                'student'=>$student,
                'id'=>$id,
            ]);
    }
}
