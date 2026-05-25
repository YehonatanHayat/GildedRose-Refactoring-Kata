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

public function testNormalItem(): void
    {
        $items = [new Item('Any Normal Item', 10, 20)];
        $app = new GildedRose($items);
        $app->updateQuality();

        $this->assertSame(19, $items[0]->quality);
        $this->assertSame(9, $items[0]->sellIn);
    }


public function testSulfuras(): void
    {
        $items = [new Item(ItemNames::SULFURAS, 5, 80)];
        $app = new GildedRose($items);
        $app->updateQuality();
        $this->assertSame(80, $items[0]->quality);
        $this->assertSame(5, $items[0]->sellIn);
    }

public function testBackstagePasses(): void
    {
        $items = [new Item(ItemNames::BACKSTAGE_PASSES, 15, 20)];
        $app = new GildedRose($items);
        $app->updateQuality();
        $this->assertSame(21, $items[0]->quality);
        $this->assertSame(14, $items[0]->sellIn);
    }


public function testConjuredItem(): void
    {
        $items = [new Item(ItemNames::CONJURED, 3, 6)];
        $app = new GildedRose($items);
        $app->updateQuality();
        
        $this->assertSame(4, $items[0]->quality);
        $this->assertSame(2, $items[0]->sellIn);
    }
}
