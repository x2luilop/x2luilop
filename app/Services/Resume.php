<?php

namespace App\Services;

class Resume
{
    /**
     * Get every resume section, keyed by the name the view expects.
     *
     * @return array{header: array<string, mixed>, experiences: list<array<string, mixed>>, education: list<array<string, mixed>>, skills: list<array<string, mixed>>, certifications: list<array<string, string>>}
     */
    public function toArray(): array
    {
        return [
            'header' => $this->header(),
            'experiences' => $this->experiences(),
            'education' => $this->education(),
            'skills' => $this->skills(),
            'certifications' => $this->certifications(),
        ];
    }

    /**
     * Get the profile header details.
     *
     * @return array{name: string, username: string, title: string, company: string, location: string, avatar: string, profiles: list<array{network: string, url: string, label: string, logo: string}>}
     */
    public function header(): array
    {
        return [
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
    }

    /**
     * Get the work experience entries.
     *
     * @return list<array{company: string, title: string, period: string, location: string, logo: string, highlights: list<string>}>
     */
    public function experiences(): array
    {
        return [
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
                    'Migrated core product from .NET to PHP.',
                    'Built the Tijuana Innovadora event website to display shows, presentations, and news, with a journalist portal to view and export content.',
                    'Built a socioeconomic study website with an admin console for managing candidate profiles, photos, and document uploads.',
                    'Built a real estate platform for posting properties for rent or sale, with paid listings through a Conekta (Mexican payment gateway) integration, search filters, photo galleries, and a map view.',
                    'Replaced manual Dreamweaver pages with a database-backed newsletter site and admin console featuring automated text sanitization to prevent broken templates.',
                    'Managed hosting provider relations for server maintenance and billing.',
                    'Built a production-parity Vagrant/VirtualBox VM for local development and unit testing, catching deployment issues pre-release.',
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
    }

    /**
     * Get the education entries.
     *
     * @return list<array{school: string, degree: string, field: string, period: string, logo: string}>
     */
    public function education(): array
    {
        return [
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
    }

    /**
     * Get the skills grouped by category.
     *
     * @return list<array{name: string, skills: list<array{name: string, logo: string}>}>
     */
    public function skills(): array
    {
        return [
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
                'name' => 'Collaboration',
                'skills' => [
                    ['name' => 'Jira', 'logo' => 'images/skills/jira.svg'],
                    ['name' => 'Confluence', 'logo' => 'images/skills/confluence.svg'],
                ],
            ],
        ];
    }

    /**
     * Get the certification entries.
     *
     * @return list<array{name: string, issuing_organization: string, logo: string, issue_date: string, credential_id: string, credential_url: string}>
     */
    public function certifications(): array
    {
        return [
            [
                'name' => 'Zend Certified PHP Engineer',
                'issuing_organization' => 'Perforce Zend',
                'logo' => 'images/schools/perforce-zend.svg',
                'issue_date' => 'Mar 2017',
                'credential_id' => 'ZEND030027',
                'credential_url' => 'http://www.zend.com/en/yellow-pages/ZEND030027',
            ],
            [
                'name' => 'NGINX Fundamentals: High Performance Servers from Scratch',
                'issuing_organization' => 'Udemy',
                'logo' => 'images/schools/udemy.svg',
                'issue_date' => 'Aug 2023',
                'credential_id' => 'UC-ef84b60b-a17e-4e32-9ebc-3945571cefe5',
                'credential_url' => 'https://www.udemy.com/certificate/UC-ef84b60b-a17e-4e32-9ebc-3945571cefe5/',
            ],
            [
                'name' => 'AWS Lambda and the Serverless Framework - Hands On Learning!',
                'issuing_organization' => 'Udemy',
                'logo' => 'images/schools/udemy.svg',
                'issue_date' => 'Aug 2024',
                'credential_id' => 'UC-5a7743cb-718a-41da-9f67-b47858a3cfcf',
                'credential_url' => 'https://www.udemy.com/certificate/UC-5a7743cb-718a-41da-9f67-b47858a3cfcf/',
            ],
        ];
    }
}
