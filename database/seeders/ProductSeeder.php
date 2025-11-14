<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('vi_VN');
        $products = [];

        // Bảo đảm 12 tháng gần nhất đều có dữ liệu cho biểu đồ thống kê
        for ($monthOffset = 0; $monthOffset < 12; $monthOffset++) {
            $baseDate = Carbon::now()->subMonths($monthOffset);
            $itemsPerMonth = rand(3, 6);

            for ($i = 0; $i < $itemsPerMonth; $i++) {
                $createdAt = (clone $baseDate)
                    ->startOfMonth()
                    ->addDays(rand(0, $baseDate->daysInMonth - 1))
                    ->addHours(rand(0, 23))
                    ->addMinutes(rand(0, 59));

                $products[] = [
                    'name' => 'Sản phẩm ' . $faker->words(rand(2, 3), true),
                    'description' => $faker->realText(160),
                    'price' => $faker->randomFloat(2, 100000, 5000000),
                    'created_at' => $createdAt,
                    'updated_at' => (clone $createdAt)->addDays(rand(0, 5)),
                ];
            }
        }

        DB::table('products')->insert($products);
    }
}

