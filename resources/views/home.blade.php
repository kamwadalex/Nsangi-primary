@extends('layouts.app')

@section('title', ($school['school_name'] ?? "Nsangi Parents' Primary School") . ' — Home')
@section('meta_description', $school['tagline'] ?? ($school['motto'] ?? "Nsangi Parents' Primary School in Nsangi, Uganda."))

@section('content')
<section class="hero">
    <div class="hero__media">
        @if(!empty($school['hero_image']))
            <x-school-image
                :src="$school['hero_image']"
                variant="hero"
                label="Welcome banner"
                alt="Welcome banner"
            />
        @endif
    </div>
    <div class="hero__content container">
        <p class="label hero-label">Welcome to</p>
        <h2>{{ $school['school_name'] ?? "Nsangi Parents' Primary School" }}</h2>
        @if(!empty($school['motto']))
            <p class="tagline hero-tagline">{{ $school['motto'] }}</p>
        @endif
        <div class="hero-actions">
            <a href="{{ route('applications.primary.create') }}" class="btn btn-primary">Apply Online</a>
            <a href="{{ route('about') }}#about-school" class="btn btn-outline btn-contact">Discover Our School</a>
        </div>
    </div>
</section>

<section class="section admissions-callout" id="admissions">
    <div class="container admissions-callout__inner">
        <div>
            <span class="label">Admissions</span>
            <h2>Take the next step for your child</h2>
            <p>Nsangi Parents' Primary School welcomes learners from Nursery to P.7 in a supportive mixed day and boarding environment.</p>
        </div>
        <div class="admissions-callout__actions">
            <a href="{{ route('academics.school-fees') }}" class="btn btn-primary">View School Fees</a>
            <a href="{{ route('applications.primary.create') }}" class="btn btn-outline">Apply Online</a>
        </div>
    </div>
</section>

@if(!empty($school['levels_offered']) || !empty($school['admission_status']) || !empty($school['center_number']))
<section class="section school-profile-strip">
    <div class="container grid-3">
        @if(!empty($school['levels_offered']))
            <div class="stat-box">
                <div class="label">Levels Offered</div>
                <div class="number">{{ $school['levels_offered'] }}</div>
            </div>
        @endif
        @if(!empty($school['admission_status']))
            <div class="stat-box">
                <div class="label">Admissions</div>
                <div class="number">{{ $school['admission_status'] }}</div>
            </div>
        @endif
        @if(!empty($school['center_number']))
            <div class="stat-box">
                <div class="label">Center Number</div>
                <div class="number">{{ $school['center_number'] }}</div>
            </div>
        @endif
    </div>
</section>
@endif

@if(!empty($school['head_teacher_message']) || !empty($school['head_teacher_name']))
<section class="section">
    <div class="container head-teacher-grid">
        @include('partials.director-portrait')
        <div>
            <div class="section-header" style="text-align: left;">
                <span class="label">Message from the Director</span>
                <h2>{{ $school['head_teacher_name'] ?? 'Director' }}</h2>
            </div>
            <div class="prose">
                @if(!empty($school['head_teacher_message']))
                    <x-plain-text :text="$school['head_teacher_message']" />
                @else
                    <p>Welcome to our school community. A message from the Director will be shared here soon.</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endif

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="label">Introduction</span>
            <h2>The Humble Beginning of the School</h2>
        </div>
        <div class="about-intro-grid">
            <div class="about-intro-grid__media">
                <x-school-image
                    :src="$school['about_image'] ?? null"
                    variant="landscape"
                    label="School building"
                    alt="School building"
                />
            </div>
            <div class="prose about-intro-grid__story">
                @if(!empty($school['home_story']))
                    <x-plain-text :text="$school['home_story']" />
                @else
                    <p>{{ $school['tagline'] ?? 'Nsangi Parents\' Primary School is a mixed day and boarding school offering Nursery to P.7 education.' }}</p>
                @endif
            </div>
        </div>
        @include('partials.school-values')
        <div style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('about') }}" class="btn btn-primary">More About Us</a>
        </div>
    </div>
</section>

