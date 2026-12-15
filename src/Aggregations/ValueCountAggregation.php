<?php

namespace Spatie\ElasticsearchQueryBuilder\Aggregations;

class ValueCountAggregation extends Aggregation
{
    public static function create(string $name, string $field): self
    {
        return new self($name, $field);
    }

    public function __construct(string $name, protected string $field)
    {
        $this->name = $name;
    }

    public function payload(): array
    {
        return ['value_count' => ['field' => $this->field]];
    }
}
