@extends('blog.layouts.blog', ['site' => $site, 'seo' => $seo])

@section('title', $seo['title'])
@section('description', $seo['description'])
@section('og_type', 'article')
@section('og_title', $seo['title'])

@push('head')
@php
  $keywords = !empty($article->tags) ? (is_array($article->tags) ? implode(', ', $article->tags) : $article->tags) : ($article->pillar ?: 'ekspor, impor, logistik, bea cukai');
@endphp
<meta name="keywords" content="{{ $keywords }}">
@if($article->schema_faq && count($article->schema_faq) > 0)
@php
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($article->schema_faq)->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => (string) ($faq['question'] ?? $faq['q'] ?? ''),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => (string) ($faq['answer'] ?? $faq['a'] ?? ''),
            ],
        ])->values()->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endif
@endpush

@push('schema')
@php
    $breadcrumbItems = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Blog', 'item' => url('/blog')],
    ];
    if (! empty($breadcrumbs[1]['url'])) {
        $breadcrumbItems[] = [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => (string) $breadcrumbs[1]['label'],
            'item' => (string) $breadcrumbs[1]['url'],
        ];
    }
    $breadcrumbItems[] = [
        '@type' => 'ListItem',
        'position' => count($breadcrumbItems) + 1,
        'name' => (string) $article->title,
        'item' => url('/blog/' . $article->slug),
    ];
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbItems,
    ];

    $publisherSchema = [
        '@type' => 'Organization',
        'name' => (string) $site->company_name,
    ];
    if ($site->logo_url) {
        $publisherSchema['logo'] = ['@type' => 'ImageObject', 'url' => (string) $site->logo_url];
    }

    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => (string) $article->title,
        'description' => (string) $seo['description'],
        'author' => [
            '@type' => 'Organization',
            'name' => (string) ($seo['author'] ?? $site->company_name),
        ],
        'publisher' => $publisherSchema,
        'datePublished' => $seo['published_time'],
        'dateModified' => $seo['modified_time'],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => (string) $seo['canonical'],
        ],
    ];
    if ($article->featured_image_url) {
        $articleSchema['image'] = (string) $article->featured_image_url;
    }
    if (! empty($article->tags)) {
        $articleSchema['keywords'] = is_array($article->tags) ? implode(', ', $article->tags) : (string) $article->tags;
    }
    if ($article->word_count) {
        $articleSchema['wordCount'] = (int) $article->word_count;
    }
@endphp
{{-- BreadcrumbList Schema --}}
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

{{-- Article Schema --}}
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@section('content')
{{-- Reading progress bar --}}
<div id="read-progress" class="fixed top-0 left-0 h-1 bg-teal z-[60] w-0 transition-[width] duration-150"></div>
<script>
document.addEventListener('scroll',function(){
  var el=document.getElementById('read-progress');if(!el)return;
  var h=document.documentElement,b=document.body;
  var st=(h.scrollTop||b.scrollTop),sh=(h.scrollHeight||b.scrollHeight)-h.clientHeight;
  el.style.width=(sh>0?(st/sh*100):0)+'%';
},{passive:true});
</script>

{{-- Breadcrumbs --}}
<nav class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-2" aria-label="Breadcrumb">
    <ol class="flex items-center gap-2 text-sm text-gray-500" itemscope itemtype="https://schema.org/BreadcrumbList">
        @foreach($breadcrumbs as $index => $crumb)
        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="flex items-center gap-2">
            @if($index > 0)
            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            @endif
            @if($crumb['url'])
            <a href="{{ $crumb['url'] }}" itemprop="item" class="hover:text-teal transition-colors font-medium">
                <span itemprop="name">{{ $crumb['label'] }}</span>
            </a>
            @else
            <span itemprop="name" class="text-teal-deep font-semibold">{{ $crumb['label'] }}</span>
            @endif
            <meta itemprop="position" content="{{ $index + 1 }}">
        </li>
        @endforeach
    </ol>
