<?php

declare(strict_types=1);

namespace GildedRose;

class ItemUpdaterFactory
{
    public static function create(Item $item): ItemUpdaterInterface
    {
        return match ($item->name) {
            'Sulfuras, Hand of Ragnaros' => new SulfurasUpdater($item),
            'Aged Brie' => new AgedBrieUpdater($item),
            'Backstage passes to a TAFKAL80ETC concert' => new BackstagePassesUpdater($item),
            default => new NormalItemUpdater($item),
        };
    }
}