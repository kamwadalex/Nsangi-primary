@extends('layouts.app')

@section('title', 'About Us — ' . ($school['school_name'] ?? "Nsangi Parents' Primary School"))
@section('meta_description', \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $school['about_school_content'] ?? ($school['tagline'] ?? "About Nsangi Parents' Primary School.")), 155))

@section('content')
@include('partials.page-hero', ['title' => 'About Us'])

<section class="about-page">
    <div class="container">
        <section id="about-school" class="about-section">
            <div class="about-section__header">
                <span class="label">Who We Are</span>
                <h2>About the School</h2>
            </div>
            <div class="about-intro-grid">
                <div class="about-intro-grid__media">
                    <x-school-image
                        :src="$school['about_image'] ?? null"
                        variant="landscape"
                        label="School Campus Photo"
                        alt="About the school"
                    />
                </div>
                <div class="prose about-intro-grid__story">
                    @if(!empty($school['about_school_content']))
                        <x-plain-text :text="$school['about_school_content']" />
                    @else
                        <p>{{ $school['tagline'] ?? "Nsangi Parents' Primary School is a mixed day and boarding school offering Nursery to P.7 education." }}</p>
                    @endif
                </div>
            </div>
        </section>

        @if(!empty($school['school_story']))
        <section id="school-history" class="about-section">
            <div class="about-section__header">
                <span class="label">Our Story</span>
                <h2>The Humble Beginning of the School</h2>
            </div>
            <div class="prose about-section__intro">
                <x-plain-text :text="$school['school_story']" />
            </div>
        </section>
        @endif

        <section id="our-values" class="about-section">
            <div class="about-section__header">
                <span class="label">What Guides Us</span>
                <h2>Mission, Vision &amp; Core Values</h2>
            </div>
            @include('partials.school-values')
        </section>

        @if($headTeachers->isNotEmpty())
        <section id="head-teachers" class="about-section">
            <div class="about-section__header">
                <span class="label">Leadership</span>
                <h2>Head Teachers</h2>
            </div>
            <div class="about-profiles-grid">
                @foreach($headTeachers as $profile)
                    @include('partials.about-profile-card', ['profile' => $profile])
                @endforeach
            </div>
        </section>
        @endif

        @if($boardMembers->isNotEmpty())
        <section id="board-of-governors" class="about-section">
            <div class="about-section__header">
                <span class="label">Governance</span>
                <h2>Board of Governors</h2>
            </div>
            <div class="prose about-section__intro">
                <p>The Board of Governors provides strategic oversight for the school. Members represent parents, staff, Muslim community leaders, and the wider Nsangi community in guiding the school's development.</p>
            </div>
            <div class="about-profiles-grid">
                @foreach($boardMembers as $profile)
                    @include('partials.about-profile-card', ['profile' => $profile])
                @endforeach
            </div>
        </section>
        @endif

        @if($ptaMembers->isNotEmpty())
        <section id="pta" class="about-section">
            <div class="about-section__header">
                <span class="label">Partnership</span>
                <h2>Parents' Teachers' Association</h2>
            </div>
            <div class="prose about-section__intro">
                <p>The Parents' Teachers' Association brings together parents and teachers to support pupil welfare, learning at home and school, and development projects for the whole school.</p>
            </div>
            <div class="about-profiles-grid">
                @foreach($ptaMembers as $profile)
                    @include('partials.about-profile-card', ['profile' => $profile])
                @endforeach
            </div>
        </section>
        @endif

        @if($founders->isNotEmpty())
        <section id="school-founders" class="about-section">
            <div class="about-section__header">
                <span class="label">Our Roots</span>
                <h2>School Founders</h2>
            </div>
            <div class="prose about-section__intro">
                <p>{{ $school['school_name'] ?? "Nsangi Parents' Primary School" }} was founded by parents and community members who wanted accessible, quality Islamic-based primary education for children in Nsangi.</p>
            </div>
            <div class="about-profiles-grid">
                @foreach($founders as $profile)
                    @include('partials.about-profile-card', ['profile' => $profile])
                @endforeach
            </div>
        </section>
        @endif

        <section id="school-life" class="about-section">
            <div class="about-section__header">
                <span class="label">Life at School</span>
                <h2>Day &amp; Boarding Life</h2>
            </div>
            <div class="grid-2">
                <div class="card">
                    <h3>Day Pupils</h3>
                    <p>Day pupils follow a full timetable of lessons, Islamic studies, games, and clubs, then return home with clear communication to parents about progress and school activities.</p>
                </div>
                <div class="card">
                    <h3>Boarding Shelter &amp; Care</h3>
                    <p>Boarders stay in supervised dormitories with safe shelter, warm meals, laundry routines, and caring matrons or teachers who watch over pupils’ health, hygiene, and bedtime.</p>
                </div>
                <div class="card">
                    <h3>Boarding Routines</h3>
                    <p>Structured morning and evening routines include cleanliness, supervised prep time, salah where applicable, and rest so children feel secure away from home.</p>
                </div>
                <div class="card">
                    <h3>Parent Partnership</h3>
                    <p>Families receive updates on boarding welfare, visitation days, and requirements for bedding, uniforms, and personal items. Contact the school office for current boarding places and fees.</p>
                </div>
            </div>
        </section>

        @if(!empty($school['school_anthem']))
        <section id="school-anthem" class="about-section">
            <div class="about-section__header">
                <span class="label">School Pride</span>
                <h2>School Anthem</h2>
            </div>
            <div class="about-anthem card">
                    <div class="about-anthem__viewport" aria-label="School anthem lyrics">
                        <div class="about-anthem__track">
                            <div class="about-anthem__lyrics"><x-plain-text :text="$school['school_anthem']" /></div>
                            <div class="about-anthem__lyrics" aria-hidden="true"><x-plain-text :text="$school['school_anthem']" /></div>
                        </div>
                    </div>
            </div>
        </section>
        @endif

        @if(!empty($school['mission_objectives']) || !empty($school['short_term_objectives']))
        <section id="objectives" class="about-section">
            <div class="about-section__header">
                <span class="label">Our Direction</span>
                <h2>School Objectives</h2>
            </div>
            <div class="grid-2">
                @foreach([
                    ['mission_objectives', 'School Mission Objectives'],
                    ['short_term_objectives', 'Short Term Objectives'],
                ] as [$field, $heading])
                    @if(!empty($school[$field]))
                        <div class="card">
                            <h3>{{ $heading }}</h3>
                            <ul>
                                @foreach(preg_split('/\r\n|\r|\n/', $school[$field]) as $objective)
                                    @if(trim($objective) !== '')
                                        <li>{{ $objective }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
        @endif
    </div>
</section>
@endsection