<?php

namespace GildedRose\types;

use GildedRose\Item;

class Conjured implements ItemInterface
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
        if ($this->item->quality >= self::QUALITY_LIMIT || $this->item->quality <= 0) {
            return;
        }

        $this->item->quality = max(0, $this->item->quality - 2);
    }

    private function handleSellIn(): void
    {
        $this->item->sellIn = $this->item->sellIn - 1;

        if ($this->item->quality <= 0) {
            return;
        }

        if ($this->item->sellIn >= 0) {
            return;
        }

        $this->item->quality = max(0, $this->item->quality - 2);
    }
}