</nav>

@php
    $adSvc = $adService ?? new \App\Services\Ads\AdService($site);
@endphp

{{-- Main Article & Desktop Sidebar Layout --}}
<div id="reading-progress" aria-hidden="true"></div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="article-layout-grid">
        {{-- Main Article Content Column --}}
        <article class="article-main-col">
            {{-- Pillar & Tags --}}
            <div class="flex flex-wrap items-center gap-3 mb-4">
                @if($article->pillar)
                <a href="{{ url('/blog?pillar=' . $article->pillar) }}"
                   class="px-3 py-1 rounded-full text-xs font-bold bg-teal-pale text-teal-dark hover:bg-teal-pale/80 border border-teal/10 transition-colors">
                    {{ ucfirst($article->pillar) }}
                </a>
                @endif
                @if(!empty($article->tags))
                    @foreach(array_slice($article->tags, 0, 3) as $tag)
                    <span class="px-2.5 py-0.5 rounded-full text-xs bg-gray-50 text-gray-500 border border-gray-100 font-medium">{{ $tag }}</span>
                    @endforeach
                @endif
            </div>

            {{-- Title --}}
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-gray-900 leading-tight mb-4">
                {{ $article->title }}
            </h1>

            {{-- Meta Info --}}
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-6 pb-6 border-b border-gray-100">
                <a href="{{ route('blog.about') }}" rel="author" class="flex items-center gap-1.5 font-semibold text-teal-dark hover:text-teal transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    {{ $seo['author'] }}
                </a>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $article->published_at?->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                </span>
                @if($article->updated_at && $article->published_at && $article->updated_at->gt($article->published_at->copy()->addDay()))
                <span class="flex items-center gap-1.5" title="Tanggal pembaruan isi atau metadata">
                    Diperbarui {{ $article->updated_at->locale('id')->isoFormat('D MMMM YYYY') }}
                </span>
                @endif
                @if($article->estimated_read_time)
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $article->estimated_read_time }} min read
                </span>
                @endif
                @if($article->word_count)
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    {{ number_format($article->word_count) }} kata
                </span>
                @endif
                {{-- Share buttons --}}
                @php $shareUrl = urlencode(url('/blog/' . $article->slug)); $shareTitle = urlencode($article->title); @endphp
                <span class="flex items-center gap-2 ml-auto">
                    <span class="text-xs text-gray-400 font-medium hidden sm:inline">Bagikan:</span>
                    <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp" class="w-8 h-8 rounded-full bg-teal-pale text-teal-deep flex items-center justify-center hover:bg-teal hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.16 5.335 5.495 0 12.05 0c3.18.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448L.057 24zM6.597 20.13c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="X" class="w-8 h-8 rounded-full bg-teal-pale text-teal-deep flex items-center justify-center hover:bg-teal hover:text-white transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Facebook" class="w-8 h-8 rounded-full bg-teal-pale text-teal-deep flex items-center justify-center hover:bg-teal hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                </span>
            </div>

            {{-- Featured Image --}}
            @if($article->featured_image_url)
            <div class="mb-8 rounded-2xl overflow-hidden bg-gray-50 shadow-sm">
                <img src="{{ $article->featured_image_url }}"
                     alt="{{ $article->image_alt_texts[0] ?? $article->title }}"
                     class="w-full h-auto object-cover"
                     loading="eager"
                     width="1200"
                     height="675"
                     onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'flex items-center justify-center h-64 bg-gray-100\'><svg class=\'w-16 h-16 text-gray-300\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\'/></svg></div>'">
            </div>
            @endif

            {{-- Article body (typography via .article-body di layout) with In-Article Ads --}}
                        @if(!empty($article->excerpt))
            <div class="article-summary-card">
                <div class="article-summary-label">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Ringkasan Utama
                </div>
                <p>{{ $article->excerpt }}</p>
            </div>
            @endif
            <div class="article-body" id="articleBody">
                <!-- google_ad_section_start -->
                {!! $articleBodyHtml ?? $article->content_html !!}
                <!-- google_ad_section_end -->
            </div>

            {{-- Kotak CTA Kontekstual EximPedia (khusus m2b.co.id, dira.co.id, gma-world.id; morabangun.com dikecualikan) --}}
            @include('blog.partials.eximpedia-cta', ['site' => $site, 'article' => $article, 'variant' => 'inline'])

            {{-- Tags Section --}}
            @if(!empty($article->tags))
            <div class="mt-8 pt-6 border-t border-gray-100">
                <h4 class="text-sm font-semibold text-gray-500 mb-3">Tags:</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($article->tags as $tag)
                    <span class="px-3 py-1.5 bg-teal-pale text-teal-dark text-xs font-bold rounded-lg hover:bg-teal/10 transition-colors cursor-default border border-teal/5">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Below Article Display Ad (only if multiplex is NOT active to eliminate ad stacking) --}}
            @if($adSvc->shouldShowDisplayBottom())
                @include('blog.partials.ads.display', [
                    'publisherId' => $adSvc->publisherId(),
                    'slot'        => $adSvc->slot('display_bottom'),
                    'class'       => 'mt-8 pt-6 border-t border-gray-100 flex justify-center',
                    'lazy'        => true,
                    'minHeight'   => '280px'
                ])
            @endif

            {{-- Multiplex Ad — Before FAQ --}}
            @include('blog.partials.ads.multiplex', [
                'publisherId' => $adSvc->publisherId(),
                'slot'        => $adSvc->slot('multiplex'),
                'class'       => 'mt-12 pt-8',
                'lazy'        => true
            ])

    {{-- FAQ Section --}}
    @if($article->schema_faq && count($article->schema_faq) > 0)
    <section class="mt-12 pt-8 border-t border-teal/10">
        <h2 class="text-2xl font-serif font-bold text-teal-deep mb-6">Pertanyaan Umum (FAQ)</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            @foreach($article->schema_faq as $index => $faq)
            <div class="border border-teal/10 rounded-xl overflow-hidden bg-white">
                <button @click="openFaq = openFaq === {{ $index }} ? null : {{ $index }}"
                        class="w-full flex items-center justify-between px-5 py-4 text-left font-bold text-teal-deep hover:bg-teal-pale/30 transition-colors">
                    <span>{{ $faq['question'] ?? $faq['q'] ?? '' }}</span>
                    <svg class="w-5 h-5 text-teal shrink-0 ml-4 transition-transform duration-200"
                         :class="openFaq === {{ $index }} ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="openFaq === {{ $index }}"
                     x-transition:enter="transition-all duration-300 ease-out"
                     x-transition:enter-start="opacity-0 max-h-0"
                     x-transition:enter-end="opacity-100 max-h-96"
                     x-transition:leave="transition-all duration-200 ease-in"
                     x-transition:leave-start="opacity-100 max-h-96"
                     x-transition:leave-end="opacity-0 max-h-0"
                     class="px-5 pb-4 text-gray-600 leading-relaxed overflow-hidden">
                    {{ $faq['answer'] ?? $faq['a'] ?? '' }}
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
    @endif

    {{-- Previous / Next Navigation --}}
    <nav class="mt-12 pt-8 border-t border-teal/10 grid grid-cols-1 md:grid-cols-2 gap-6">
        @if($prevArticle)
        <a href="{{ url('/blog/' . $prevArticle->slug) }}"
           class="group p-5 rounded-2xl border border-teal/10 hover:border-teal/20 hover:bg-teal-pale/20 transition-all">
            <span class="text-xs text-teal/65 font-bold uppercase tracking-wider">← Artikel Sebelumnya</span>
            <p class="mt-1 font-bold text-teal-deep group-hover:text-teal transition-colors font-serif">{{ $prevArticle->title }}</p>
        </a>
        @else
        <div></div>
        @endif
        @if($nextArticle)
        <a href="{{ url('/blog/' . $nextArticle->slug) }}"
           class="group p-5 rounded-2xl border border-teal/10 hover:border-teal/20 hover:bg-teal-pale/20 transition-all text-right md:col-start-2">
            <span class="text-xs text-teal/65 font-bold uppercase tracking-wider">Artikel Selanjutnya →</span>
            <p class="mt-1 font-bold text-teal-deep group-hover:text-teal transition-colors font-serif">{{ $nextArticle->title }}</p>
        </a>
        @endif
    </nav>
    </article>

        {{-- Desktop Sticky Sidebar (320px) --}}
    <aside class="article-sidebar">
        <div class="article-sidebar-sticky">
            {{-- Auto Table of Contents --}}
            <nav id="toc-card" class="sidebar-card" style="display:none" aria-label="Daftar Isi">
                <h3 class="sidebar-card-title">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color:var(--color-teal,#ff5a1f)"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h12M4 18h8"/></svg>
                    Daftar Isi
                </h3>
                <ol id="toc-list" class="toc-list"></ol>
            </nav>

            @if($adSvc->hasSlot('sidebar'))
            <div class="p-3 bg-gray-50/80 rounded-2xl border border-gray-100 flex flex-col items-center">
                @include('blog.partials.ads.sidebar', [
                    'publisherId' => $adSvc->publisherId(),
                    'slot'        => $adSvc->slot('sidebar'),
                    'lazy'        => false
                ])
            </div>
            @endif

            @if(isset($relatedArticles) && $relatedArticles->isNotEmpty())
            <div class="sidebar-card">
                <h3 class="sidebar-card-title">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color:var(--color-teal,#ff5a1f)">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    Artikel Terkait
                </h3>
                <div style="display:flex;flex-direction:column;gap:.85rem">
                    @foreach($relatedArticles as $related)
                    <a href="{{ url('/blog/' . $related->slug) }}" class="group related-item">
                        @if($related->featured_image_url)
                        <img src="{{ $related->featured_image_url }}" alt="{{ $related->title }}" width="64" height="48" loading="lazy" decoding="async" class="related-thumb">
                        @endif
                        <div style="min-width:0">
                            <h4 class="text-sm font-semibold text-gray-800 group-hover:text-teal transition-colors line-clamp-2 leading-snug">
                                {{ $related->title }}
                            </h4>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $related->published_at?->isoFormat('D MMM Y') }}
                            </p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Kotak CTA Sidebar EximPedia (khusus m2b.co.id, dira.co.id, gma-world.id; morabangun.com dikecualikan) --}}
            @include('blog.partials.eximpedia-cta', ['site' => $site, 'article' => $article, 'variant' => 'sidebar'])

            @if($site->whatsapp_number)
            @php $waClean = preg_replace('/[^0-9]/', '', $site->whatsapp_number); @endphp
            <div class="sidebar-cta">
                <h3>Butuh Konsultasi Operasional?</h3>
                <p>Diskusikan kebutuhan logistik, kepabeanan, atau proyek B2B Anda bersama tim {{ $site->company_name }}.</p>
                <a href="https://wa.me/{{ $waClean }}?text={{ urlencode('Halo ' . $site->company_name . ', saya membaca artikel "' . $article->title . '" dan ingin berkonsultasi.') }}" target="_blank" rel="noopener noreferrer" class="sidebar-cta-btn">
                    Konsultasi via WhatsApp →
                </a>
            </div>
            @endif
        </div>
    </aside>
