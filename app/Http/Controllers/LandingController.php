<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;

class LandingController extends Controller
{
    public function index()
    {
        $totalDoctors = Doctor::count();
        $totalPatients = Patient::count();
        
        return view('landing', compact('totalDoctors', 'totalPatients'));
    }
}