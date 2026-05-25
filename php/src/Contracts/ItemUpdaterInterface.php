<?php

declare(strict_types=1);

namespace GildedRose\Contracts;
use GildedRose\Item;

interface ItemUpdaterInterface
{
    public function update(): void;
}