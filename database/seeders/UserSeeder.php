<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'firstname' => 'John',
            'lastname'  => 'Price',
            'email'=>"admin@mail.com",  
            'password'=>bcrypt("root@admin"),  // encriptado con bcrypt
            'email_verified_at' => now(),
            'role_id'=>Role::ADMIN                     ,// admin, teacher o student
        ]);
        User::create([
            'firstname' => 'John',
            'lastname'  => 'Doe',
            'email'=>"test@mail.com",  
            'password'=>bcrypt("password"),  // encriptado con bcrypt
            'email_verified_at' => null,
            'role_id'=>Role::USER                     ,// admin, teacher o student
        ],);
        User::create(
            [
                'firstname' => 'Juan',
                'lastname'  => 'Dela Cruz',
                'email'=>"test2@mail.com",  
                'password'=>bcrypt("password"),  // encriptado con bcrypt
                'email_verified_at' => null,
                'role_id'=>Role::USER                     ,// admin, teacher o student
            ],
        );
        
    }
}
