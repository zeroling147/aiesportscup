<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 修复错误的地区名称
        Region::where('id', 12)->update([
            'name' => 'Asia',
            'description' => 'Asian region'
        ]);

        // 添加更多亚洲地区选项
        $regions = [
            ['name' => 'China', 'description' => 'China region'],
            ['name' => 'Southeast Asia', 'description' => 'Southeast Asian region'],
            ['name' => 'South Asia', 'description' => 'South Asian region'],
            ['name' => 'Middle East', 'description' => 'Middle East region'],
        ];

        foreach ($regions as $region) {
            Region::firstOrCreate(
                ['name' => $region['name']],
                ['description' => $region['description']]
            );
        }

        $this->command->info('Regions updated successfully!');
    }
}