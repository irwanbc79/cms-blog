@if(!empty($publisherId) && !empty($slot))
    <style>
    .ad-slot-sidebar-desktop { display: none !important; }
    @media (min-width: 1024px) {
        .ad-slot-sidebar-desktop { display: block !important; }
    }
    </style>
    <div class="ad-container ad-sidebar ad-slot-sidebar-desktop {{ $class ?? '' }}"
        style="min-height: 250px; width: 300px; max-width: 100%; contain: layout style;">
        <div class="text-[10px] text-gray-400/80 uppercase tracking-widest text-center mb-1 font-mono">Iklan</div>
        <ins class="adsbygoogle ad-slot-sidebar-desktop" style="display:block; width: 300px; height: 600px;" data-ad-client="{{ $publisherId }}"
            data-ad-slot="{{ $slot }}" data-ad-format="auto" data-full-width-responsive="false" @if(!empty($lazy))
            data-ad-lazy="true" @endif></ins>
        @if(empty($lazy))
            {{-- Pola Resmi Google: CSS media query display:none pada <ins> + JS idempotent guard (cegah double-push & dukung resize/rotasi) --}}
            <script>
            (function() {
                var sidebarAdInitialized = false;
                function tryInitSidebarAd() {
                    if (sidebarAdInitialized) return;
                    if (window.innerWidth >= 1024) {
                        try {
                            (adsbygoogle = window.adsbygoogle || []).push({});
                            sidebarAdInitialized = true;
                            window.__gmaSidebarAdInits = (window.__gmaSidebarAdInits || 0) + 1;
                        } catch (e) {
                            console.warn('[AdSense Sidebar Init Error]', e);
                        }
                    }
                }
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', tryInitSidebarAd);
                } else {
                    tryInitSidebarAd();
                }
                window.addEventListener('resize', tryInitSidebarAd, { passive: true });
                window.addEventListener('orientationchange', tryInitSidebarAd, { passive: true });
            })();
            </script>
        @endif
    </div>
@endif