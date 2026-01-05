<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            if ($this->isSlufuras($item)) {
                continue;
            }

            $this->handleQuality($item);

            $this->handleAgedBrieSellIn($item);
            $this->handleBackstageSellIn($item);
            $this->handleNormalItemsSellIn($item);
        }
    }

    private function handleQuality(Item $item): void
    {
        if ($item->quality >= 50) {
            return;
        }

        if ($item->name != 'Aged Brie' and $item->name != 'Backstage passes to a TAFKAL80ETC concert') {
            $this->handleNormalItemsQuality($item);
        } else {
            $this->handleAgedBrieQuality($item);

            $this->handleBackstageQuality($item);
        }
    }

    private function isSlufuras(Item $item): bool
    {
        return $item->name == 'Sulfuras, Hand of Ragnaros';
    }

    private function handleAgedBrieSellIn(Item $item): void
    {
        if ($item->name != 'Aged Brie') {
            return;
        }

        $item->sellIn = $item->sellIn - 1;

        if ($item->sellIn >= 0) {
            return;
        }

        if ($item->quality < 50) {
            $item->quality = $item->quality + 1;
        }
    }

    private function handleBackstageSellIn(Item $item): void
    {
        if ($item->name != 'Backstage passes to a TAFKAL80ETC concert') {
            return;
        }

        $item->sellIn = $item->sellIn - 1;

        if ($item->sellIn >= 0) {
            return;
        }

        $item->quality = $item->quality - $item->quality;
    }

    private function handleNormalItemsSellIn(Item $item): void
    {
        if ($item->name == 'Aged Brie' or $item->name == 'Backstage passes to a TAFKAL80ETC concert') {
            return;
        }

        $item->sellIn = $item->sellIn - 1;

        if ($item->quality <= 0) {
            return;
        }

        if ($item->sellIn >= 0) {
            return;
        }

        $item->quality = $item->quality - 1;
    }

    private function handleNormalItemsQuality(Item $item): void
    {
        if ($item->name == 'Aged Brie' or $item->name == 'Backstage passes to a TAFKAL80ETC concert') {
            return;
        }

        if ($item->quality > 0) {
            $item->quality = $item->quality - 1;
        }
    }

    private function handleBackstageQuality(Item $item): void
    {
        if ($item->name != 'Backstage passes to a TAFKAL80ETC concert') {
            return;
        }

        $this->updateQualityByOne($item);

        if ($item->sellIn < 11 && $item->quality < 50) {
            $item->quality = $item->quality + 1;
        }

        if ($item->sellIn < 6 && $item->quality < 50) {
            $item->quality = $item->quality + 1;
        }
    }

    private function updateQualityByOne(Item $item): void
    {
        $item->quality = $item->quality + 1;
    }

    private function handleAgedBrieQuality(Item $item)
    {
        if ($item->name != 'Aged Brie') {
            return;
        }

        $this->updateQualityByOne($item);
    }
}
