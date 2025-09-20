<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeasonsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $season_names = [
            '春',
            '夏',
            '秋',
            '冬'
        ];

        foreach ($season_names as $season_name) {
            $param = [
                'name' => $season_name
            ];
            DB::table('seasons')->insert($param);
        }
    }
}