@if(!empty($school['years_existence']))
<section class="section">
    <div class="container" style="max-width: 300px;">
        <div class="stat-box">
            <div class="stat-box__icon" aria-hidden="true">
                <x-icons name="calendar" />
            </div>
            <div class="number">{{ $school['years_existence'] }}</div>
            <div class="label">Years of Existence</div>
        </div>
    </div>
</section>
@endif

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="label">Learning at Our School</span>
            <h2>Why Education at {{ $school['school_name'] ?? "Nsangi Parents' Primary School" }}</h2>
        </div>
        <div class="grid-3">
            @foreach([
                ['Learning Environment', 'building', 'green', 'We offer a secure and nurturing environment that supports personal growth, good behaviour, and strong academic foundations from Nursery to P.7.'],
                ['School Facilities', 'users', 'red', 'Our campus provides classrooms, boarding facilities, play areas, and spaces for co-curricular activities that support whole-child learning.'],
                ['Academic Progress', 'trophy', 'green', 'We encourage steady progress in literacy, numeracy, sciences, and life skills, and recognise pupils who work hard throughout the year.'],
                ['Islamic & Moral Welfare', 'mosque', 'red', 'Pupils learn Qur’an, salah, adab, and good conduct as part of everyday school life in our Islam-based community.'],
                ['Games & Sports', 'sport', 'green', 'Learners take part in football and other games that build fitness, teamwork, and confidence.'],
                ['Dance and Drama', 'music', 'red', 'Pupils showcase talent through music, dance, drama, and school celebrations.'],
            ] as [$title, $icon, $color, $text])
            <div class="card feature-card">
                <div class="feature-card__icon feature-card__icon--{{ $color }}" aria-hidden="true">
                    <x-icons :name="$icon" />
                </div>
                <h3>{{ $title }}</h3>
                <p>{{ $text }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

@if($adminStaff->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="label">Leadership</span>
            <h2>Our School's Administrative Heads</h2>
        </div>
        <div class="staff-grid staff-grid--home">
            @foreach($adminStaff as $member)
                @include('partials.staff-member-card', ['member' => $member])
            @endforeach
        </div>
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="{{ route('staff.index', ['category' => 'administration']) }}" class="btn btn-outline">View All Administration</a>
        </div>
    </div>
</section>
@endif

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="label">School Gallery</span>
            <h2>Our School's Special Moments</h2>
        </div>
        @if($galleryItems->contains(fn ($item) => !empty($item->image)))
            <div class="gallery-grid">
                @foreach($galleryItems->take(8) as $item)
                    @if($item->image)
                        <div class="gallery-item">
                            <button type="button" class="gallery-item__trigger" data-gallery-image="{{ \App\Support\StoragePublicPath::url($item->image) }}" data-gallery-title="{{ $item->title ?? 'School gallery photo' }}" aria-label="View {{ $item->title ?? 'school gallery photo' }}">
                                <x-school-image :src="$item->image" variant="gallery" :label="$item->title ?? 'Gallery photo'" :alt="$item->title ?? 'Gallery photo'" />
                            </button>
                        </div>
                    @endif
                @endforeach
            </div>
            <div style="text-align: center; margin-top: 1.5rem;">
                <a href="{{ route('gallery.index') }}" class="btn btn-primary">Go to Gallery</a>
            </div>
        @else
            <p class="empty-state" style="text-align: center;">Gallery photos will appear here once they are published.</p>
        @endif
    </div>
</section>

@if($latestPosts->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="label">Latest News &amp; School Events</span>
            <h2>News from School Events</h2>
        </div>
        <div class="grid-3">
            @foreach($latestPosts as $post)
                @include('partials.post-card', ['post' => $post])
            @endforeach
        </div>
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="{{ route('news.index') }}" class="btn btn-outline">View All News</a>
        </div>
    </div>
</section>
@endif

@if($upcomingEvents->isNotEmpty())
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="label">Upcoming Events</span>
            <h2>School Calendar</h2>
        </div>
        <div class="calendar-grid">
            @foreach($upcomingEvents as $event)
                @include('partials.calendar-card', ['event' => $event])
            @endforeach
        </div>
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="{{ route('events.index') }}" class="btn btn-outline">View All Events</a>
        </div>
    </div>
</section>
@endif

@include('partials.testimonials-marquee', ['testimonials' => $testimonials])

@endsection