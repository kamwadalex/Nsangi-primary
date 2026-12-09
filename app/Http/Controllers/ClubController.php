<?php

namespace App\Http\Controllers;

use App\Models\Club;
use Illuminate\Http\Request;

class ClubController extends Controller
{
    private const CATEGORIES = [
        'academic' => 'Academic Clubs',
        'ecclesiastical' => 'Islamic Societies',
        'social' => 'Social Clubs',
    ];

    private const CATEGORY_INTROS = [
        'academic' => [
            'summary' => 'Academic clubs strengthen classroom learning through practical projects, competitions, and peer study. They help students build confidence in sciences, languages, and research beyond normal lesson time.',
            'points' => [
                'Hands-on experiments, exhibitions, and academic contests',
                'Support for science fair projects and national competitions',
                'Guidance from subject teachers who serve as club patrons',
            ],
        ],
        'ecclesiastical' => [
            'summary' => 'Islamic societies help pupils grow in iman, adab, and teamwork through Qur’an, du‘a, and activities that match our Islam-based school identity.',
            'points' => [
                'Qur’an reading, memorisation support, and Islamic quizzes',
                'Talks and reminders on salah, cleanliness, and good manners',
                'Service activities that encourage sadaqah and care for others',
            ],
        ],
        'social' => [
            'summary' => 'Social clubs develop talent, teamwork, and leadership through music, service, and co-curricular engagement. They give students a positive platform to discover interests and serve others.',
            'points' => [
                'Music, drama, and creative performances at school events',
                'Community outreach and student leadership opportunities',
                'Structured meetings that build cooperation and school spirit',
            ],
        ],
    ];

    public function index(Request $request)
    {
        $category = $request->get('category', 'academic');

        if (! array_key_exists($category, self::CATEGORIES)) {
            $category = 'academic';
        }

        $clubs = Club::published()
            ->where('category', $category)
            ->orderBy('sort_order')
            ->get();

        return view('clubs.index', [
            'clubs' => $clubs,
            'categories' => self::CATEGORIES,
            'category' => $category,
            'categoryIntro' => self::CATEGORY_INTROS[$category],
        ]);
    }
}
