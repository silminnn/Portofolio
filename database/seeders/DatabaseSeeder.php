<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\Contact;
use App\Models\Cv;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@portfolio.test'],
            [
                'name' => 'Admin Portfolio',
                'password' => Hash::make('password'),
            ]
        );

        // 2. About Profile
        About::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Salman',
                'role' => 'Frontend Developer',
                'photo' => null,
                'short_description' => 'Building scalable, high-performance web applications with modern architectures and clean UI.',
                'description' => 'I am a passionate software developer specializing in modern frontend architecture and clean, robust web systems. With a strong foundation in modern web frameworks and UI/UX engineering, I focus on crafting experiences that are both visually captivating and performant.',
                'education' => 'Universitas Ahmad Dahlan',
                'focus' => 'Frontend Development & UI Engineering',
            ]
        );

        // 3. Projects
        $projects = [
            [
                'title' => 'Bank Sampah',
                'description' => 'A comprehensive mobile application designed to facilitate community waste management and recycling initiatives.',
                'image' => null,
                'technologies' => 'Kotlin, Room, MVVM',
                'year' => 2025,
                'github_url' => 'https://github.com/salman/bank-sampah',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'FinTech Analytics Dashboard',
                'description' => 'A responsive web application providing real-time financial data visualization and user account management.',
                'image' => null,
                'technologies' => 'React, TypeScript, Tailwind CSS',
                'year' => 2024,
                'github_url' => 'https://github.com/salman/fintech-dashboard',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'E-Commerce API Gateway',
                'description' => 'A robust microservices architecture handling product catalogs, user authentication, and secure transaction processing.',
                'image' => null,
                'technologies' => 'Node.js, Express, PostgreSQL, Redis',
                'year' => 2024,
                'github_url' => 'https://github.com/salman/ecommerce-api',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Healthcare Patient Portal',
                'description' => 'A secure healthcare management platform for appointment scheduling and electronic medical record access.',
                'image' => null,
                'technologies' => 'Laravel, PHP, MySQL, Tailwind CSS',
                'year' => 2023,
                'github_url' => 'https://github.com/salman/healthcare-portal',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($projects as $proj) {
            Project::updateOrCreate(['title' => $proj['title']], $proj);
        }

        // 4. Experiences
        $experiences = [
            [
                'position' => 'Project Manager',
                'organization' => 'Bakso Ikan Sinar Bahari',
                'period' => '2025 - Present',
                'photo' => null,
                'description' => "Spearheaded the development and launch of a comprehensive project management system, resulting in a 30% increase in team efficiency and delivery speed.\nManaged cross-functional teams consisting of designers, developers, and QA engineers across simultaneous enterprise-level projects.",
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'position' => 'Senior Developer',
                'organization' => 'TechFront Solutions',
                'period' => '2022 - 2024',
                'photo' => null,
                'description' => "Architected and developed scalable frontend architectures using React and TypeScript for high-traffic applications.\nMentored junior developers and established code review guidelines to maintain high code quality standards.",
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'position' => 'Frontend Developer Intern',
                'organization' => 'Digital Creative Studio',
                'period' => '2021 - 2022',
                'photo' => null,
                'description' => "Built interactive user interfaces and integrated RESTful APIs for client websites with high performance and accessibility standards.",
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($experiences as $exp) {
            Experience::updateOrCreate(
                ['position' => $exp['position'], 'organization' => $exp['organization']],
                $exp
            );
        }

        // 5. Skills
        $skills = [
            ['name' => 'HTML5', 'icon' => 'html', 'sort_order' => 1, 'is_active' => true],
            ['name' => 'CSS3', 'icon' => 'css', 'sort_order' => 2, 'is_active' => true],
            ['name' => 'JavaScript', 'icon' => 'javascript', 'sort_order' => 3, 'is_active' => true],
            ['name' => 'React', 'icon' => 'data_object', 'sort_order' => 4, 'is_active' => true],
            ['name' => 'Tailwind CSS', 'icon' => 'style', 'sort_order' => 5, 'is_active' => true],
            ['name' => 'Figma', 'icon' => 'design_services', 'sort_order' => 6, 'is_active' => true],
            ['name' => 'Bootstrap', 'icon' => 'grid_view', 'sort_order' => 7, 'is_active' => true],
            ['name' => 'PHP', 'icon' => 'php', 'sort_order' => 8, 'is_active' => true],
            ['name' => 'Laravel', 'icon' => 'layers', 'sort_order' => 9, 'is_active' => true],
            ['name' => 'MySQL', 'icon' => 'database', 'sort_order' => 10, 'is_active' => true],
            ['name' => 'Git', 'icon' => 'commit', 'sort_order' => 11, 'is_active' => true],
            ['name' => 'GitHub', 'icon' => 'hub', 'sort_order' => 12, 'is_active' => true],
            ['name' => 'Node.js', 'icon' => 'memory', 'sort_order' => 13, 'is_active' => true],
            ['name' => 'REST APIs', 'icon' => 'api', 'sort_order' => 14, 'is_active' => true],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(['name' => $skill['name']], $skill);
        }

        // 6. Social Links
        $socialLinks = [
            ['platform' => 'GitHub', 'url' => 'https://github.com', 'icon' => 'code', 'sort_order' => 1, 'is_active' => true],
            ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com', 'icon' => 'work', 'sort_order' => 2, 'is_active' => true],
            ['platform' => 'Instagram', 'url' => 'https://instagram.com', 'icon' => 'photo_camera', 'sort_order' => 3, 'is_active' => true],
        ];

        foreach ($socialLinks as $link) {
            SocialLink::updateOrCreate(['platform' => $link['platform']], $link);
        }

        // 7. Contact
        Contact::updateOrCreate(
            ['id' => 1],
            [
                'email' => 'hello@example.com',
                'whatsapp' => '+6281234567890',
            ]
        );

        // 8. CV
        Cv::updateOrCreate(
            ['id' => 1],
            [
                'file_name' => 'Salman_Resume.pdf',
                'file_path' => 'cv/sample_cv.pdf',
                'file_size' => 102400,
                'is_active' => true,
            ]
        );
    }
}
