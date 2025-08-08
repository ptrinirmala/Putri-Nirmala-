<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AnimalEntry;

class AnimalEntrySeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            [
                'animal_id' => 1,
                'entry_date' => '2025-07-01',
                'origin' => 'Pulau Buru',
                'condition' => 'Luka Ringan',
                'notes' => 'Diselamatkan warga',
            ],
            [
                'animal_id' => 2,
                'entry_date' => '2025-07-02',
                'origin' => 'Pulau Seram',
                'condition' => 'Sehat',
                'notes' => 'Diserahkan sukarela',
            ],
            [
                'animal_id' => 3,
                'entry_date' => '2025-07-03',
                'origin' => 'Ambon',
                'condition' => 'Luka Berat',
                'notes' => 'Korban perburuan',
            ],
            [
                'animal_id' => 4,
                'entry_date' => '2025-07-04',
                'origin' => 'Maluku Tenggara',
                'condition' => 'Sehat',
                'notes' => 'Ditemukan di hutan',
            ],
            [
                'animal_id' => 5,
                'entry_date' => '2025-07-05',
                'origin' => 'Pulau Tanimbar',
                'condition' => 'Sakit',
                'notes' => 'Dibawa relawan',
            ],
        ];

        foreach ($entries as $entry) {
            AnimalEntry::create($entry);
        }
    }
}
