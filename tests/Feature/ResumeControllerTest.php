<?php

test('the home page renders the resume view with its data', function () {
    $response = $this->get(route('resume.index'));

    $response->assertOk()
        ->assertViewIs('resume.index')
        ->assertViewHasAll(['header', 'experiences', 'education', 'skillCategories']);
});

test('the resume shows the header, sections and profile links', function () {
    $response = $this->get('/');

    $response->assertSeeInOrder([
        'Luis Lopez',
        'Senior Lead Software Engineer',
        'linkedin.com/in/x2luilop',
        'github.com/x2luilop',
        'Summary',
        'Experience',
        'Education',
        'Skills',
        'Languages',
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
