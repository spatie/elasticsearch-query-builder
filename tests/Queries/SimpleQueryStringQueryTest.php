<?php

namespace Spatie\ElasticsearchQueryBuilder\Tests\Queries;

use PHPUnit\Framework\TestCase;
use Spatie\ElasticsearchQueryBuilder\Exceptions\InvalidOperatorValue;
use Spatie\ElasticsearchQueryBuilder\Queries\SimpleQueryStringQuery;

class SimpleQueryStringQueryTest extends TestCase
{
    public function testMinimal(): void
    {
        self::assertEquals(['simple_query_string' => ['query' => 'foo AND bar']], SimpleQueryStringQuery::create('foo AND bar')->toArray());
    }

    public function testAllOptions(): void
    {
        $query = SimpleQueryStringQuery::create('foo', ['title^2', 'body'], 'AND', 'standard', 1.5);

        self::assertEquals(['simple_query_string' => [
            'query' => 'foo',
            'fields' => ['title^2', 'body'],
            'default_operator' => 'AND',
            'analyzer' => 'standard',
            'boost' => 1.5,
        ]], $query->toArray());
    }

    public function testInvalidOperatorThrows(): void
    {
        $this->expectException(InvalidOperatorValue::class);

        SimpleQueryStringQuery::create('foo', [], 'xor');
    }
}
