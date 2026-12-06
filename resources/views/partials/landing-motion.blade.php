{{--
    Landing scroll effects (GSAP ScrollTrigger). Pushed into layouts.main's
    @stack('scripts') by landing.blade.php only.

    Markup it drives (landing.blade.php + partials/landing-hero-ridges):
      [data-hero] > [data-parallax-layer][data-speed]   hero parallax
      [data-feature-pin] [data-feature-panel|step|progress]  pinned features
      [data-hscroll] > [data-hscroll-track]              horizontal gunung cards

    The page is complete without this script: with reduced motion, below
    768px, or if the CDN fails, features stay a grid and the cards stay a
    native swipe row. html.landing-motion switches the CSS into stage mode
    and only exists while the wide + motion media query matches.
--}}
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>
<script>
(function () {
    if (!window.gsap || !window.ScrollTrigger) return;

    gsap.registerPlugin(ScrollTrigger);
    ScrollTrigger.config({ ignoreMobileResize: true });

    var root = document.documentElement;
    var hero = document.querySelector('[data-hero]');
    var layers = gsap.utils.toArray('[data-parallax-layer]');
    var features = document.querySelector('[data-feature-pin]');
    var panels = gsap.utils.toArray('[data-feature-panel]');
    var steps = gsap.utils.toArray('[data-feature-step]');
    var progress = document.querySelector('[data-feature-progress]');
    var hscroll = document.querySelector('[data-hscroll]');
    var track = document.querySelector('[data-hscroll-track]');

    // Sticky navbar height: pinned sections start right below it.
    function navOffset() {
        var nav = document.querySelector('.app-navbar');
        return nav ? nav.offsetHeight : 0;
    }

    function setActiveStep(index) {
        steps.forEach(function (step, i) { step.classList.toggle('is-active', i === index); });
    }

    var mm = gsap.matchMedia();

    mm.add({
        motion: '(prefers-reduced-motion: no-preference)',
        // Height too: a landscape phone (e.g. 932x430) is wide but too short
        // for a pinned stage, and must keep native scrolling.
        wide: '(min-width: 768px) and (min-height: 600px)'
    }, function (context) {
        var c = context.conditions;
        if (!c.motion) return;

        // Stage-mode CSS must be in place before any trigger measures layout.
        if (c.wide) root.classList.add('landing-motion');

        // 1. Hero parallax: each ridge moves at data-speed x the page scroll
        //    (text = 1), so it drifts down by (1 - speed) of the distance scrolled.
        if (hero && layers.length) {
            var heroEnd = function () { return hero.getBoundingClientRect().bottom + window.scrollY; };
            layers.forEach(function (layer) {
                var speed = parseFloat(layer.dataset.speed) || 0;
                gsap.to(layer, {
                    y: function () { return heroEnd() * (1 - speed); },
                    ease: 'none',
                    scrollTrigger: { trigger: hero, start: 0, end: heroEnd, scrub: true, invalidateOnRefresh: true }
                });
            });
        }

        // Phones: no pinning, just a light reveal of the stacked feature cards.
        if (!c.wide) {
            panels.forEach(function (panel) {
                gsap.from(panel, {
                    opacity: 0, y: 24, duration: 0.6, ease: 'power2.out',
                    scrollTrigger: { trigger: panel, start: 'top 85%', once: true }
                });
            });
            return;
        }

        // 2. Pinned features: hold the section, swap one panel per screen of scroll.
        if (features && panels.length > 1) {
            var n = panels.length;
            gsap.set(panels, { opacity: 0, y: 32 });
            gsap.set(panels[0], { opacity: 1, y: 0 });
            setActiveStep(0);

            var tl = gsap.timeline({
                scrollTrigger: {
                    trigger: features,
                    start: function () { return 'top top+=' + navOffset(); },
                    end: function () { return '+=' + (n * window.innerHeight); },
                    pin: true,
                    scrub: 0.5,
                    snap: { snapTo: 1 / (n - 1), duration: { min: 0.2, max: 0.5 }, ease: 'power1.inOut' },
                    invalidateOnRefresh: true,
                    onUpdate: function (self) { setActiveStep(Math.round(self.progress * (n - 1))); }
                }
            });
            // Overlapping crossfade: the next panel starts fading in before the
            // current one is gone, so the stage is never blank mid-scroll.
            for (var i = 1; i < n; i++) {
                tl.to(panels[i - 1], { opacity: 0, y: -32, duration: 0.5, ease: 'power1.in' }, i - 1)
                  .to(panels[i], { opacity: 1, y: 0, duration: 0.5, ease: 'power1.out' }, i - 0.75);
            }
            if (progress) {
                tl.fromTo(progress, { scaleX: 1 / n }, { scaleX: 1, duration: n - 1, ease: 'none' }, 0);
            }
        }

        // 3. Horizontal gunung cards: vertical scroll slides the track sideways.
        var onCardFocus = null;
        if (hscroll && track) {
            var distance = function () { return Math.max(0, track.scrollWidth - track.clientWidth); };
            var slide = gsap.to(track, {
                x: function () { return -distance(); },
                ease: 'none',
                scrollTrigger: {
                    trigger: hscroll,
                    start: function () { return 'top top+=' + navOffset(); },
                    end: function () { return '+=' + distance(); },
                    pin: true,
                    scrub: true,
                    invalidateOnRefresh: true
                }
            });

            // Keyboard: tabbing to an off-screen card scrolls the page to the
            // point where that card is in view (1px of scroll = 1px of slide).
            onCardFocus = function (event) {
                var card = event.target.closest('.landing-gunung-card');
                if (!card) return;
                hscroll.scrollLeft = 0; // undo the browser's own focus scroll on the clipped section
                var st = slide.scrollTrigger;
                var x = Math.min(distance(), Math.max(0, card.offsetLeft - 16));
                window.scrollTo({ top: st.start + x, behavior: 'auto' });
            };
            track.addEventListener('focusin', onCardFocus);
        }

        return function () {
            root.classList.remove('landing-motion');
            setActiveStep(-1);
            if (onCardFocus) track.removeEventListener('focusin', onCardFocus);
            // Reverting the scrubbed tween leaves an identity translate inline;
            // drop it after the context revert so the native swipe row is pristine.
            requestAnimationFrame(function () {
                if (track && !root.classList.contains('landing-motion')) {
                    gsap.set(track, { clearProps: 'transform,translate,rotate,scale' });
                }
            });
        };
    });

    window.addEventListener('load', function () { ScrollTrigger.refresh(); });
})();
</script>
