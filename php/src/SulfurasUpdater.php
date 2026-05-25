<?php

declare(strict_types=1);

namespace GildedRose;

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