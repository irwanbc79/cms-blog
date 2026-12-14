<?php

namespace App\Services\Ads;

use App\Models\Site;

class AdService
{
    protected ?string $publisherId = null;
    protected array $slots = [];

    public function __construct(protected ?Site $site = null)
    {
        $rawPub = $this->site?->getAdsensePublisher() ?: config('services.google.adsense_publisher_id', 'ca-pub-5616961797801657');
        $this->publisherId = $this->normalizePublisherId($rawPub);

        $defaultSlot = config('services.google.adsense_slot_id', '4457701474');
        $this->slots = [
            'display_top'    => $this->site?->getAdSlot('display_top') ?: $defaultSlot,
            'in_article_1'   => $this->site?->getAdSlot('in_article_1') ?: ($this->site?->getAdSlot('in_article') ?: config('services.google.adsense_article_slot', '8299147673')),
            'in_article_2'   => $this->site?->getAdSlot('in_article_2') ?: config('services.google.adsense_article_slot', '8299147673'),
            'display_bottom' => $this->site?->getAdSlot('display_bottom') ?: '1448394751',
            'multiplex'      => $this->site?->getAdSlot('multiplex'),
            'sidebar'        => $this->site?->getAdSlot('sidebar_sticky') ?: ($this->site?->getAdSlot('sidebar') ?: $defaultSlot),
            'in_feed'        => $this->site?->getAdSlot('in_feed') ?: config('services.google.adsense_in_feed_slot', '2440316331'),
        ];
    }

    public function enabled(): bool
    {
        return !empty($this->publisherId);
    }

    public function publisherId(): ?string
    {
        return $this->publisherId;
    }

    public function rawPublisherId(): ?string
    {
        if (!$this->publisherId) {
            return null;
        }
        return preg_replace('/^ca-/', '', $this->publisherId);
    }

    public function slot(string $key): ?string
    {
        return $this->slots[$key] ?? null;
    }

    public function hasSlot(string $key): bool
    {
        return !empty($this->slot($key));
    }

    /**
     * Prevent ad stacking: Only show display_bottom if multiplex is not active.
     */
    public function shouldShowDisplayBottom(): bool
    {
        return $this->hasSlot('display_bottom') && !$this->hasSlot('multiplex');
    }

    public function normalizePublisherId(?string $id): ?string
    {
        if (!$id) {
            return null;
        }
        $id = trim($id);
        if (str_starts_with($id, 'ca-')) {
            return $id;
        }
        return 'ca-' . $id;
    }
}
