<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DirectorsSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'name' => 'Emil Toma',
                'user_name' => 'emil.toma',
                'email' => 'emil.toma@te.eg',
            ],
            [
                'name' => 'Yasser.Fouad',
                'user_name' => 'Yasser.Fouad',
                'email' => 'yasser.fouad@te.eg',
            ],
            [
                'name' => 'mohamed samir ebrahem',
                'user_name' => 'mohamed.ebrahem',
                'email' => 'mohamed.ebrahem@te.eg',
            ],
            [
                'name' => 'mostafa.amer',
                'user_name' => 'mostafa.amer',
                'email' => 'mostafa.amer@te.eg',
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']], // unique check
                [
                    'name' => $user['name'],
                    'user_name' => $user['user_name'],
                    'email_verified_at' => null,
                    'password' => null,
                    //'two_factor_secret' => null,
                    //'two_factor_recovery_codes' => null,
                    //'two_factor_confirmed_at' => null,
                    'user_type' => 1,
                    'default_group' => 19,
                    'active' => 1,
                    'remember_token' => null,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                    'last_login' => null,
                    'role_id' => null,
                    'unit_id' => null,
                    'department_id' => null,
                    'flag' => null,
                    'man_power' => null,
                    'failed_attempts' => 1,
                ]
            );
        }
    }
}