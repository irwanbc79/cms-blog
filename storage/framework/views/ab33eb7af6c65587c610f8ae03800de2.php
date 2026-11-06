<?php $__env->startSection('title', $seo['title']); ?>
<?php $__env->startSection('description', $seo['description']); ?>
<?php $__env->startSection('og_type', 'article'); ?>
<?php $__env->startSection('og_title', $seo['title']); ?>

<?php $__env->startPush('head'); ?>
<?php
  $keywords = !empty($article->tags) ? (is_array($article->tags) ? implode(', ', $article->tags) : $article->tags) : ($article->pillar ?: 'ekspor, impor, logistik, bea cukai');
?>
<meta name="keywords" content="<?php echo e($keywords); ?>">
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($article->schema_faq && count($article->schema_faq) > 0): ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        <?php $__currentLoopData = $article->schema_faq; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        {
            "@type": "Question",
            "name": <?php echo e(json_encode($faq['question'] ?? $faq['q'] ?? '')); ?>,
            "acceptedAnswer": {
                "@type": "Answer",
                "text": <?php echo e(json_encode($faq['answer'] ?? $faq['a'] ?? '')); ?>

            }
        }<?php echo e(!$loop->last ? ',' : ''); ?>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    ]
}
</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('schema'); ?>

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Blog",
            "item": "<?php echo e(url('/blog')); ?>"
        }
        <?php if($breadcrumbs[1]['url']): ?>
        ,{
            "@type": "ListItem",
            "position": 2,
            "name": "<?php echo e($breadcrumbs[1]['label']); ?>",
            "item": "<?php echo e($breadcrumbs[1]['url']); ?>"
        }
        <?php endif; ?>
        ,{
            "@type": "ListItem",
            "position": <?php echo e($breadcrumbs[1]['url'] ? 3 : 2); ?>,
            "name": "<?php echo e($article->title); ?>",
            "item": "<?php echo e(url('/blog/' . $article->slug)); ?>"
        }
    ]
}
</script>


<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Article",
    "headline": <?php echo e(json_encode($article->title)); ?>,
    "description": <?php echo e(json_encode($seo['description'])); ?>,
    <?php if($article->featured_image_url): ?>
    "image": "<?php echo e($article->featured_image_url); ?>",
    <?php endif; ?>
    "author": {
        "@type": "Organization",
        "name": <?php echo e(json_encode($seo['author'] ?? $site->company_name)); ?>

    },
    "publisher": {
        "@type": "Organization",
        "name": <?php echo e(json_encode($site->company_name)); ?>

        <?php if($site->logo_url): ?>
        ,"logo": {
            "@type": "ImageObject",
            "url": "<?php echo e($site->logo_url); ?>"
        }
        <?php endif; ?>
    },
    "datePublished": "<?php echo e($seo['published_time']); ?>",
    "dateModified": "<?php echo e($seo['modified_time']); ?>",
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "<?php echo e($seo['canonical']); ?>"
    }
    <?php if(!empty($article->tags)): ?>
    ,"keywords": <?php echo e(json_encode(is_array($article->tags) ? implode(', ', $article->tags) : $article->tags)); ?>

    <?php endif; ?>
    <?php if($article->word_count): ?>
    ,"wordCount": "<?php echo e($article->word_count); ?>"
    <?php endif; ?>
}
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div id="read-progress" class="fixed top-0 left-0 h-1 bg-teal z-[60] w-0 transition-[width] duration-150"></div>
<script>
document.addEventListener('scroll',function(){
  var el=document.getElementById('read-progress');if(!el)return;
  var h=document.documentElement,b=document.body;
  var st=(h.scrollTop||b.scrollTop),sh=(h.scrollHeight||b.scrollHeight)-h.clientHeight;
  el.style.width=(sh>0?(st/sh*100):0)+'%';
},{passive:true});
</script>


<nav class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-2" aria-label="Breadcrumb">
    <ol class="flex items-center gap-2 text-sm text-gray-500" itemscope itemtype="https://schema.org/BreadcrumbList">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $crumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="flex items-center gap-2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($index > 0): ?>
            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($crumb['url']): ?>
            <a href="<?php echo e($crumb['url']); ?>" itemprop="item" class="hover:text-teal transition-colors font-medium">
                <span itemprop="name"><?php echo e($crumb['label']); ?></span>
            </a>
            <?php else: ?>
            <span itemprop="name" class="text-teal-deep font-semibold"><?php echo e($crumb['label']); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <meta itemprop="position" content="<?php echo e($index + 1); ?>">
        </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </ol>
