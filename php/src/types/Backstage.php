<?php

namespace GildedRose\types;

use GildedRose\Item;

class Backstage implements ItemInterface
{
    public function __construct(private Item $item) {}

    public function handle(): void
    {
        $this->handleQuality();
        $this->handleSellIn();
    }

    private function handleQuality(): void
    {
        $qualityIncrease = 1;
        $this->item->quality = min(50, $this->item->quality + 1);

        if ($this->item->sellIn <= 5) {
            $qualityIncrease += 1;
            $this->item->quality = min(50, $this->item->quality + 1);
        }

        if ($this->item->sellIn <= 10) {
            $qualityIncrease += 1;
            $this->item->quality = min(50, $this->item->quality + 1);
        }
    }

    private function handleSellIn(): void
    {
        $this->item->sellIn = $this->item->sellIn - 1;

        if ($this->item->sellIn >= 0) {
            return;
        }

        $this->item->quality = $this->item->quality - $this->item->quality;
    }
}
