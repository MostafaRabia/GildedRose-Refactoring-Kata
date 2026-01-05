<?php

namespace GildedRose\types;

use GildedRose\Item;

class AgedBrie implements ItemInterface
{
    const QUALITY_LIMIT = 50;

    public function __construct(private Item $item) {}

    public function handle(): void
    {
        $this->handleQuality();
        $this->handleSellIn();
    }

    private function handleQuality(): void
    {
        if ($this->isQualityLimitExceeded()) {
            return;
        }

        $this->item->quality = $this->item->quality + 1;
    }

    private function handleSellIn(): void
    {
        $this->item->sellIn = $this->item->sellIn - 1;

        if ($this->item->sellIn >= 0) {
            return;
        }

        if ($this->isQualityLimitExceeded()) {
            return;
        }

        $this->item->quality = $this->item->quality + 1;
    }

    private function isQualityLimitExceeded(): bool
    {
        return $this->item->quality >= self::QUALITY_LIMIT;
    }
}
