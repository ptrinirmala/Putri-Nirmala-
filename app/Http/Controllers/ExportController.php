<?php

namespace App\Http\Controllers;

use App\Models\AnimalEntry;
use App\Models\Animal;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AnimalEntriesExport;

class ExportController extends Controller
{
    public function exportAnimalsPdf()
    {
        $animals = Animal::all();
      $pdf = Pdf::loadView('animals.export_pdf', ['animals' => $animals]);
        return $pdf->download('data_hewan.pdf');
    }

    
}
