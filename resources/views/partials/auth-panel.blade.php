{{--
    Brand panel for the standalone auth pages (login, register).
    Shown beside the form card from 992px; hidden below (see .auth-panel in
    partials/simaksi-tokens), where the card's own .auth-brand row takes over.

    @param string   $heading  short promise, rendered as a styled <p> (the page keeps one h1)
    @param string[] $points   three short benefits
--}}
<aside class="auth-panel" aria-label="Tentang SIMAKSI">
    <div class="auth-panel-brand">
        <img src="{{ asset('images/logo.png') }}" alt="" class="auth-panel-logo" width="56" height="56">
        <div>
            <div class="auth-panel-brand-name">SIMAKSI.COM</div>
            <div class="auth-panel-lead">Sistem Informasi Manajemen Pendakian</div>
        </div>
    </div>

    <p class="auth-panel-title">{{ $heading }}</p>

    <ul class="auth-panel-points">
        @foreach ($points as $point)
            <li><i class="fa fa-circle-check" aria-hidden="true"></i><span>{{ $point }}</span></li>
        @endforeach
    </ul>
</aside>
