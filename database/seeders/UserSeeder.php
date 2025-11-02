<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'phone' => '254716002152',
                'name' => 'Michael Njoroge',
                'balance' => 1500.00,
            ],
            [
                'phone' => '254701968516',
                'name' => 'Lilian Nyambura',
                'balance' => 500.00,
            ],
            [
                'phone' => '254712345678',
                'name' => 'John Doe',
                'balance' => 1000.00,
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
