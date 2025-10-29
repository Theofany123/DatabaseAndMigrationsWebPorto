<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Hobby;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::all();
        $hobbies = Hobby::all();

        return view('about', compact('experiences', 'hobbies'));
    }
}
