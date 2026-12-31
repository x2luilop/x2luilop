<?php

namespace App\Http\Controllers;

use App\Services\Resume;
use Illuminate\Contracts\View\View;

class ResumeController extends Controller
{
    /**
     * Display the resume landing page.
     */
    public function index(Resume $resume): View
    {
        return view('resume.index', $resume->toArray());
    }
}
