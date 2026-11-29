<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'Pelanggan1',
            'email'=>'customer1@mail.com',
            'password'=>Hash::make('12345678'),
            'alamat'=>'Jl. Srikandi',
            'nohp'=>'088765432101'
        ]);
        User::create([
            'name'=>'Pelanggan2',
            'email'=>'customer2@mail.com',
            'password'=>Hash::make('87654321'),
            'alamat'=>'Jl. Tambusai',
            'nohp'=>'081234567811'
        ]);
    }
}
