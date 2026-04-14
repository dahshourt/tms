<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeleteChangeRequestStatusesSeeder extends Seeder
{
    public function run()
    {
        DB::table('change_request_statuses')
            ->whereIn('id', [3178])
            ->delete();
    }
}