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

        // Sulfuras
        if ($item->name == 'Sulfuras, Hand of Ragnaros') {
                $updater = new SulfurasUpdater($item);
                $updater->update();
                continue;
        }

        // Aged Brie
        if ($item->name == 'Aged Brie') {
                $updater = new AgedBrieUpdater($item);
                $updater->update();
                continue;
        }

       // Backstage passes
        if ($item->name == 'Backstage passes to a TAFKAL80ETC concert') {
            $updater = new BackstagePassesUpdater($item);
            $updater->update();
            continue;
        }
        // Normal item (ברירת המחדל)
            $updater = new NormalItemUpdater($item);
            $updater->update();
    }
}
}