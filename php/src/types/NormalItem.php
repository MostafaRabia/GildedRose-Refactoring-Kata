<?php

namespace GildedRose\types;

use GildedRose\Item;

class NormalItem implements ItemInterface
{
    public function __construct(private Item $item) {}

    public function handle(): void
    {
        $this->handleQuality();
        $this->handleSellIn();
    }

    private function handleQuality(): void
    {
        if ($this->item->quality >= 50) {
            return;
        }

        if ($this->item->quality <= 0) {
            return;
        }

        $this->item->quality = max(0, $this->item->quality - 1);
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

        $this->item->quality = max(0, $this->item->quality - 1);
    }
}
