<?php

declare(strict_types=1);

namespace GildedRose\Updaters;
use GildedRose\Item;
use GildedRose\Contracts\ItemUpdaterInterface;

class BackstagePassesUpdater implements ItemUpdaterInterface
{
    public function __construct(private Item $item)
    {
    }

    public function update(): void
    {
        if ($this->item->quality < 50) {
            $this->item->quality++;
        }

        if ($this->item->sellIn < 11 && $this->item->quality < 50) {
            $this->item->quality++;
        }

        if ($this->item->sellIn < 6 && $this->item->quality < 50) {
            $this->item->quality++;
        }

        $this->item->sellIn--;

        if ($this->item->sellIn < 0) {
            $this->item->quality = 0;
        }
    }
}