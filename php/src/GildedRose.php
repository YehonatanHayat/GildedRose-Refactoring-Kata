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
            continue;
        }

        // Aged Brie
        if ($item->name == 'Aged Brie') {

            if ($item->quality < 50) {
                $item->quality++;
            }

            $item->sellIn--;

            if ($item->sellIn < 0 && $item->quality < 50) {
                $item->quality++;
            }

            continue;
        }

        // Backstage passes
        if ($item->name == 'Backstage passes to a TAFKAL80ETC concert') {

            if ($item->quality < 50) {
                $item->quality++;
            }

            if ($item->sellIn < 11 && $item->quality < 50) {
                $item->quality++;
            }

            if ($item->sellIn < 6 && $item->quality < 50) {
                $item->quality++;
            }

            $item->sellIn--;

            if ($item->sellIn < 0) {
                $item->quality = 0;
            }

            continue;
        }

        // Normal item
        if ($item->quality > 0) {
            $item->quality--;
        }

        $item->sellIn--;

        if ($item->sellIn < 0 && $item->quality > 0) {
            $item->quality--;
        }
    }
}
}