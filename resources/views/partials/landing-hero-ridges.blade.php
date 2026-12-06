{{--
    Hero background: three ridge silhouettes, far -> near.
    data-speed = on-screen speed relative to page scroll (text = 1), so the
    far ridge (0.15) drifts slowest. Animated by partials/landing-motion.
    Purely decorative: hidden from assistive tech and from pointer input.
--}}
<div class="landing-hero-layer landing-hero-layer--far" data-parallax-layer data-speed="0.15">
    <svg aria-hidden="true" focusable="false" viewBox="0 0 1440 320" preserveAspectRatio="none">
        <path d="M0 214 L96 176 L188 198 L300 128 L404 178 L520 112 L640 166 L760 92 L884 150 L1000 118 L1124 172 L1236 120 L1344 160 L1440 132 L1440 320 L0 320 Z"/>
    </svg>
</div>
<div class="landing-hero-layer landing-hero-layer--mid" data-parallax-layer data-speed="0.3">
    <svg aria-hidden="true" focusable="false" viewBox="0 0 1440 320" preserveAspectRatio="none">
        <path d="M0 246 L140 200 L268 236 L392 172 L536 226 L672 166 L812 222 L948 186 L1088 236 L1228 190 L1340 226 L1440 204 L1440 320 L0 320 Z"/>
    </svg>
</div>
<div class="landing-hero-layer landing-hero-layer--near" data-parallax-layer data-speed="0.45">
    <svg aria-hidden="true" focusable="false" viewBox="0 0 1440 320" preserveAspectRatio="none">
        <path d="M0 278 L176 240 L340 272 L512 228 L692 266 L868 232 L1036 270 L1212 242 L1440 266 L1440 320 L0 320 Z"/>
    </svg>
</div>
