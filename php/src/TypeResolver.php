<?php

namespace GildedRose;

use GildedRose\types\AgedBrie;
use GildedRose\types\Backstage;
use GildedRose\types\Conjured;
use GildedRose\types\ItemInterface;
use GildedRose\types\NormalItem;
use GildedRose\types\Sulfuras;

class TypeResolver
{
    public static function resolve(Item $item): ItemInterface
    {
        return match ($item->name) {
            'Aged Brie' => new AgedBrie($item),
            'Sulfuras, Hand of Ragnaros' => new Sulfuras($item),
            'Backstage passes to a TAFKAL80ETC concert' => new Backstage($item),
            'Conjured Mana Cake' => new Conjured($item),
            default => new NormalItem($item),
        };
    }
}
