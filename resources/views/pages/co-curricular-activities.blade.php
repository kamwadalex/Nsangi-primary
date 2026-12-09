@extends('layouts.app')

@section('title', 'Co-curricular Activities — ' . ($school['school_name'] ?? "Nsangi Parents' Primary School"))
@section('meta_description', 'Sports, music, dance, drama, clubs, and creative activities at ' . ($school['school_name'] ?? "Nsangi Parents' Primary School") . '.')

@section('content')
@include('partials.page-hero', ['title' => 'Co-curricular Activities'])

<section class="page-content">
    <div class="container prose" style="margin-bottom: 2rem;">
        <x-plain-text :text="$page->content" />
    </div>

    <div class="container">
        <div class="section-header" style="text-align: left; margin-bottom: 1.25rem;">
            <span class="label">Sports &amp; Games</span>
            <h2>On the Field</h2>
        </div>
        <div class="grid-2 student-activity-grid">
            @forelse($sportsImages as $item)
                <div class="card student-activity-card">
                    @if($item->image)
                        <div class="student-activity-card__media">
                            <x-school-image
                                :src="$item->image"
                                variant="landscape"
                                :label="$item->title"
                                :alt="$item->title"
                            />
                        </div>
                    @endif
                    <div class="feature-card__icon feature-card__icon--green" aria-hidden="true">
                        <x-icons name="sport" />
                    </div>
                    <h3>{{ $item->title }}</h3>
                    <p>{{ $item->caption ?: 'Pupils build teamwork, fitness, and confidence through organised games and sports.' }}</p>
                </div>
            @empty
                <div class="card">
                    <div class="feature-card__icon feature-card__icon--green" aria-hidden="true">
                        <x-icons name="sport" />
                    </div>
                    <h3>Sports &amp; Games</h3>
                    <p>Pupils take part in football and other games that build fitness, discipline, and teamwork.</p>
                </div>
            @endforelse
        </div>

        @if($artsImages->isNotEmpty())
        <div class="section-header" style="text-align: left; margin: 2.5rem 0 1.25rem;">
            <span class="label">Music, Dance &amp; Drama</span>
            <h2>Talent on Stage</h2>
        </div>
        <div class="gallery-grid">
            @foreach($artsImages as $item)
                @if($item->image)
                    <div class="gallery-item">
                        <button type="button" class="gallery-item__trigger" data-gallery-image="{{ \App\Support\StoragePublicPath::url($item->image) }}" data-gallery-title="{{ $item->title }}" aria-label="View {{ $item->title }}">
                            <x-school-image :src="$item->image" variant="gallery" :label="$item->title" :alt="$item->title" />
                        </button>
                    </div>
                @endif
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection