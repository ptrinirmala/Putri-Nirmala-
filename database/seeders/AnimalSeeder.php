<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Animal;

class AnimalSeeder extends Seeder
{
    public function run(): void
    {
        Animal::create([
            'name' => 'Kakatua Maluku',
            'species' => 'Cacatua moluccensis',
            'jenis' => 'Burung',
            'photo' => null
        ]);

        Animal::create([
            'name' => 'Kuskus Mata Biru',
            'species' => 'Phalanger matabiru',
            'jenis' => 'Mamalia',
            'photo' => null
        ]);
        
        Animal::create([
            'name' => 'Ikan Kodok Maluku',
            'species' => 'Histiophryne psychedelica',
            'jenis' => 'Ikan',
            'photo' => null
        ]);
        
        Animal::create([
            'name' => 'Nuri Raja Ambon',
            'species' => 'Alisterus amboinensis',
            'jenis' => 'Burung',
            'photo' => null
        ]);
        
        Animal::create([
            'name' => 'Soa Layar',
            'species' => 'Hydrosaurus weberi',
            'jenis' => 'Reptil',
            'photo' => null
        ]);
        
        Animal::create([
            'name' => 'Ular Sanca Kembang',
            'species' => 'Malayopython reticulatus',
            'jenis' => 'Reptil',
            'photo' => null
        ]);
        
        Animal::create([
            'name' => 'Cekakak Biru Putih',
            'species' => 'Todiramphus macleayii',
            'jenis' => 'Burung',
            'photo' => null
        ]);
    }
}
