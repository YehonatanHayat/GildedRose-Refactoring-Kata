<?php

declare(strict_types=1);

namespace GildedRose\Factories;
use GildedRose\Item;
use GildedRose\ItemNames;
use GildedRose\Contracts\ItemUpdaterInterface;
use GildedRose\Updaters\AgedBrieUpdater;
use GildedRose\Updaters\BackstagePassesUpdater;
use GildedRose\Updaters\ConjuredUpdater;
use GildedRose\Updaters\NormalItemUpdater;
use GildedRose\Updaters\SulfurasUpdater;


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