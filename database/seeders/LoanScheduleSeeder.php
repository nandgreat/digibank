<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::parse('2025-09-20 20:43:35');

        $schedules = [
            ['id' => 1, 'name' => 'Sunday', 'status' => 0, 'created_at' => null, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Monday', 'status' => 1, 'created_at' => null, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Tuesday', 'status' => 1, 'created_at' => null, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Wednesday', 'status' => 1, 'created_at' => null, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Thursday', 'status' => 1, 'created_at' => null, 'updated_at' => $now],
            ['id' => 6, 'name' => 'Friday', 'status' => 1, 'created_at' => null, 'updated_at' => $now],
            ['id' => 7, 'name' => 'Saturday', 'status' => 1, 'created_at' => null, 'updated_at' => $now],
        ];

        foreach ($schedules as $schedule) {
            DB::table('loan_schedules')->updateOrInsert(
                ['id' => $schedule['id']], // Check condition
                $schedule                  // Update or insert data
            );
        }
    }
}
