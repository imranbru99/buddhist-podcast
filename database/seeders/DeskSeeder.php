<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\DharmaEpisode::query()->updateOrCreate(
            ['talk_title' => 'Talk 1'],
            [
                'talk_title' => 'Talk 1',
                'speaker_name' => 'Speaker 1',
                'tradition' => 'theravada',
                'heard_on' => '2026-12-02',
                'paused_minute' => 3,
                'finished' => true,
                'takeaway' => 'Notes for takeaway on record 1.'
            ]
        );
        \App\Models\DharmaEpisode::query()->updateOrCreate(
            ['talk_title' => 'Talk 2'],
            [
                'talk_title' => 'Talk 2',
                'speaker_name' => 'Speaker 2',
                'tradition' => 'zen',
                'heard_on' => '2026-12-03',
                'paused_minute' => 7,
                'finished' => false,
                'takeaway' => 'Notes for takeaway on record 2.'
            ]
        );
        \App\Models\DharmaEpisode::query()->updateOrCreate(
            ['talk_title' => 'Talk 3'],
            [
                'talk_title' => 'Talk 3',
                'speaker_name' => 'Speaker 3',
                'tradition' => 'tibetan',
                'heard_on' => '2026-12-04',
                'paused_minute' => 11,
                'finished' => true,
                'takeaway' => 'Notes for takeaway on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Dharmcast Center',
                'reach' => 'desk1@buddhist-podcast.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Dharmcast Center',
                'reach' => 'desk2@buddhist-podcast.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Dharmcast Center',
                'reach' => 'desk3@buddhist-podcast.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
