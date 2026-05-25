<?php

declare(strict_types=1);

namespace GildedRose\Updaters;
use GildedRose\Item;
use GildedRose\Contracts\ItemUpdaterInterface;

class ConjuredUpdater implements ItemUpdaterInterface
{
    public function __construct(private Item $item)
{
    }

    public function update(): void
    {
        $this->item->quality = max(0, $this->item->quality - 2);

        $this->item->sellIn--;

        if ($this->item->sellIn < 0) {
            $this->item->quality = max(0, $this->item->quality - 2);
        }
    }
}