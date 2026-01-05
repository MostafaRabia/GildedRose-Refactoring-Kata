<?php

namespace GildedRose\types;

use GildedRose\Item;

class Sulfuras implements ItemInterface
{
    public function __construct(Item $item) {}

    public function handle(): void
    {
        return; // The king of items
    }
}
