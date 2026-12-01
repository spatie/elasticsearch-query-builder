<?php

namespace Spatie\ElasticsearchQueryBuilder\Tests\Queries;

use PHPUnit\Framework\TestCase;
use Spatie\ElasticsearchQueryBuilder\Queries\FunctionScoreQuery;
use Spatie\ElasticsearchQueryBuilder\Queries\MatchAllQuery;
use Spatie\ElasticsearchQueryBuilder\Queries\TermQuery;

class FunctionScoreQueryTest extends TestCase
{
    public function testMinimal(): void
    {
        $query = FunctionScoreQuery::create(MatchAllQuery::create());

        self::assertEquals(['function_score' => ['query' => ['match_all' => (object) []]]], $query->toArray());
    }

    public function testWithFunctionsAndOptions(): void
    {
        $query = FunctionScoreQuery::create(TermQuery::create('status', 'active'))
            ->addFunction(['field_value_factor' => ['field' => 'likes', 'modifier' => 'log1p']])
            ->addFunction(['filter' => ['term' => ['featured' => true]], 'weight' => 5])
            ->boostMode('sum')
            ->scoreMode('max')
            ->maxBoost(10.0)
            ->minScore(1.5)
            ->boost(2.0);

        self::assertEquals(['function_score' => [
            'query' => ['term' => ['status' => 'active']],
            'functions' => [
                ['field_value_factor' => ['field' => 'likes', 'modifier' => 'log1p']],
                ['filter' => ['term' => ['featured' => true]], 'weight' => 5],
            ],
            'boost_mode' => 'sum',
            'score_mode' => 'max',
            'max_boost' => 10.0,
            'min_score' => 1.5,
            'boost' => 2.0,
        ]], $query->toArray());
    }
}