</nav>

<?php
    $adSvc = $adService ?? new \App\Services\Ads\AdService($site);
?>


<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 items-start">
        
        <article class="w-full lg:flex-1 lg:min-w-0 max-w-4xl">
            
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($article->pillar): ?>
                <a href="<?php echo e(url('/blog?pillar=' . $article->pillar)); ?>"
                   class="px-3 py-1 rounded-full text-xs font-bold bg-teal-pale text-teal-dark hover:bg-teal-pale/80 border border-teal/10 transition-colors">
                    <?php echo e(ucfirst($article->pillar)); ?>

                </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($article->tags)): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = array_slice($article->tags, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="px-2.5 py-0.5 rounded-full text-xs bg-gray-50 text-gray-500 border border-gray-100 font-medium"><?php echo e($tag); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-gray-900 leading-tight mb-4">
                <?php echo e($article->title); ?>

            </h1>

            
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-6 pb-6 border-b border-gray-100">
                <a href="<?php echo e(route('blog.about')); ?>" rel="author" class="flex items-center gap-1.5 font-semibold text-teal-dark hover:text-teal transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <?php echo e($seo['author']); ?>

                </a>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <?php echo e($article->published_at?->locale('id')->isoFormat('dddd, D MMMM YYYY')); ?>

                </span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($article->updated_at && $article->published_at && $article->updated_at->gt($article->published_at->copy()->addDay())): ?>
                <span class="flex items-center gap-1.5" title="Tanggal pembaruan isi atau metadata">
                    Diperbarui <?php echo e($article->updated_at->locale('id')->isoFormat('D MMMM YYYY')); ?>

                </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($article->estimated_read_time): ?>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <?php echo e($article->estimated_read_time); ?> min read
                </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($article->word_count): ?>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <?php echo e(number_format($article->word_count)); ?> kata
                </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                
                <?php $shareUrl = urlencode(url('/blog/' . $article->slug)); $shareTitle = urlencode($article->title); ?>
                <span class="flex items-center gap-2 ml-auto">
                    <span class="text-xs text-gray-400 font-medium hidden sm:inline">Bagikan:</span>
                    <a href="https://wa.me/?text=<?php echo e($shareTitle); ?>%20<?php echo e($shareUrl); ?>" target="_blank" rel="noopener" aria-label="WhatsApp" class="w-8 h-8 rounded-full bg-teal-pale text-teal-deep flex items-center justify-center hover:bg-teal hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.16 5.335 5.495 0 12.05 0c3.18.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448L.057 24zM6.597 20.13c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=<?php echo e($shareTitle); ?>&url=<?php echo e($shareUrl); ?>" target="_blank" rel="noopener" aria-label="X" class="w-8 h-8 rounded-full bg-teal-pale text-teal-deep flex items-center justify-center hover:bg-teal hover:text-white transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e($shareUrl); ?>" target="_blank" rel="noopener" aria-label="Facebook" class="w-8 h-8 rounded-full bg-teal-pale text-teal-deep flex items-center justify-center hover:bg-teal hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                </span>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($article->featured_image_url): ?>
            <div class="mb-8 rounded-2xl overflow-hidden bg-gray-50 shadow-sm">
                <img src="<?php echo e($article->featured_image_url); ?>"
                     alt="<?php echo e($article->image_alt_texts[0] ?? $article->title); ?>"
                     class="w-full h-auto object-cover"
                     loading="eager"
                     width="1200"
                     height="675"
                     onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'flex items-center justify-center h-64 bg-gray-100\'><svg class=\'w-16 h-16 text-gray-300\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\'/></svg></div>'">
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <div class="article-body">
                <!-- google_ad_section_start -->
                <?php echo $articleBodyHtml ?? $article->content_html; ?>

                <!-- google_ad_section_end -->
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($article->tags)): ?>
            <div class="mt-8 pt-6 border-t border-gray-100">
                <h4 class="text-sm font-semibold text-gray-500 mb-3">Tags:</h4>
                <div class="flex flex-wrap gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $article->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="px-3 py-1.5 bg-teal-pale text-teal-dark text-xs font-bold rounded-lg hover:bg-teal/10 transition-colors cursor-default border border-teal/5"><?php echo e($tag); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adSvc->shouldShowDisplayBottom()): ?>
                <?php echo $__env->make('blog.partials.ads.display', [
                    'publisherId' => $adSvc->publisherId(),
                    'slot'        => $adSvc->slot('display_bottom'),
                    'class'       => 'mt-8 pt-6 border-t border-gray-100 flex justify-center',
                    'lazy'        => true,
                    'minHeight'   => '280px'
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php echo $__env->make('blog.partials.ads.multiplex', [
                'publisherId' => $adSvc->publisherId(),
                'slot'        => $adSvc->slot('multiplex'),
                'class'       => 'mt-12 pt-8',
                'lazy'        => true
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($article->schema_faq && count($article->schema_faq) > 0): ?>
    <section class="mt-12 pt-8 border-t border-teal/10">
        <h2 class="text-2xl font-serif font-bold text-teal-deep mb-6">Pertanyaan Umum (FAQ)</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $article->schema_faq; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="border border-teal/10 rounded-xl overflow-hidden bg-white">
                <button @click="openFaq = openFaq === <?php echo e($index); ?> ? null : <?php echo e($index); ?>"
                        class="w-full flex items-center justify-between px-5 py-4 text-left font-bold text-teal-deep hover:bg-teal-pale/30 transition-colors">
                    <span><?php echo e($faq['question'] ?? $faq['q'] ?? ''); ?></span>
                    <svg class="w-5 h-5 text-teal shrink-0 ml-4 transition-transform duration-200"
                         :class="openFaq === <?php echo e($index); ?> ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="openFaq === <?php echo e($index); ?>"
                     x-transition:enter="transition-all duration-300 ease-out"
                     x-transition:enter-start="opacity-0 max-h-0"
                     x-transition:enter-end="opacity-100 max-h-96"
                     x-transition:leave="transition-all duration-200 ease-in"
                     x-transition:leave-start="opacity-100 max-h-96"
                     x-transition:leave-end="opacity-0 max-h-0"
                     class="px-5 pb-4 text-gray-600 leading-relaxed overflow-hidden">
                    <?php echo e($faq['answer'] ?? $faq['a'] ?? ''); ?>

                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <nav class="mt-12 pt-8 border-t border-teal/10 grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prevArticle): ?>
        <a href="<?php echo e(url('/blog/' . $prevArticle->slug)); ?>"
           class="group p-5 rounded-2xl border border-teal/10 hover:border-teal/20 hover:bg-teal-pale/20 transition-all">
            <span class="text-xs text-teal/65 font-bold uppercase tracking-wider">← Artikel Sebelumnya</span>
            <p class="mt-1 font-bold text-teal-deep group-hover:text-teal transition-colors font-serif"><?php echo e($prevArticle->title); ?></p>
        </a>
        <?php else: ?>
        <div></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($nextArticle): ?>
        <a href="<?php echo e(url('/blog/' . $nextArticle->slug)); ?>"
           class="group p-5 rounded-2xl border border-teal/10 hover:border-teal/20 hover:bg-teal-pale/20 transition-all text-right md:col-start-2">
            <span class="text-xs text-teal/65 font-bold uppercase tracking-wider">Artikel Selanjutnya →</span>
        </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </nav>
    </article>

    
    <aside class="hidden lg:block lg:w-[320px] shrink-0">
        <div class="sticky top-5 space-y-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adSvc->hasSlot('sidebar')): ?>
            <div class="p-3 bg-gray-50/80 rounded-2xl border border-gray-100 flex flex-col items-center">
                <?php echo $__env->make('blog.partials.ads.sidebar', [
                    'publisherId' => $adSvc->publisherId(),
                    'slot'        => $adSvc->slot('sidebar'),
                    'lazy'        => false
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($relatedArticles) && $relatedArticles->isNotEmpty()): ?>
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4 flex items-center gap-2 font-mono">
                    <svg class="w-4 h-4 text-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    Artikel Terkait
                </h3>
                <div class="space-y-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $relatedArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(url('/blog/' . $related->slug)); ?>" class="group block">
                        <h4 class="text-sm font-semibold text-gray-800 group-hover:text-teal transition-colors line-clamp-2 leading-snug">
                            <?php echo e($related->title); ?>

                        </h4>
                        <p class="text-xs text-gray-400 mt-1">
                            <?php echo e($related->published_at?->isoFormat('D MMM Y')); ?>

                        </p>
                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </aside>
</div>
</div>



<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 mt-4">

    
    <div id="comment-success" style="display:none" class="mb-8 p-4 bg-teal-pale border border-teal/20 rounded-2xl items-start gap-3">
        <svg class="w-5 h-5 text-teal shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-sm text-teal-dark font-medium">Komentar Anda telah dikirim dan menunggu moderasi.</p>
    </div>

    
    <?php $approvedComments = $article->approvedComments; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approvedComments->count() > 0): ?>
    <div class="mb-10">
        <h2 class="text-2xl font-bold font-serif text-teal-deep mb-6 flex items-center gap-2">
            <svg class="w-6 h-6 text-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
            </svg>
            <?php echo e($approvedComments->count()); ?> Komentar
        </h2>
        <div class="space-y-5">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $approvedComments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white border border-teal/10 rounded-2xl p-5 shadow-sm hover:border-teal/20 transition-colors">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-teal to-teal-dark flex items-center justify-center text-white font-bold text-sm shrink-0">
                        <?php echo e(strtoupper(substr($comment->name, 0, 1))); ?>

                    </div>
                    <div>
                        <p class="font-bold text-teal-deep text-sm"><?php echo e(e($comment->name)); ?></p>
                        <p class="text-xs text-gray-400"><?php echo e($comment->created_at->isoFormat('D MMM YYYY, HH:mm')); ?></p>
                    </div>
                </div>
                <p class="text-gray-700 text-sm leading-relaxed"><?php echo e(e($comment->content)); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="bg-white border border-teal/10 rounded-3xl p-6 md:p-8 shadow-sm">
        <h2 class="text-xl font-bold font-serif text-teal-deep mb-1 flex items-center gap-2">
            <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Tinggalkan Komentar
        </h2>
        <p class="text-xs text-gray-400 mb-6">Komentar Anda akan ditampilkan setelah ditinjau moderator.</p>

        <form action="<?php echo e(route('blog.comments.store', $article->slug)); ?>" method="POST" class="space-y-4" id="comment-form">
            
            <input type="hidden" name="_token" id="comment-token" value="">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="comment-name" class="block text-xs font-bold text-teal-deep mb-1.5 uppercase tracking-wider">Nama *</label>
                    <input type="text" id="comment-name" name="name" required
                           value="<?php echo e(old('name')); ?>"
                           class="w-full px-4 py-3 rounded-xl border border-teal/15 bg-teal-pale/20 text-gray-800 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal/30 focus:border-teal/40 transition-all"
                           placeholder="Nama lengkap Anda">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div>
                    <label for="comment-email" class="block text-xs font-bold text-teal-deep mb-1.5 uppercase tracking-wider">Email *</label>
                    <input type="email" id="comment-email" name="email" required
                           value="<?php echo e(old('email')); ?>"
                           class="w-full px-4 py-3 rounded-xl border border-teal/15 bg-teal-pale/20 text-gray-800 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal/30 focus:border-teal/40 transition-all"
                           placeholder="email@contoh.com">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <div>
                <label for="comment-content" class="block text-xs font-bold text-teal-deep mb-1.5 uppercase tracking-wider">Komentar *</label>
                <textarea id="comment-content" name="content" rows="4" required
                          class="w-full px-4 py-3 rounded-xl border border-teal/15 bg-teal-pale/20 text-gray-800 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal/30 focus:border-teal/40 transition-all resize-none"
                          placeholder="Tuliskan komentar atau pertanyaan Anda..."><?php echo e(old('content')); ?></textarea>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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

            var endpoint = <?php echo json_encode(url('/blog/csrf-token'), 15, 512) ?>;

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


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($relatedArticles->count() > 0): ?>
<section class="bg-gray-50 mt-12 py-12 md:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8">Artikel Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $relatedArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if (isset($component)) { $__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.article-card','data' => ['article' => $related]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('article-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['article' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($related)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15)): ?>
<?php $attributes = $__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15; ?>
<?php unset($__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15)): ?>
<?php $component = $__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15; ?>
<?php unset($__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15); ?>
<?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($index === 1 && $adSvc->hasSlot('in_feed')): ?>
                <div class="flex flex-col items-center justify-center bg-white rounded-2xl border border-gray-100 p-4 ad-container" style="min-height: 250px;">
                    <div class="text-[10px] text-gray-400/80 uppercase tracking-widest text-center mb-1 font-mono">Iklan</div>
                    <ins class="adsbygoogle"
                         style="display:block"
                         data-ad-format="fluid"
                         data-ad-layout-key="-6t+ed+2i-1n-4w"
                         data-ad-client="<?php echo e($adSvc->publisherId()); ?>"
                         data-ad-slot="<?php echo e($adSvc->slot('in_feed')); ?>"
                         data-ad-lazy="true"></ins>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('blog.layouts.blog', ['site' => $site, 'seo' => $seo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/irwanbece/cms-blog/resources/views/blog/show.blade.php ENDPATH**/ ?>