<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BannersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('banner_groups')->insert([
            ['name' => 'Large', 'max_active' => 3, 'price' => 3],
            ['name' => 'Medium', 'max_active' => 4, 'price' => 2],
            ['name' => 'Small', 'max_active' => 4, 'price' => 1],
        ]);
    }
}
