<?php

namespace GildedRose\types;

use GildedRose\Item;

interface ItemInterface
{
    public function __construct(Item $item);

    public function handle(): void;
}
