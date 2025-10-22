<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'title' => 'DOTA2 Professional Skills Training',
                'description' => 'From basic operations to advanced tactics, comprehensively improve your DOTA2 skills. Learn hero selection, item builds, team fight coordination and other core skills.',
                'cover_image' => null,
                'teacher_name' => 'Michael Chen',
                'teacher_title' => 'Former Professional Player / DOTA2 Coach',
                'teacher_avatar' => null,
                'duration' => '8 Hours',
                'level' => 'intermediate',
                'price' => 299.00,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'CS:GO Shooting Skills Training',
                'description' => 'Master CS:GO\'s precise shooting techniques, including weapon control, positioning skills, tactical coordination and other professional skill training.',
                'cover_image' => null,
                'teacher_name' => 'Alex Johnson',
                'teacher_title' => 'Professional Esports Player',
                'teacher_avatar' => null,
                'duration' => '6 Hours',
                'level' => 'advanced',
                'price' => 399.00,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'League of Legends Ranked Climbing Guide',
                'description' => 'Systematically learn League of Legends ranked techniques, complete climbing path from Bronze to Diamond, including champion pool building and meta understanding.',
                'cover_image' => null,
                'teacher_name' => 'David Kim',
                'teacher_title' => 'Challenger Tier Coach',
                'teacher_avatar' => null,
                'duration' => '10 Hours',
                'level' => 'beginner',
                'price' => 0.00,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Esports Mental Training',
                'description' => 'Professional esports mental training course to help players maintain optimal performance in competitions, overcome nervousness, and improve stress resistance.',
                'cover_image' => null,
                'teacher_name' => 'Dr. Sarah Williams',
                'teacher_title' => 'Sports Psychology Expert',
                'teacher_avatar' => null,
                'duration' => '4 Hours',
                'level' => 'intermediate',
                'price' => 199.00,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Valorant Tactical Guidance',
                'description' => 'In-depth analysis of Valorant\'s map control, economy management, agent coordination and other advanced tactics, suitable for players who want to improve team coordination.',
                'cover_image' => null,
                'teacher_name' => 'Ryan Martinez',
                'teacher_title' => 'Valorant Professional Analyst',
                'teacher_avatar' => null,
                'duration' => '7 Hours',
                'level' => 'advanced',
                'price' => 349.00,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Esports Streaming Skills',
                'description' => 'Learn how to become an excellent esports streamer, including streaming equipment selection, interaction techniques, content planning and other practical skills.',
                'cover_image' => null,
                'teacher_name' => 'Emma Thompson',
                'teacher_title' => 'Popular Esports Streamer',
                'teacher_avatar' => null,
                'duration' => '5 Hours',
                'level' => 'beginner',
                'price' => 0.00,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($courses as $courseData) {
            Course::create($courseData);
        }
    }
}
