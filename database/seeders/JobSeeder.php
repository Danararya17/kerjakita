<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            [
                'title' => 'Junior Web Developer',
                'company' => 'Tech Company Indonesia',
                'location' => 'Jakarta',
                'category' => 'Teknologi',
                'employment_type' => 'Full Time',
                'experience_level' => 'Fresh Graduate',
                'salary_min' => 4000000,
                'salary_max' => 6000000,
                'description' => 'Bertanggung jawab mengembangkan dan memelihara aplikasi website perusahaan.',
                'requirements' => 'Memahami HTML, CSS, JavaScript, PHP, dan memiliki semangat belajar.',
                'deadline' => null,
                'status' => 'active',
            ],
            [
                'title' => 'HR Recruitment Staff',
                'company' => 'Digital Company Indonesia',
                'location' => 'Bogor',
                'category' => 'Human Resource',
                'employment_type' => 'Full Time',
                'experience_level' => 'Entry Level',
                'salary_min' => 4000000,
                'salary_max' => 5000000,
                'description' => 'Melaksanakan proses rekrutmen mulai dari seleksi CV hingga proses wawancara kandidat.',
                'requirements' => 'Memiliki kemampuan komunikasi yang baik dan memahami proses rekrutmen.',
                'deadline' => null,
                'status' => 'active',
            ],
            [
                'title' => 'Junior System Analyst',
                'company' => 'Media Digital Indonesia',
                'location' => 'Depok',
                'category' => 'Teknologi',
                'employment_type' => 'Full Time',
                'experience_level' => 'Fresh Graduate',
                'salary_min' => 4000000,
                'salary_max' => 6000000,
                'description' => 'Menganalisis kebutuhan sistem informasi dan membantu pengembangan solusi teknologi.',
                'requirements' => 'Memahami analisis sistem, flowchart, UML, dan dokumentasi sistem.',
                'deadline' => null,
                'status' => 'active',
            ],
            [
                'title' => 'Digital Marketing Intern',
                'company' => 'Startup Indonesia',
                'location' => 'Jakarta',
                'category' => 'Marketing',
                'employment_type' => 'Internship',
                'experience_level' => 'Internship',
                'salary_min' => 2000000,
                'salary_max' => 3000000,
                'description' => 'Membantu menjalankan strategi pemasaran digital melalui media sosial dan platform online.',
                'requirements' => 'Kreatif, komunikatif, dan tertarik pada dunia digital marketing.',
                'deadline' => null,
                'status' => 'active',
            ],
        ];

        foreach ($jobs as $job) {
            Job::updateOrCreate(
                [
                    'title' => $job['title'],
                    'company' => $job['company'],
                ],
                $job
            );
        }
    }
}
