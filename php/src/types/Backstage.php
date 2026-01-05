<?php

namespace GildedRose\types;

use GildedRose\Item;

class Backstage implements ItemInterface
{
    public function __construct(private Item $item) {}

    public function handle(): void
    {
        $this->handleBackstage($this->item);
    }

    private function handleBackstage(Item $item): void
    {
        if ($item->name != 'Backstage passes to a TAFKAL80ETC concert') {
            return;
        }

        $this->handleBackstageQuality($item);
        $this->handleBackstageSellIn($item);
    }

    private function handleBackstageQuality(Item $item): void
    {
        if ($item->quality >= 50) {
            return;
        }

        $item->quality = $item->quality + 1;

        if ($item->sellIn < 11 && $item->quality < 50) {
            $item->quality = $item->quality + 1;
        }

        if ($item->sellIn < 6 && $item->quality < 50) {
            $item->quality = $item->quality + 1;
        }
    }

    private function handleBackstageSellIn(Item $item): void
    {
        $item->sellIn = $item->sellIn - 1;

        if ($item->sellIn >= 0) {
            return;
        }

        $item->quality = $item->quality - $item->quality;
    }
}
