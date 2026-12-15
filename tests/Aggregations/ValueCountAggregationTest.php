<?php

namespace Spatie\ElasticsearchQueryBuilder\Tests\Aggregations;

use PHPUnit\Framework\TestCase;
use Spatie\ElasticsearchQueryBuilder\Aggregations\ValueCountAggregation;

class ValueCountAggregationTest extends TestCase
{
    public function testDefaultSetup(): void
    {
        $aggregation = ValueCountAggregation::create('types_count', 'type');

        self::assertSame('types_count', $aggregation->getName());
        self::assertEquals(['value_count' => ['field' => 'type']], $aggregation->toArray());
    }

    public function testWithMeta(): void
    {
        $aggregation = ValueCountAggregation::create('types_count', 'type')->meta(['a' => 'b']);

        self::assertEquals([
            'value_count' => ['field' => 'type'],
            'meta' => ['a' => 'b'],
        ], $aggregation->toArray());
    }
}
