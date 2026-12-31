<?php

namespace App\Http\Controllers;

use App\Services\Resume;
use Illuminate\Contracts\View\View;
use Spatie\LaravelPdf\Enums\Format;
use Spatie\LaravelPdf\Enums\Unit;
use Spatie\LaravelPdf\PdfBuilder;

use function Spatie\LaravelPdf\Support\pdf;

class ResumeController extends Controller
{
    /**
     * Display the resume landing page.
     */
    public function index(Resume $resume): View
    {
        return view('resume.index', $resume->toArray());
    }

    /**
     * Render the resume landing page as a PDF shown in the browser, reusing a cached copy when the page hasn't changed.
     */
    public function pdf(Resume $resume): PdfBuilder
    {
        return pdf('resume.index', $resume->toArray())
            ->format(Format::Letter)
            ->margins(top: 12, bottom: 12, unit: Unit::Millimeter)
            ->inline('Luis-Lopez-Senior-Lead-Software-Engineer-Resume.pdf')
            ->cache();
    }
}
