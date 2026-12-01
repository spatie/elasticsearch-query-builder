<?php

namespace Spatie\ElasticsearchQueryBuilder\Tests\Aggregations;

use PHPUnit\Framework\TestCase;
use Spatie\ElasticsearchQueryBuilder\Aggregations\StatsAggregation;

class StatsAggregationTest extends TestCase
{
    public function testDefaultSetup(): void
    {
        $aggregation = StatsAggregation::create('price_stats', 'price');

        self::assertSame('price_stats', $aggregation->getName());
        self::assertEquals(['stats' => ['field' => 'price']], $aggregation->toArray());
    }

    public function testWithMissingAndMeta(): void
    {
        $aggregation = StatsAggregation::create('price_stats', 'price')
            ->missing(0)
            ->meta(['unit' => 'eur']);

        self::assertEquals([
            'stats' => ['field' => 'price', 'missing' => 0],
            'meta' => ['unit' => 'eur'],
        ], $aggregation->toArray());
    }
}
