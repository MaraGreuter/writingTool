<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;



class DocumentController extends Controller
{
    public function download(Request $request){
        $data = Character::all();
        return Pdf::loadView('pdf.document', $data)->stream('document.pdf');
    }
}
