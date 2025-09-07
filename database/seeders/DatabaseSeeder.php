<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CommitteeSeeder::class,
            FolderSeeder::class,
            DocumentSeeder::class,
            MeetingSeeder::class,
            ActionItemSeeder::class,
            ActionItemCommentSeeder::class,
            ActionItemAttachmentSeeder::class,
            UserNotificationSeeder::class,
            DashboardSeeder::class,
        ]);
    }
}
