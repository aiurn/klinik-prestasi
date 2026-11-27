<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index()
    {
        $data['page_title'] = 'Faculty List';
        $data['faculties'] = Faculty::all();

        return view('faculties.index', $data);
    }
}
