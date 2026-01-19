<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Status;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        

        User::create([
            'firstname'=>'admin',
            'lastname'=>'admin',
            'middlename'=>'admin',
            'email'=>'admin@example.com',
            'login'=>'admin',
            'password'=>Hash::make('admin2025'),
            'tel'=>'+79999999999',
            'role'=>'admin',
        ]);
    }
}
