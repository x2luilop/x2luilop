<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $header['name'] }} ({{ $header['username'] }}) - {{ $header['title'] }} at {{ $header['company'] }}, based in {{ $header['location'] }}.">

        <title>{{ $header['name'] }} · {{ $header['title'] }}</title>

        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-neutral-900 antialiased">
        <main class="mx-auto flex w-full max-w-3xl flex-col gap-12 px-8 py-10 md:py-14">
            <header class="flex flex-col gap-6 sm:flex-row sm:items-center">
                <img
                    src="{{ $header['avatar'] }}"
                    alt="{{ $header['name'] }}"
                    width="128"
                    height="128"
                    class="size-28 shrink-0 rounded-full object-cover md:size-32"
                >

                <div class="flex flex-col gap-2">
                    <h1 class="text-4xl font-light md:text-5xl">{{ $header['name'] }}</h1>
                    <p class="text-lg">{{ $header['title'] }} at {{ $header['company'] }}</p>
                    <p class="text-neutral-400">{{ $header['location'] }}</p>

                    <ul class="flex flex-wrap gap-x-5 gap-y-2 text-sm">
                        @foreach ($header['profiles'] as $profile)
                            <li>
                                <a
                                    href="{{ $profile['url'] }}"
                                    target="_blank"
                                    rel="noopener me"
                                    class="inline-flex items-center gap-2 hover:underline"
                                >
                                    <img
                                        src="{{ asset($profile['logo']) }}"
                                        alt="{{ $profile['network'] }}"
                                        width="20"
                                        height="20"
                                        class="size-5 shrink-0 object-contain"
                                    >
                                    <span>{{ $profile['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </header>

            <section class="flex flex-col gap-4">
                <h2 class="text-2xl font-light">Summary</h2>
                <p class="text-lg leading-relaxed">
                    I’m a father, husband and a developer; I’m always looking for ways to improve my code using best practices to make life easier for me, for the users and for my fellow developers.
                </p>
            </section>

            <section class="flex flex-col gap-8 border-t border-neutral-200 pt-10">
                <h2 class="text-2xl font-light">Experience</h2>

                @foreach ($experiences as $experience)
                    <article class="flex flex-col gap-3">
                        <div class="flex items-start gap-4">
                            @isset($experience['logo'])
                                <img
                                    src="{{ asset($experience['logo']) }}"
                                    alt="{{ $experience['company'] }} logo"
                                    width="80"
                                    height="80"
                                    class="size-20 shrink-0 rounded-lg border border-neutral-200 bg-white object-contain p-2"
                                >
                            @endisset

                            <div>
                                <h3 class="text-lg">{{ $experience['title'] }}</h3>
                                <p>{{ $experience['company'] }}</p>
                                <p class="text-sm">{{ $experience['period'] }}</p>
                                <p class="text-sm text-neutral-400">{{ $experience['location'] }}</p>
                            </div>
                        </div>

                        @if ($experience['highlights'])
                            <ul class="flex flex-col gap-3 text-sm leading-relaxed text-neutral-700">
                                @foreach ($experience['highlights'] as $highlight)
                                    <li>{{ $highlight }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                @endforeach
            </section>

            <section class="flex flex-col gap-6 border-t border-neutral-200 pt-10">
                <h2 class="text-2xl font-light">Education</h2>

                @foreach ($education as $degree)
                    <article class="flex items-start gap-4">
                        @isset($degree['logo'])
                            <img
                                src="{{ asset($degree['logo']) }}"
                                alt="{{ $degree['school'] }} logo"
                                width="80"
                                height="80"
                                class="size-20 shrink-0 rounded-lg border border-neutral-200 bg-white object-contain p-2"
                            >
                        @endisset

                        <div class="flex flex-col gap-1">
                            <h3 class="text-lg">{{ $degree['school'] }}</h3>
                            <div class="text-sm leading-relaxed text-neutral-700">
                                <p>{{ $degree['degree'] }}</p>
                                <p>{{ $degree['field'] }} · ({{ $degree['period'] }})</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            <section class="flex flex-col gap-6 border-t border-neutral-200 pt-10">
                <h2 class="text-2xl font-light">Skills</h2>

                @foreach ($skills as $category)
                    <div class="flex flex-col gap-3">
                        <h3 class="text-xs font-semibold tracking-wider text-neutral-500 uppercase">{{ $category['name'] }}</h3>

                        <ul class="flex flex-wrap gap-2.5 text-sm">
                            @foreach ($category['skills'] as $skill)
                                <li class="inline-flex items-center gap-2 rounded-full border border-neutral-300 bg-white px-4 py-1.5 text-neutral-800">
                                    @isset($skill['logo'])
                                        <img
                                            src="{{ asset($skill['logo']) }}"
                                            alt=""
                                            width="16"
                                            height="16"
                                            class="size-4 shrink-0 object-contain"
                                        >
                                    @endisset

                                    <span>{{ $skill['name'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </section>

            <section class="flex flex-col gap-4 border-t border-neutral-200 pt-10">
                <h2 class="text-2xl font-light">Languages</h2>
                <ul class="flex flex-col gap-2 text-sm">
                    <li>Spanish <span class="text-neutral-400">(Native or Bilingual)</span></li>
                    <li>English <span class="text-neutral-400">(Full Professional)</span></li>
                </ul>
            </section>

            <section class="flex flex-col gap-6 border-t border-neutral-200 pt-10">
                <h2 class="text-2xl font-light">Certifications</h2>

                @foreach ($certifications as $certification)
                    <article class="flex items-start gap-4 break-inside-avoid">
                        <img
                            src="{{ asset($certification['logo']) }}"
                            alt="{{ $certification['issuing_organization'] }} logo"
                            width="80"
                            height="80"
                            class="size-20 shrink-0 rounded-lg border border-neutral-200 bg-white object-contain p-2"
                        >

                        <div class="flex flex-col gap-1">
                            <h3 class="text-lg">{{ $certification['name'] }}</h3>
                            <p>{{ $certification['issuing_organization'] }}</p>
                            <div class="text-sm leading-relaxed text-neutral-700">
                                <p>Issued {{ $certification['issue_date'] }}</p>
                                <p class="break-all text-neutral-400">Credential ID {{ $certification['credential_id'] }}</p>
                            </div>
                            <a
                                href="{{ $certification['credential_url'] }}"
                                target="_blank"
                                rel="noopener"
                                class="self-start text-sm font-medium hover:underline"
                            >
                                Show credential
                            </a>
                        </div>
                    </article>
                @endforeach
            </section>
        </main>

        <a
            href="{{ route('resume.pdf') }}"
            target="_blank"
            rel="noopener"
            class="fixed right-6 bottom-6 inline-flex items-center gap-2 rounded-full bg-neutral-900 px-5 py-3 text-sm font-medium text-white shadow-lg transition hover:bg-neutral-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-neutral-900 print:hidden"
        >
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4" aria-hidden="true">
                <path d="M10.75 2.75a.75.75 0 0 0-1.5 0v8.614L6.295 8.235a.75.75 0 1 0-1.09 1.03l4.25 4.5a.75.75 0 0 0 1.09 0l4.25-4.5a.75.75 0 0 0-1.09-1.03l-2.955 3.129V2.75Z" />
                <path d="M3.5 12.75a.75.75 0 0 0-1.5 0v2.5A2.75 2.75 0 0 0 4.75 18h10.5A2.75 2.75 0 0 0 18 15.25v-2.5a.75.75 0 0 0-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5Z" />
            </svg>
            <span>Download PDF</span>
        </a>
    </body>
</html>
