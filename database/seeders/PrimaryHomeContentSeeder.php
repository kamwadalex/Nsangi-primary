<?php

namespace Database\Seeders;

use App\Models\AboutProfile;
use App\Models\SchoolFee;
use App\Models\Setting;
use App\Models\StaffMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

/**
 * Refresh home/about content for Nsangi Parents' Primary School
 * without resetting news, events, or applications.
 */
class PrimaryHomeContentSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'home_story' => "The story of Nsangi Parents' Primary School begins with parents and community members who wanted a nearby Islam-based school where children could learn in a safe, caring environment.\n\nFrom modest classrooms and united families, the school has grown into a mixed day and boarding primary school for Nursery to P.7.",
            'school_story' => "The story of Nsangi Parents' Primary School begins with parents and community members in Nsangi who wanted a nearby school where children could learn in a safe, caring environment rooted in Islamic values.\n\nIn the early years, lessons were held in modest classrooms with limited resources, yet families and teachers remained united in their commitment to education. From this humble beginning, the school has grown into a mixed day and boarding primary school serving children from Nursery to P.7.\n\nToday we continue to prepare law abiding, hardworking, and productive citizens who can serve their families, community, and country while living as responsible young Muslims.",
            'head_teacher_name' => 'Director',
            'head_teacher_message' => "Dear Parents, Pupils, and Well-wishers,\n\nYou are welcome to Nsangi Parents' Primary School. Our school is committed to providing caring, quality education that helps children grow in knowledge, discipline, and good character from Nursery to P.7.\n\nWe work closely with parents to support every learner in day and boarding programmes. Please explore this website for information about our programmes, staff, fees, and school activities.\n\nThank you for partnering with us in your child's education.",
            'vision' => 'To be a leading primary school in providing quality, affordable education in Nsangi and beyond.',
            'core_values' => 'Taqwa, Honesty, Hard Work, Cooperation',
            'about_school_content' => "Nsangi Parents' Primary School is a mixed day and boarding school offering education from Nursery to P.7. Located on Nsangi Masaka Road, the school provides a safe and supportive environment grounded in discipline, cooperation, and steady academic growth.\n\nOur programmes follow the Uganda primary school curriculum, supported by dedicated teachers, practical learning activities, and a strong co-curricular programme. We emphasize literacy, numeracy, creativity, good behaviour, and service to the community.",
            'levels_offered' => 'Nursery - P.7',
            'tagline' => "Nsangi Parents' Primary School is a mixed day and boarding school offering Nursery to P.7 education.",
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        SchoolFee::query()->where('class', 'P.4 - P.6')->update(['class' => 'P.4 - P.7']);

        $testimonials = [
            [
                'name' => 'Sarah Nakimera',
                'role' => 'Former Pupil, P.7 Promotion',
                'content' => "Nsangi Parents' Primary School gave me a strong foundation in discipline, reading, and confidence. The teachers were dedicated and the environment encouraged personal growth. I am proud to have studied here.",
                'sort_order' => 1,
            ],
            [
                'name' => 'Mr. Henry Walusimbi',
                'role' => 'Parent',
                'content' => 'As a parent, I appreciate the holistic approach to education at this school. My children have grown in character and academic performance.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Grace Nambi',
                'role' => 'Parent',
                'content' => "The school keeps parents informed and works with us to support our children's learning at home and at school.",
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name']],
                $testimonial + ['is_published' => true]
            );
        }

        $administrationStaff = [
            ['name' => 'Director', 'position' => 'Director', 'bio' => 'Provides overall leadership, vision, and direction for the school community.', 'sort_order' => 1],
            ['name' => 'Head Teacher', 'position' => 'Head Teacher', 'bio' => 'Leads teaching, pupil welfare, and day-to-day academic programmes.', 'sort_order' => 2],
            ['name' => 'Deputy Head Teacher', 'position' => 'Deputy Head Teacher', 'bio' => 'Supports school administration, discipline, and daily operations.', 'sort_order' => 3],
            ['name' => 'Senior Teacher', 'position' => 'Senior Teacher / Academics', 'bio' => 'Leads academic programmes, lesson monitoring, and continuous assessment.', 'sort_order' => 4],
            ['name' => 'School Bursar', 'position' => 'School Bursar', 'bio' => 'Oversees school finances, fees records, and reporting.', 'sort_order' => 5],
            ['name' => 'Boarding Master', 'position' => 'Boarding Master', 'bio' => 'Supports boarding pupils with care, routine, and supervision.', 'sort_order' => 6],
        ];

        foreach ($administrationStaff as $staff) {
            StaffMember::updateOrCreate(
                ['name' => $staff['name'], 'category' => 'administration'],
                $staff + ['category' => 'administration', 'is_published' => true]
            );
        }

        $aboutProfiles = [
            ['name' => 'Head Teacher', 'position' => 'Current Head Teacher', 'category' => 'head-teachers', 'sort_order' => 1, 'bio' => 'Leads the school with a commitment to academic progress, discipline, and holistic pupil development.'],
            ['name' => 'Former Head Teacher', 'position' => 'Former Head Teacher', 'category' => 'head-teachers', 'sort_order' => 2, 'bio' => 'Served the school with dedication and helped strengthen its standards of learning and discipline.'],
            ['name' => 'School Management', 'position' => 'Chairperson, School Management', 'category' => 'board-of-governors', 'sort_order' => 1, 'bio' => 'Provides strategic leadership and oversight for the governance of the school.'],
            ['name' => 'Parent Representative', 'position' => 'Management Member — Parents Representative', 'category' => 'board-of-governors', 'sort_order' => 2, 'bio' => 'Voices the interests of parents and supports school–home partnership.'],
            ['name' => 'Community Representative', 'position' => 'Management Member — Community', 'category' => 'board-of-governors', 'sort_order' => 3, 'bio' => 'Represents the wider Nsangi community in guiding school development.'],
            ['name' => 'PTA Chairperson', 'position' => 'PTA Chairperson', 'category' => 'pta', 'sort_order' => 1, 'bio' => 'Leads the Parents\' Teachers\' Association in promoting cooperation between parents and teachers.'],
            ['name' => 'PTA Vice Chairperson', 'position' => 'PTA Vice Chairperson', 'category' => 'pta', 'sort_order' => 2, 'bio' => 'Supports PTA programmes that benefit pupil welfare and school development.'],
            ['name' => 'PTA Secretary', 'position' => 'PTA Secretary', 'category' => 'pta', 'sort_order' => 3, 'bio' => 'Coordinates PTA meetings and communication between parents and the school administration.'],
            ['name' => 'Nsangi Parents Community', 'position' => 'Founding Parents Group', 'category' => 'school-founders', 'sort_order' => 1, 'bio' => 'Parents and community members established the school to provide accessible quality education for children in Nsangi.'],
            ['name' => 'Local Leaders', 'position' => 'Community Supporters', 'category' => 'school-founders', 'sort_order' => 2, 'bio' => 'Local leaders supported the early growth of the school and continue to encourage community involvement.'],
        ];

        foreach ($aboutProfiles as $profile) {
            AboutProfile::updateOrCreate(
                ['name' => $profile['name'], 'category' => $profile['category']],
                $profile + ['is_published' => true]
            );
        }

        $this->call(SiteImageSeeder::class);
    }
}