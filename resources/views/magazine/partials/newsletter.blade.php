@if(!empty($siteSettings['footer_ad']))
    <div class="container footer-ad-container">
        <div class="footer-ad">
            @if(!empty($siteSettings['footer_ad_url']))<a href="{{ $siteSettings['footer_ad_url'] }}" aria-label="{{ ($siteSettings['footer_ad_alt'] ?? '') ?: 'Advertisement' }}">@endif
            <img src="{{ asset($siteSettings['footer_ad']) }}" alt="{{ ($siteSettings['footer_ad_alt'] ?? '') ?: 'Advertisement' }}" width="970" height="250" loading="lazy">
            @if(!empty($siteSettings['footer_ad_url']))</a>@endif
        </div>
    </div>
@endif
<section class="newsletter-band" id="newsletter">
    <div class="container newsletter-inner">
        <div><span class="newsletter-kicker">THE MW LETTER</span><h2>Want more premium lifestyle content?<br>Subscribe now!</h2></div>
        @if(session('newsletter_success'))
            <strong class="newsletter-success" role="status">{{ session('newsletter_success') }}</strong>
        @else
            <form class="newsletter-form" method="post" action="{{ route('newsletter.subscribe') }}">
                @csrf
                <input type="text" name="name" placeholder="Name" aria-label="Name">
                <input type="email" name="email" placeholder="Email address" aria-label="Email address" required>
                @error('email')<small class="newsletter-error">{{ $message }}</small>@enderror
                <button type="submit">Subscribe</button>
            </form>
        @endif
    </div>
</section>
