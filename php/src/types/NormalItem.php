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

        $this->item->quality = max(0, $this->item->quality - $this->downgradeFactor());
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

        $this->item->quality = max(0, $this->item->quality - $this->downgradeFactor());
    }

    private function isConjured(): bool
    {
        return $this->item->name == 'Conjured Mana Cake';
    }

    private function downgradeFactor(): int
    {
        return $this->isConjured() ? 2 : 1;
    }
}
