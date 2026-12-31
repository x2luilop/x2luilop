@php
    $header = [
        'name' => 'Luis Lopez',
        'username' => 'x2luilop',
        'title' => 'Senior Lead Software Engineer',
        'company' => 'Elevate Patient Financial Solutions®',
        'location' => 'Tijuana, Baja California, México',
        'avatar' => 'https://gravatar.com/avatar/6f90de6c366616dd0d51e5119f6acf7547499841c79f6f9f27bae107a5eed3de?s=256',
        'profiles' => [
            [
                'network' => 'LinkedIn',
                'url' => 'https://www.linkedin.com/in/x2luilop',
                'label' => 'linkedin.com/in/x2luilop',
                'logo' => 'images/social/linkedin.svg',
            ],
            [
                'network' => 'GitHub',
                'url' => 'https://github.com/x2luilop',
                'label' => 'github.com/x2luilop',
                'logo' => 'images/social/github.svg',
            ],
        ],
    ];

    $experiences = [
        [
            'company' => 'Elevate Patient Financial Solutions®',
            'title' => 'Senior Lead Software Engineer',
            'period' => 'June 2023 - Present',
            'location' => 'Tijuana, Baja California, México',
            'logo' => 'images/companies/elevatepfs.jpeg',
            'highlights' => [
                'Built an X12 EDI parser (837I, 837P, 835) to convert healthcare claims into JSONL format, alongside a dedicated JSONL file importer.',
                'Developed a centralized File Library for CMS and client pricing files and integrated its lookup logic into the Contract Modeling engine.',
                'Accelerated Contract Modeling performance by offloading processing to AWS Lambdas.',
                'Engineered a Data Layer tool that imports 30M+ records in under 20 minutes and generates pre-ingestion statistics and insights.',
                'Built a Price Transparency application adopted by 20+ clients, enabling patients to look up and compare medical procedure prices across hospitals.',
                'Built serverless AWS Lambda APIs to calculate allowable reimbursement amounts for 837 claims via the Contract Modeling Engine for Revenue Cycle Partners.',
                'Introduced unit testing to the legacy application to improve code reliability and prevent regressions.',
                'Provisioned a production-parity VM to host company applications and standardize the tech stack across the development team.',
                'Standardized technical implementation workflows using dynamic ticket templates (Epics, Stories, and Tasks) with automated variable substitution.',
                'Partnered with senior leadership and cross-functional teams—including Directors of IT, Regional VPs, and Audit, Implementation, and Operations Managers—to align technical delivery with business goals.',
            ],
        ],
        [
            'company' => 'ArkusNexus',
            'title' => 'Senior Software Developer',
            'period' => 'January 2016 - Present',
            'location' => 'Tijuana, Baja California, México',
            'logo' => 'images/companies/arkusnexus.jpeg',
            'highlights' => [
                'Provided ongoing software development services to Elevate Patient Financial Solutions® for Revenue Cycle Management (RCM) systems.',
                'Provided software development services to Revenue Masters for RCM solutions.',
                'Delivered software development services to Showing Suite, a web platform for real estate brokers.',
                'Conducted technical interviews to evaluate and hire prospective PHP candidates, and onboarded new developers.',
                'Coached participants in a PHP bootcamp, mentoring developers on core concepts and best practices.',
            ],
        ],
        [
            'company' => 'Morzan Corporation',
            'title' => 'Software Developer',
            'period' => 'September 2010 - January 2016',
            'location' => 'Tijuana, Baja California, México',
            'logo' => 'images/companies/morzan_corporation.jpeg',
            'highlights' => [
                "Migrated core product from .NET to PHP.",
                "Built the Tijuana Innovadora event website to display shows, presentations, and news, with a journalist portal to view and export content.",
                "Built a socioeconomic study website with an admin console for managing candidate profiles, photos, and document uploads.",
                "Built a real estate platform for posting properties for rent or sale, with paid listings through a Conekta (Mexican payment gateway) integration, search filters, photo galleries, and a map view.",
                "Replaced manual Dreamweaver pages with a database-backed newsletter site and admin console featuring automated text sanitization to prevent broken templates.",
                "Managed hosting provider relations for server maintenance and billing.",
                "Built a production-parity Vagrant/VirtualBox VM for local development and unit testing, catching deployment issues pre-release.",
            ],
        ],
        [
            'company' => 'MI Technologies Internacional, S.A. de C.V.',
            'title' => 'Sales & Technical Support Representative',
            'period' => 'November 2008 - September 2010',
            'location' => 'Tijuana, Baja California, México',
            'logo' => 'images/companies/mi_technologies_inc.jpeg',
            'highlights' => [
                'Handled inbound calls and live chats covering sales and technical troubleshooting for DLP TV lamps (UHP) and LCD/Plasma replacement parts.',
                'Processed Return Merchandise Authorizations (RMAs) for lamps and TV replacement parts.',
                'Wrote troubleshooting articles for DLP blogs to help customers resolve common issues.',
            ],
        ],
        [
            'company' => 'Telisimo Internacional',
            'title' => 'Technical Support Representative',
            'period' => 'February 2008 - July 2008',
            'location' => 'Tijuana, Baja California, México',
            'logo' => 'images/companies/telisimo.jpeg',
            'highlights' => [
                'Troubleshot connectivity and setup issues for Belkin routers and USB Wi-Fi adapters over inbound support calls.',
            ],
        ],
        [
            'company' => 'Telvista Inc.',
            'title' => 'Customer Support Representative',
            'period' => 'November 2005 - September 2007',
            'location' => 'Tijuana, Baja California, México',
            'logo' => 'images/companies/telvista.jpeg',
            'highlights' => [
                'Provided inbound customer support for MetroPCS, handling phone activations, plan changes, payments, and technical troubleshooting.',
            ],
        ],
    ];

    $education = [
        [
            'school' => 'Universidad Tecnológica de Tijuana UTT',
            'degree' => 'Ingeniería en Tecnologías de la Información y Comunicación',
            'field' => 'Computer Science',
            'period' => '2011 - 2013',
            'logo' => 'images/schools/utt.png',
        ],
        [
            'school' => 'Universidad Tecnológica de Tijuana',
            'degree' => 'Técnico Superior Universitario en Tecnologías de la Información y Comunicación',
            'field' => 'Computer Science',
            'period' => '2008 - 2010',
            'logo' => 'images/schools/utt.png',
        ],
    ];

    $skillCategories = [
        [
            'name' => 'Programming Languages',
            'skills' => [
                ['name' => 'PHP', 'logo' => 'images/skills/php.svg'],
                ['name' => 'Python', 'logo' => 'images/skills/python.svg'],
                ['name' => 'JavaScript', 'logo' => 'images/skills/javascript.svg'],
            ],
        ],
        [
            'name' => 'Frameworks & Libraries',
            'skills' => [
                ['name' => 'Laravel', 'logo' => 'images/skills/laravel.svg'],
                ['name' => 'Zend Framework 1', 'logo' => 'images/skills/zend-framework.svg'],
                ['name' => 'jQuery', 'logo' => 'images/skills/jquery.svg'],
            ],
        ],
        [
            'name' => 'Databases',
            'skills' => [
                ['name' => 'MySQL', 'logo' => 'images/skills/mysql.svg'],
                ['name' => 'SQLite', 'logo' => 'images/skills/sqlite.svg'],
            ],
        ],
        [
            'name' => 'Cloud & Infrastructure',
            'skills' => [
                ['name' => 'AWS', 'logo' => 'images/skills/aws.svg'],
                ['name' => 'DigitalOcean', 'logo' => 'images/skills/digitalocean.svg'],
                ['name' => 'Linux', 'logo' => 'images/skills/linux.svg'],
            ],
        ],
        [
            'name' => 'Web Servers',
            'skills' => [
                ['name' => 'Nginx', 'logo' => 'images/skills/nginx.svg'],
                ['name' => 'Apache2', 'logo' => 'images/skills/apache2.svg'],
            ],
        ],
        [
            'name' => 'Containers & Virtualization',
            'skills' => [
                ['name' => 'Docker', 'logo' => 'images/skills/docker.svg'],
                ['name' => 'Vagrant', 'logo' => 'images/skills/vagrant.svg'],
                ['name' => 'VirtualBox', 'logo' => 'images/skills/virtualbox.svg'],
            ],
        ],
        [
            'name' => 'Healthcare / Data',
            'skills' => [
                ['name' => 'EDI X12 (837I, 837P, 835)', 'logo' => 'images/skills/x12.svg'],
                ['name' => 'JSONL', 'logo' => 'images/skills/jsonl.svg'],
            ],
        ],
        [
            'name' => 'AI and Developer Tools',
            'skills' => [
                ['name' => 'Claude Code', 'logo' => 'images/skills/claude-code.svg'],
                ['name' => 'Google Gemini', 'logo' => 'images/skills/gemini.svg'],
                ['name' => 'ChatGPT', 'logo' => 'images/skills/chatgpt.svg'],
                ['name' => 'Git', 'logo' => 'images/skills/git.svg'],
                ['name' => 'Sublime Text', 'logo' => 'images/skills/sublime-text.svg'],
                ['name' => 'Vim', 'logo' => 'images/skills/vim.svg'],
            ],
        ],
        [
            'name' => 'Collaboration',
            'skills' => [
                ['name' => 'Jira', 'logo' => 'images/skills/jira.svg'],
                ['name' => 'Confluence', 'logo' => 'images/skills/confluence.svg'],
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $header['name'] }} ({{ $header['username'] }}) - {{ $header['title'] }} at {{ $header['company'] }}, based in {{ $header['location'] }}.">

        <title>{{ $header['name'] }} · {{ $header['title'] }}</title>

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

                @foreach ($skillCategories as $category)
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

            <section class="flex flex-col gap-4 border-t border-neutral-200 pt-10">
                <h2 class="text-2xl font-light">Certifications</h2>
                <ul class="flex flex-col gap-2 text-sm">
                    <li>Zend Certified PHP Engineer</li>
                    <li>NGINX Fundamentals: High Performance Servers from Scratch</li>
                    <li>AWS Lambda and the Serverless Framework - Hands On Learning!</li>
                </ul>
            </section>
        </main>
    </body>
</html>
