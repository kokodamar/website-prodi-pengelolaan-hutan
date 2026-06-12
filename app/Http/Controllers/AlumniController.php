<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumni;

class AlumniController extends Controller
{
    public function index()
    {
        $alumnis = Alumni::all();
        return view('alumni', compact('alumnis'));
    }

    public function show($id)
    {
        $alumni = Alumni::findOrFail($id);
        return view('alumni_detail', compact('alumni'));
    }
}
