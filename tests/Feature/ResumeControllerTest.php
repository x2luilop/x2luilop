<?php

use App\Services\Resume;
use Spatie\LaravelPdf\Enums\Format;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\LaravelPdf\PdfBuilder;

test('the home page renders the resume view with its data', function () {
    $response = $this->get(route('resume.index'));

    $response->assertOk()
        ->assertViewIs('resume.index')
        ->assertViewHasAll(['header', 'experiences', 'education', 'skills', 'certifications']);
});

test('the resume shows each certification with its issuer, date, credential and logo', function () {
    $response = $this->get(route('resume.index'));

    foreach (app(Resume::class)->certifications() as $certification) {
        $response->assertSeeInOrder([
            $certification['name'],
            $certification['issuing_organization'],
            'Issued '.$certification['issue_date'],
            'Credential ID '.$certification['credential_id'],
        ])
            ->assertSee('href="'.$certification['credential_url'].'"', escape: false)
            ->assertSee('src="'.asset($certification['logo']).'"', escape: false);

        expect(public_path($certification['logo']))->toBeFile();
    }
});

test('the resume shows the header, sections and profile links', function () {
    $response = $this->get('/');

    $response->assertSeeInOrder([
        'Luis Lopez',
        'Senior Lead Software Engineer',
        'English (Fluent)',
        'Spanish (Native)',
        'linkedin.com/in/x2luilop',
        'github.com/x2luilop',
        'Summary',
        'Experience',
        'Education',
        'Skills',
        'Certifications',
    ]);
});

test('the resume lists every experience and skill category', function () {
    $response = $this->get('/');

    $response->assertSeeInOrder([
        'Elevate Patient Financial Solutions®',
        'ArkusNexus',
        'Morzan Corporation',
        'MI Technologies Internacional, S.A. de C.V.',
        'Telisimo Internacional',
        'Telvista Inc.',
    ]);

    $response->assertSeeInOrder([
        'AI and Developer Tools',
        'Programming Languages',
        'Frameworks &amp; Libraries',
        'Collaboration',
    ], escape: false);
});

test('the resume page links to the PDF', function () {
    $response = $this->get(route('resume.index'));

    $response->assertSee('href="'.route('resume.pdf').'"', escape: false)
        ->assertSee('Download PDF');
});

test('the PDF renders the resume inline on letter paper with page margins', function () {
    Pdf::fake();

    $response = $this->get(route('resume.pdf'));

    $response->assertOk();

    Pdf::assertRespondedWithPdf(function (PdfBuilder $pdf) {
        return $pdf->viewName === 'resume.index'
            && $pdf->isInline()
            && $pdf->downloadName === 'Luis-Lopez-Senior-Lead-Software-Engineer-Resume.pdf'
            && $pdf->format === Format::Letter->value
            && $pdf->margins === ['top' => 12.0, 'right' => 0.0, 'bottom' => 12.0, 'left' => 0.0, 'unit' => 'mm']
            && $pdf->viewData === app(Resume::class)->toArray();
    });
});

test('the PDF allows ten requests per minute from one IP and then refuses with 429', function () {
    Pdf::fake();

    foreach (range(1, 10) as $attempt) {
        $this->get(route('resume.pdf'))->assertOk();
    }

    $this->get(route('resume.pdf'))
        ->assertTooManyRequests()
        ->assertHeader('Retry-After');
});

test('the PDF rate limit is counted separately for each IP', function () {
    Pdf::fake();

    foreach (range(1, 10) as $attempt) {
        $this->get(route('resume.pdf'))->assertOk();
    }

    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.7'])
        ->get(route('resume.pdf'))
        ->assertOk();
});

test('the PDF rate limit resets after a minute', function () {
    Pdf::fake();

    foreach (range(1, 10) as $attempt) {
        $this->get(route('resume.pdf'))->assertOk();
    }

    $this->travel(61)->seconds();

    $this->get(route('resume.pdf'))->assertOk();
});

test('the resume page links favicons that exist in the public folder', function () {
    $response = $this->get(route('resume.index'));

    foreach (['favicon.ico', 'favicon.svg', 'apple-touch-icon.png'] as $icon) {
        $response->assertSee('href="'.asset($icon).'"', escape: false);

        expect(public_path($icon))->toBeFile()
            ->and(filesize(public_path($icon)))->toBeGreaterThan(0);
    }
});
