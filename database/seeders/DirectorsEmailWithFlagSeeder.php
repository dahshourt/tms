<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DirectorsEmailWithFlagSeeder extends Seeder
{
    public function run()
    {
        $directors = [
            [
                'user_name' => 'Emil Toma',
                'email' => 'emil.toma@te.eg',
                'cr_director_approval' => 1,
                'status' => 1,
            ],
            [
                'user_name' => 'Yasser Fouad',
                'email' => 'yasser.fouad@te.eg',
                'cr_director_approval' => 1,
                'status' => 1,
            ],
            [
                'user_name' => 'Mohamed Ebrahem',
                'email' => 'mohamed.ebrahem@te.eg',
                'cr_director_approval' => 1,
                'status' => 1,
            ],
            [
                'user_name' => 'Mostafa Amer',
                'email' => 'mostafa.amer@te.eg',
                'cr_director_approval' => 0,
                'status' => 1,
            ],
        ];

        foreach ($directors as $director) {
            DB::table('directors')->updateOrInsert(
                ['email' => $director['email']], // condition
                array_merge($director, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}