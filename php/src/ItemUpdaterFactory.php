<?php

declare(strict_types=1);

namespace GildedRose;

class ItemUpdaterFactory
{
    public static function create(Item $item): ItemUpdaterInterface
    {
        return match ($item->name) {
            ItemNames::SULFURAS => new SulfurasUpdater($item),
            ItemNames::AGED_BRIE => new AgedBrieUpdater($item),
            ItemNames::BACKSTAGE_PASSES => new BackstagePassesUpdater($item),
            ItemNames::CONJURED => new ConjuredUpdater($item),
            default => new NormalItemUpdater($item),
        };
    }
}