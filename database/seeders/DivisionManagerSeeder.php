<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DivisionManagerSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'name' => 'walid.elsherif',
                'user_name' => 'walid.elsherif',
                'email' => 'walid.elsherif@te.eg',
                'email_verified_at' => null,
                'password' => null,
                'user_type' => 1,
                'default_group' => 19,
                'active' => 1,
                'remember_token' => null,
                'last_login' => null,
                'role_id' => null,
                'unit_id' => null,
                'department_id' => null,
                'flag' => null,
                'man_power' => null,
                'failed_attempts' => 1,
            ],
            [
                'name' => 'mohga.mohamed',
                'user_name' => 'mohga.mohamed',
                'email' => 'mohga.mohamed@te.eg',
                'email_verified_at' => null,
                'password' => null,
                'user_type' => 1,
                'default_group' => 19,
                'active' => 1,
                'remember_token' => null,
                'last_login' => null,
                'role_id' => null,
                'unit_id' => null,
                'department_id' => null,
                'flag' => null,
                'man_power' => null,
                'failed_attempts' => 1,
            ],
            [
                'name' => 'mohamed.samier',
                'user_name' => 'mohamed.samier',
                'email' => 'mohamed.samier@te.eg',
                'email_verified_at' => null,
                'password' => null,
                'user_type' => 1,
                'default_group' => 19,
                'active' => 1,
                'remember_token' => null,
                'last_login' => null,
                'role_id' => null,
                'unit_id' => null,
                'department_id' => null,
                'flag' => null,
                'man_power' => null,
                'failed_attempts' => 1,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']], // check وجود
                array_merge($user, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}