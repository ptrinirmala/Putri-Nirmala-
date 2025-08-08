<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\AnimalEntry;
use App\Models\AnimalExit;
use Carbon\Carbon;
class DashboardController extends Controller
{
    public function index()
    {
        $totalHewan = Animal::count();
        $totalMasuk = AnimalEntry::count();
        $totalKeluar = AnimalExit::count();

        $recentAnimals = Animal::latest()->take(5)->get();
        $entriesToday = AnimalEntry::with('animal')->whereDate('entry_date', now()->toDateString())->get();

$thisMonthEntries = AnimalEntry::whereMonth('entry_date', now()->month)
    ->whereYear('entry_date', now()->year)
    ->count();

$thisMonthExits = AnimalExit::whereMonth('exit_date', now()->month)
    ->whereYear('exit_date', now()->year)
    ->count();



        return view('dashboard', compact(
            'totalHewan',
            'totalMasuk',
            'totalKeluar',
            'recentAnimals',
            'entriesToday',
            'thisMonthEntries',
            'thisMonthExits'
        ));
    }
}