</div>
</div>

{{-- Related Articles --}}
{{-- Comments Section --}}
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 mt-4">

    {{-- Konfirmasi kirim komentar.
         Halaman ini di-cache CDN tanpa session, jadi flash message tidak bisa
         dipakai: storeComment() mengarahkan ke #komentar-terkirim dan banner
         ini dinyalakan oleh script di bawah form. --}}
    <div id="comment-success" style="display:none" class="mb-8 p-4 bg-teal-pale border border-teal/20 rounded-2xl items-start gap-3">
        <svg class="w-5 h-5 text-teal shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-sm text-teal-dark font-medium">Komentar Anda telah dikirim dan menunggu moderasi.</p>
    </div>

    {{-- Comments Count + List --}}
    @php $approvedComments = $article->approvedComments; @endphp
    @if($approvedComments->count() > 0)
    <div class="mb-10">
        <h2 class="text-2xl font-bold font-serif text-teal-deep mb-6 flex items-center gap-2">
            <svg class="w-6 h-6 text-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
            </svg>
            {{ $approvedComments->count() }} Komentar
        </h2>
        <div class="space-y-5">
            @foreach($approvedComments as $comment)
            <div class="bg-white border border-teal/10 rounded-2xl p-5 shadow-sm hover:border-teal/20 transition-colors">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-teal to-teal-dark flex items-center justify-center text-white font-bold text-sm shrink-0">
                        {{ strtoupper(substr($comment->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-bold text-teal-deep text-sm">{{ $comment->name }}</p>
                        <p class="text-xs text-gray-400">{{ $comment->created_at->isoFormat('D MMM YYYY, HH:mm') }}</p>
                    </div>
                </div>
                <p class="text-gray-700 text-sm leading-relaxed">{{ $comment->content }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Comment Form --}}
    <div class="bg-white border border-teal/10 rounded-3xl p-6 md:p-8 shadow-sm">
        <h2 class="text-xl font-bold font-serif text-teal-deep mb-1 flex items-center gap-2">
            <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Tinggalkan Komentar
        </h2>
        <p class="text-xs text-gray-400 mb-6">Komentar Anda akan ditampilkan setelah ditinjau moderator.</p>

        <form action="{{ route('blog.comments.store', $article->slug) }}" method="POST" class="space-y-4" id="comment-form">
            {{-- Token CSRF diambil via /blog/csrf-token karena halaman ini di-cache CDN tanpa session --}}
            <input type="hidden" name="_token" id="comment-token" value="">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="comment-name" class="block text-xs font-bold text-teal-deep mb-1.5 uppercase tracking-wider">Nama *</label>
                    <input type="text" id="comment-name" name="name" required
                           value="{{ old('name') }}"
                           class="w-full px-4 py-3 rounded-xl border border-teal/15 bg-teal-pale/20 text-gray-800 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal/30 focus:border-teal/40 transition-all"
                           placeholder="Nama lengkap Anda">
                    @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="comment-email" class="block text-xs font-bold text-teal-deep mb-1.5 uppercase tracking-wider">Email *</label>
                    <input type="email" id="comment-email" name="email" required
                           value="{{ old('email') }}"
                           class="w-full px-4 py-3 rounded-xl border border-teal/15 bg-teal-pale/20 text-gray-800 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal/30 focus:border-teal/40 transition-all"
                           placeholder="email@contoh.com">
                    @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="comment-content" class="block text-xs font-bold text-teal-deep mb-1.5 uppercase tracking-wider">Komentar *</label>
                <textarea id="comment-content" name="content" rows="4" required
                          class="w-full px-4 py-3 rounded-xl border border-teal/15 bg-teal-pale/20 text-gray-800 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal/30 focus:border-teal/40 transition-all resize-none"
                          placeholder="Tuliskan komentar atau pertanyaan Anda...">{{ old('content') }}</textarea>
                @error('content')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-center justify-between pt-2">
                <p class="text-xs text-gray-400">* Kolom wajib diisi</p>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-teal to-teal-dark text-white font-bold text-sm rounded-full shadow-md hover:shadow-lg hover:from-teal-dark hover:to-teal-deep transition-all duration-300 active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Kirim Komentar
                </button>
            </div>
        </form>
    </div>

    <script>
        (function () {
            // Banner konfirmasi (halaman di-cache CDN, jadi tanpa flash session).
            var banner = document.getElementById('comment-success');
            if (banner && window.location.hash === '#komentar-terkirim') {
                banner.style.display = 'flex';
            }

            // Token CSRF diambil terpisah supaya HTML tetap bisa di-cache CDN.
            var form = document.getElementById('comment-form');
            var tokenInput = document.getElementById('comment-token');
            if (!form || !tokenInput) return;

            var endpoint = @json(url('/blog/csrf-token'));

            function loadToken() {
                return fetch(endpoint, { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
                    .then(function (res) { return res.ok ? res.json() : null; })
                    .then(function (data) {
                        if (data && data.token) {
                            tokenInput.value = data.token;
                            return true;
                        }
                        return false;
                    })
                    .catch(function () { return false; });
            }

            loadToken();

            form.addEventListener('submit', function (event) {
                if (tokenInput.value) return;
                event.preventDefault();
                loadToken().then(function (ready) {
                    if (ready) {
                        form.submit();
                    } else {
                        window.alert('Gagal menyiapkan keamanan form. Silakan muat ulang halaman lalu kirim ulang komentar.');
                    }
                });
            });
        })();
    </script>
</section>

{{-- Related Articles --}}
@if($relatedArticles->count() > 0)
<section class="bg-gray-50 mt-12 py-12 md:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8">Artikel Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedArticles as $index => $related)
                <x-article-card :article="$related" />

                {{-- In-Feed Ad after 2nd related article --}}
                @if($index === 1 && $adSvc->hasSlot('in_feed'))
                <div class="flex flex-col items-center justify-center bg-white rounded-2xl border border-gray-100 p-4 ad-container" style="min-height: 250px;">
                    <div class="text-[10px] text-gray-400/80 uppercase tracking-widest text-center mb-1 font-mono">Iklan</div>
                    <ins class="adsbygoogle"
                         style="display:block"
                         data-ad-format="fluid"
                         data-ad-layout-key="-6t+ed+2i-1n-4w"
                         data-ad-client="{{ $adSvc->publisherId() }}"
                         data-ad-slot="{{ $adSvc->slot('in_feed') }}"
                         data-ad-lazy="true"></ins>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif
<script>
(function(){
  var body = document.getElementById('articleBody');
  if (body) {
    // Wrap tables for clean mobile horizontal scroll
    body.querySelectorAll('table').forEach(function(t){
      if (!t.parentElement.classList.contains('table-scroll')) {
        var w = document.createElement('div');
        w.className = 'table-scroll';
        t.parentNode.insertBefore(w, t);
        w.appendChild(t);
      }
    });
    // Build auto Table of Contents from H2 headings
    var h2s = body.querySelectorAll('h2');
    var tocCard = document.getElementById('toc-card');
    var tocList = document.getElementById('toc-list');
    if (tocCard && tocList && h2s.length >= 2) {
      var links = [];
      h2s.forEach(function(h, idx){
        if (!h.id) h.id = 'bagian-' + (idx + 1);
        var li = document.createElement('li');
        var a = document.createElement('a');
        a.href = '#' + h.id;
        a.textContent = h.textContent.trim();
        li.appendChild(a);
        tocList.appendChild(li);
        links.push({ id: h.id, el: h, a: a });
      });
      tocCard.style.display = 'block';
      window.addEventListener('scroll', function(){
        var pos = window.scrollY + 130;
        var current = links[0];
        for (var i = 0; i < links.length; i++) {
          if (links[i].el.offsetTop <= pos) current = links[i];
        }
        links.forEach(function(item){ item.a.classList.toggle('active', item === current); });
      }, { passive: true });
    }
  }
  // Reading progress bar
  var bar = document.getElementById('reading-progress');
  if (bar && body) {
    window.addEventListener('scroll', function(){
      var rect = body.getBoundingClientRect();
      var total = Math.max(1, body.offsetHeight - window.innerHeight * 0.6);
      var pct = Math.min(100, Math.max(0, (-rect.top / total) * 100));
      bar.style.width = pct + '%';
    }, { passive: true });
  }
})();
</script>
@endsection
