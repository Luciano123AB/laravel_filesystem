<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function index() {
        return view("home");
    }

    public function storageLocalCreate() {
        Storage::put('file01.txt', 'Conteúdo do ficheiro 1.');
        Storage::disk('local')->put('file02.txt', 'Conteúdo do ficheiro 1.');

        echo "Fim!";
    }
}
