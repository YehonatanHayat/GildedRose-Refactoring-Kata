<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;
use GildedRose\ItemNames;

class GildedRoseTest extends TestCase
{
public function testAgedBrie(): void

    {
        $items = [new Item(ItemNames::AGED_BRIE, 2, 0)];
        $app = new GildedRose($items);
        $app->updateQuality();

        $this->assertSame(1, $items[0]->quality);
        $this->assertSame(1, $items[0]->sellIn);

    }

}
