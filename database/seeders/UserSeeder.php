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
            'firstname' => 'Abdul Rauf',
            'lastname'  => 'Sultan',
            'email'=>"admin@mail.com",  
            'password'=>bcrypt("root@admin"),  // encriptado con bcrypt
            'role_id'=>Role::ADMIN                     ,// admin, teacher o student
        ],
        [
            'firstname' => 'John',
            'lastname'  => 'Doe',
            'email'=>"test@mail.com",  
            'password'=>bcrypt("password"),  // encriptado con bcrypt
            'role_id'=>Role::USER                     ,// admin, teacher o student
        ],
        
    );
    }
}
