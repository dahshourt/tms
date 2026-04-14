<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateCategoryForSpecificCRsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Create a new category "Vendor" if it doesn't exist, and get its ID
        $vendorCategory = DB::table('categories')->where('name', 'Vendor')->first();
        
        if ($vendorCategory) {
            $vendorCategoryId = $vendorCategory->id;
        } else {
            // Insert the new category and retrieve its ID
            // Make sure to add any other required fields by your database schema if necessary
            $vendorCategoryId = DB::table('categories')->insertGetId([
                'name' => 'Vendor',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Update category_id to the newly created Vendor category ID for specific CRs
        DB::statement("
            UPDATE change_request
            SET category_id = {$vendorCategoryId}
            WHERE cr_no IN ('2079', '2081');
        ");

        // 3. Update category_id to 1 for the remaining CRs
        DB::statement("
            UPDATE change_request
            SET category_id = 1
            WHERE cr_no IN (
                '6155', '6161', '6162', '6163', '6164', '6165', '6169', '6171', '6172', '6173',
                '6174', '6176', '6177', '6179', '6181', '6182', '6184', '6186', '6188', '6189',
                '6192', '6193', '6194', '6196', '6197', '6198', '6199', '6201', '6204', '6207',
                '6209', '6217', '6220', '6223', '6226', '6227', '6228', '2085',
                '2088', '2089', '2090', '2092', '2094', '2095', '2096', '2097', '2098', '2099',
                '2101', '2103', '2104', '2105', '2110', '2111'
            );
        ");
    }
}
