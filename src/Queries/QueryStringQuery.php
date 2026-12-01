<?php

namespace Spatie\ElasticsearchQueryBuilder\Queries;

use Spatie\ElasticsearchQueryBuilder\Exceptions\InvalidOperatorValue;

class QueryStringQuery implements Query
{
    protected const VALID_OPERATORS = ['and', 'or'];

    public static function create(
        string $query,
        array $fields = [],
        string | null $defaultOperator = null,
        string | null $analyzer = null,
        float | null $boost = null,
    ): static {
        return new self($query, $fields, $defaultOperator, $analyzer, $boost);
    }

    public function __construct(
        protected string $query,
        protected array $fields = [],
        protected string | null $defaultOperator = null,
        protected string | null $analyzer = null,
        protected float | null $boost = null,
    ) {
        if ($defaultOperator && ! in_array(strtolower($defaultOperator), self::VALID_OPERATORS)) {
            throw new InvalidOperatorValue;
        }
    }

    public function toArray(): array
    {
        $parameters = ['query' => $this->query];

        if ($this->fields) {
            $parameters['fields'] = $this->fields;
        }

        if ($this->defaultOperator) {
            $parameters['default_operator'] = $this->defaultOperator;
        }

        if ($this->analyzer) {
            $parameters['analyzer'] = $this->analyzer;
        }

        if ($this->boost !== null) {
            $parameters['boost'] = $this->boost;
        }

        return ['query_string' => $parameters];
    }
}
