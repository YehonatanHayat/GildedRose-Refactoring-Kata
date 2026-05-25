<?php

declare(strict_types=1);

namespace GildedRose;
use GildedRose\Factories\ItemUpdaterFactory;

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
            $updater = ItemUpdaterFactory::create($item);
            $updater->update();
        }
    }
}