<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DoctorWebController extends Controller
{
    public function show($id)
    {
        $doctor = User::where('role', 'doctor')->findOrFail($id);
        return view('layout.show', compact('doctor'));
    }
}
