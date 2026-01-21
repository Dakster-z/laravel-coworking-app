<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(string $prenom, string $nom): View
    {
        return view('page1', [
            'prenom' => $prenom,
            'nom' => $nom,
        ]);
    }
}
