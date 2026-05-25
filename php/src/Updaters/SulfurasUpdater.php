<?php

declare(strict_types=1);

namespace GildedRose\Updaters;
use GildedRose\Item;
use GildedRose\Contracts\ItemUpdaterInterface;

class SulfurasUpdater implements ItemUpdaterInterface
{
    public function __construct(private Item $item)
    {
    }

    public function update(): void
    {
        // סולפוראס הוא פריט אגדי - האיכות והתוקף שלו לא משתנים לעולם
    }
}