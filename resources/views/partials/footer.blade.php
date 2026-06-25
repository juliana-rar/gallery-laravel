@push('extra_css')
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
@endpush
<footer>
    @if ($site_settings->instagram_url || $site_settings->tiktok_url)
    <div class="footer-social">
        @if ($site_settings->instagram_url)
        <a href="{{ $site_settings->instagram_url }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        @endif
        @if ($site_settings->tiktok_url)
        <a href="{{ $site_settings->tiktok_url }}" target="_blank" rel="noopener" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
        @endif
    </div>
    @endif
    <img class="footer-signature" src="{{ $site_settings->url('footer_signature') ?: asset('dessign/signature.png') }}" alt="{{ $site_settings->site_title ?: 'Sigfrid' }}">
</footer>
