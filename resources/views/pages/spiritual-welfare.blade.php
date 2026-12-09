@extends('layouts.app')

@section('title', 'Islamic & Moral Welfare — ' . ($school['school_name'] ?? "Nsangi Parents' Primary School"))

@section('content')
@include('partials.page-hero', [
    'title' => 'Islamic & Moral Welfare',
    'subtitle' => 'Nurturing faith, adab, and responsibility in young Muslims',
])

<section class="page-content">
    <div class="container">
        <p class="students-intro">As an Islam-based school, {{ $school['school_name'] ?? "Nsangi Parents' Primary School" }} helps pupils grow in taqwa, good character, and respect for Allah, their teachers, parents, and one another.</p>

        <div class="grid-2 student-activity-grid">
            <div class="card student-activity-card">
                <div class="feature-card__icon feature-card__icon--green" aria-hidden="true">
                    <x-icons name="star" />
                </div>
                <h3>Duha &amp; Daily Adhkar</h3>
                <p>School days begin with remembrance of Allah and short supplications that help pupils start learning with calm hearts and focused minds.</p>
            </div>

            <div class="card student-activity-card">
                <div class="feature-card__icon feature-card__icon--red" aria-hidden="true">
                    <x-icons name="mosque" />
                </div>
                <h3>Islamic Studies &amp; Qur’an</h3>
                <p>Pupils learn Qur’an reading, basic fiqh, Islamic history, and manners (adab) appropriate to their age, guided by qualified teachers.</p>
            </div>

            <div class="card student-activity-card">
                <div class="feature-card__icon feature-card__icon--green" aria-hidden="true">
                    <x-icons name="compass" />
                </div>
                <h3>Guidance &amp; Counselling</h3>
                <p>Teachers and school leaders offer gentle guidance so children learn to make honest choices, solve problems peacefully, and seek help when they need it.</p>
            </div>

            <div class="card student-activity-card">
                <div class="feature-card__icon feature-card__icon--red" aria-hidden="true">
                    <x-icons name="users" />
                </div>
                <h3>Islamic Societies</h3>
                <p>Pupils join age-appropriate Muslim pupils’ clubs for recitation, quizzes, nasheeds, and talks that strengthen brotherhood, sisterhood, and school spirit.</p>
            </div>

            <div class="card student-activity-card">
                <div class="feature-card__icon feature-card__icon--green" aria-hidden="true">
                    <x-icons name="award" />
                </div>
                <h3>Moral &amp; Pastoral Care</h3>
                <p>Religious teachers support pupils with counselling, salah arrangements, and reminders about cleanliness, honesty, and discipline in line with Islamic teaching.</p>
            </div>

            <div class="card student-activity-card">
                <div class="feature-card__icon feature-card__icon--red" aria-hidden="true">
                    <x-icons name="heart" />
                </div>
                <h3>Charity &amp; Service (Sadaqah)</h3>
                <p>Pupils learn to care for others through simple acts of charity, visits, and service projects that put compassion and generosity into practice.</p>
            </div>
        </div>
    </div>
</section>
@endsection