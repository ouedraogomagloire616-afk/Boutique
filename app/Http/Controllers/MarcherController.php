<?php

namespace App\Http\Controllers;

use App\Models\Marcher;
use Illuminate\Http\Request;

class MarcherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('/Bazarhd/application');
    }

    
}
