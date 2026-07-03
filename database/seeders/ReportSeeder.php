<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['Proses', 'Verifikasi', 'Selesai', 'Gagal'];
        $startDate = Carbon::now()->subYears(3)->startOfDay();
        $endDate = Carbon::now()->startOfDay();

        $faker = \Faker\Factory::create('id_ID');

        echo "Mulai generate data dari " . $startDate->toDateString() . " sampai " . $endDate->toDateString() . PHP_EOL;

        while ($startDate <= $endDate) {
            $dailyCount = rand(1, 100);
            $batch = [];

            for ($i = 0; $i < $dailyCount; $i++) {
                $randomMinutes = rand(0, 1439);
                $randomDateTime = $startDate->copy()->addMinutes($randomMinutes);

                $batch[] = [
                    'name' => $faker->name(),
                    'category' => $faker->randomElement([
                        'Akademik',
                        'Teknologi',
                        'Saran dan Prasarana',
                        'Perpustakaan',
                        'Kesiswaan',
                        'Bimbingan Konseling',
                        'Lainnya',
                    ]),
                    'message' => $faker->sentence(),
                    'status' => $statuses[array_rand($statuses)],
                    'kode_laporan' => strtoupper(Str::random(10)),
                    'created_at' => $randomDateTime,
                    'updated_at' => $randomDateTime,
                ];
            }

            DB::table('reports')->insert($batch);

            $startDate->addDay();
        }

        echo "Selesai generate data." . PHP_EOL;
    }
}
