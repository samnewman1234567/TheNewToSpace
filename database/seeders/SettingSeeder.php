<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         $defaults = [
            ['key' => 'site_name_en', 'value' => 'ToSpace', 'type' => 'text'],
            ['key' => 'site_logo', 'value' => null, 'type' => 'image'],
            ['key' => 'maintenance_mode', 'value' => 'off', 'type' => 'boolean'],
            ['key' => 'pagination_limit', 'value' => '10', 'type' => 'number'],
        ];

        foreach ($defaults as $item) {
            Setting::updateOrCreate(['key' => $item['key']], $item);
        }
    }
}
