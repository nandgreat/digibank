<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        $this->call([
            // PluginSeeder::class,
            // AdminSeeder::class,
            PermissionSeeder::class,
            DpsScheduleSeeder::class,
            FdrScheduleSeeder::class,
            LoanScheduleSeeder::class,
            // GatewaySeeder::class,
            // UserNavigationSeeder::class,
            // CronJobSeeder::class,
            // PushNotificationSeeder::class
        ]);
    }
}
