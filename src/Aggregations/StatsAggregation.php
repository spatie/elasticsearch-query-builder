<?php

namespace Spatie\ElasticsearchQueryBuilder\Aggregations;

use Spatie\ElasticsearchQueryBuilder\Aggregations\Concerns\WithMissing;

class StatsAggregation extends Aggregation
{
    use WithMissing;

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
        $parameters = ['field' => $this->field];

        if ($this->missing !== null) {
            $parameters['missing'] = $this->missing;
        }

        return ['stats' => $parameters];
    }
}
