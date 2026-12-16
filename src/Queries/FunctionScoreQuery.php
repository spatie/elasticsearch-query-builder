<?php

namespace Spatie\ElasticsearchQueryBuilder\Queries;

class FunctionScoreQuery implements Query
{
    protected array $functions = [];

    protected ?string $boostMode = null;

    protected ?string $scoreMode = null;

    protected ?float $maxBoost = null;

    protected ?float $minScore = null;

    protected ?float $boost = null;

    public static function create(Query $query): self
    {
        return new self($query);
    }

    public function __construct(protected Query $query)
    {
    }

    /** Add a raw function, e.g. ['field_value_factor' => [...], 'weight' => 2, 'filter' => [...]]. */
    public function addFunction(array $function): self
    {
        $this->functions[] = $function;

        return $this;
    }

    /** multiply, replace, sum, avg, max, min */
    public function boostMode(?string $boostMode): self
    {
        $this->boostMode = $boostMode;

        return $this;
    }

    /** multiply, sum, avg, first, max, min */
    public function scoreMode(?string $scoreMode): self
    {
        $this->scoreMode = $scoreMode;

        return $this;
    }

    public function maxBoost(?float $maxBoost): self
    {
        $this->maxBoost = $maxBoost;

        return $this;
    }

    public function minScore(?float $minScore): self
    {
        $this->minScore = $minScore;

        return $this;
    }

    public function boost(?float $boost): self
    {
        $this->boost = $boost;

        return $this;
    }

    public function toArray(): array
    {
        $parameters = ['query' => $this->query->toArray()];

        if ($this->functions) {
            $parameters['functions'] = $this->functions;
        }

        foreach (['boost_mode' => $this->boostMode, 'score_mode' => $this->scoreMode, 'max_boost' => $this->maxBoost, 'min_score' => $this->minScore, 'boost' => $this->boost] as $key => $value) {
            if ($value !== null) {
                $parameters[$key] = $value;
            }
        }

        return ['function_score' => $parameters];
    }
}
