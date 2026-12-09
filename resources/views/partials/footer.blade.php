@php
    $contactPhones = collect([
        $school['phone'] ?? null,
        $school['phone_2'] ?? null,
        $school['phone_3'] ?? null,
    ])->filter()->implode(' | ');

    $socialLinks = collect([
        ['key' => 'x_url', 'name' => 'X', 'icon' => 'x'],
        ['key' => 'tiktok_url', 'name' => 'TikTok', 'icon' => 'tiktok'],
        ['key' => 'instagram_url', 'name' => 'Instagram', 'icon' => 'instagram'],
        ['key' => 'youtube_url', 'name' => 'YouTube', 'icon' => 'youtube'],
    ])->map(function (array $social) use ($school) {
        $url = trim((string) ($school[$social['key']] ?? ''));
        $scheme = parse_url($url, PHP_URL_SCHEME);

        return $social + ['url' => filter_var($url, FILTER_VALIDATE_URL) && in_array($scheme, ['http', 'https'], true) ? $url : null];
    })->filter(fn (array $social) => $social['url']);
@endphp

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h4>About Us</h4>
                <p>{{ Str::limit($school['tagline'] ?? 'Nsangi Parents\' Primary School — providing quality education from Nursery to P.7.', 160) }}</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ route('about') }}#about-school">About the School</a></li>
                    <li><a href="{{ route('academics.school-fees') }}">School Fees</a></li>
                    <li><a href="{{ route('staff.index') }}">Staff</a></li>
                    <li><a href="{{ route('about') }}#board-of-governors">School Management</a></li>
                    <li><a href="{{ route('pages.show', 'social-responsibility') }}">Social Responsibility</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact Information</h4>
                <ul class="footer-contact">
                    @if(!empty($school['address']))
                        <li class="footer-contact__item">
                            <span class="footer-contact__icon" aria-hidden="true"><x-icons name="map" /></span>
                            <span>{{ $school['address'] }}</span>
                        </li>
                    @endif
                    @if(!empty($school['email']))
                        <li class="footer-contact__item">
                            <span class="footer-contact__icon" aria-hidden="true"><x-icons name="mail" /></span>
                            <a href="mailto:{{ $school['email'] }}">{{ $school['email'] }}</a>
                        </li>
                    @endif
                    @if($contactPhones)
                        <li class="footer-contact__item">
                            <span class="footer-contact__icon" aria-hidden="true"><x-icons name="phone" /></span>
                            <span>{{ $contactPhones }}</span>
                        </li>
                    @endif
                </ul>
            </div>
            <div>
                <h4>Useful Links</h4>
                <ul>
                    <li><a href="{{ route('news.index') }}">School News</a></li>
                    <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
                    <li><a href="{{ route('school-programme') }}">School Programme</a></li>
                    <li><a href="{{ route('applications.primary.create') }}">Apply Online</a></li>
                    <li><a href="{{ route('contact') }}">Contact the School</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            @if($socialLinks->isNotEmpty())
                <nav class="footer-social" aria-label="Social media">
                    @foreach($socialLinks as $social)
                        <a href="{{ $social['url'] }}" aria-label="{{ $social['name'] }}" title="{{ $social['name'] }}" target="_blank" rel="noopener noreferrer">
                            <x-icons :name="$social['icon']" />
                        </a>
                    @endforeach
                </nav>
            @endif
            <p>&copy; {{ date('Y') }} {{ $school['school_name'] ?? "Nsangi Parents' Primary School" }}. All rights reserved.</p>
        </div>
    </div>
</footer>
