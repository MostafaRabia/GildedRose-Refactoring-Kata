<?php

namespace GildedRose\types;

use GildedRose\Item;

class AgedBrie implements ItemInterface
{
    public function __construct(private Item $item) {}

    public function handle(): void
    {
        $this->handleAgedBrie($this->item);
    }

    private function handleAgedBrie(Item $item): void
    {
        if ($item->name != 'Aged Brie') {
            return;
        }

        $this->handleAgedBrieQuality($item);
        $this->handleAgedBrieSellIn($item);
    }

    private function handleAgedBrieQuality(Item $item): void
    {
        if ($item->quality >= 50) {
            return;
        }

        $item->quality = $item->quality + 1;
    }

    private function handleAgedBrieSellIn(Item $item): void
    {
        $item->sellIn = $item->sellIn - 1;

        if ($item->sellIn >= 0) {
            return;
        }

        if ($item->quality >= 50) {
            return;
        }

        $item->quality = $item->quality + 1;
    }
}
