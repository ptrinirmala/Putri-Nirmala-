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
            'gender' => 'Jantan, Betina',
            'photo' => null
        ]);

        Animal::create([
            'name' => 'Kuskus Mata Biru',
            'species' => 'Phalanger matabiru',
            'gender' => 'Betina',
            'photo' => null
        ]);
        
        Animal::create([
            'name' => 'Ikan Kodok Maluku',
            'species' => 'Histiophryne psychedelica',
            'gender' => 'Betina',
            'photo' => null
        ]);
        
        Animal::create([
            'name' => 'Nuri Raja Ambon',
            'species' => 'Alisterus amboinensis',
            'gender' => 'Betina',
            'photo' => null
        ]);
        
        Animal::create([
            'name' => 'Soa Layar',
            'species' => 'Hydrosaurus weberi ',
            'gender' => 'Betina',
            'photo' => null
        ]);
        
        Animal::create([
            'name' => 'Ular Sanca Kembang',
            'species' => 'Malayopython reticulatus',
            'gender' => 'Betina',
            'photo' => null
        ]);
        
        Animal::create([
            'name' => 'Cekakak Biru Putih',
            'species' => 'Todiramphus macleayii',
            'gender' => 'Betina',
            'photo' => null
        ]);
        
    }
}
