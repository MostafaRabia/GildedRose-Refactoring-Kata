<?php

namespace GildedRose\types;

use GildedRose\Item;

class Conjured implements ItemInterface
{
    public function __construct(private Item $item) {}

    public function handle(): void
    {
        (new NormalItem($this->item))->handle();
    }
}
