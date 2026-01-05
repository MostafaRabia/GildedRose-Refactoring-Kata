<?php

namespace GildedRose\types;

use GildedRose\Item;

class NormalItem implements ItemInterface
{
    public function __construct(private Item $item) {}

    public function handle(): void
    {
        $this->handleNormalItems($this->item);
    }

    private function handleNormalItems(Item $item): void
    {
        if ($item->name == 'Aged Brie' or $item->name == 'Backstage passes to a TAFKAL80ETC concert') {
            return;
        }

        $this->handleNormalItemsQuality($item);
        $this->handleNormalItemsSellIn($item);
    }

    private function handleNormalItemsQuality(Item $item): void
    {
        if ($item->quality >= 50) {
            return;
        }

        if ($item->quality <= 0) {
            return;
        }

        $this->downgradeQuality($item);
    }

    private function handleNormalItemsSellIn(Item $item): void
    {
        $item->sellIn = $item->sellIn - 1;

        if ($item->quality <= 0) {
            return;
        }

        if ($item->sellIn >= 0) {
            return;
        }

        $this->downgradeQuality($item);
    }

    private function isConjured(Item $item): bool
    {
        return $item->name == 'Conjured Mana Cake';
    }

    private function downgradeQuality(Item $item): void
    {
        $item->quality = max(0, $item->quality - $this->downgradeFactor($item));
    }

    private function downgradeFactor(Item $item): int
    {
        return $this->isConjured($item) ? 2 : 1;
    }
}
