<?php

namespace Spatie\ElasticsearchQueryBuilder\Queries;

class RangeQuery implements Query
{
    protected null | int | float | string $gte = null;

    protected null | int | float | string $lt = null;

    protected null | int | float | string $lte = null;

    protected null | int | float | string $gt = null;

    protected ?string $format = null;

    protected ?string $timeZone = null;

    protected ?float $boost = null;

    protected ?string $relation = null;

    public static function create(string $field): self
    {
        return new self($field);
    }

    public function __construct(protected string $field)
    {
    }

    public function lt(int | float | string | null $value): self
    {
        $this->lt = $value;

        return $this;
    }

    public function lte(int | float | string | null $value): self
    {
        $this->lte = $value;

        return $this;
    }

    public function gt(int | float | string | null $value): self
    {
        $this->gt = $value;

        return $this;
    }

    public function gte(int | float | string | null $value): self
    {
        $this->gte = $value;

        return $this;
    }

    public function format(?string $format): self
    {
        $this->format = $format;

        return $this;
    }

    public function timeZone(?string $timeZone): self
    {
        $this->timeZone = $timeZone;

        return $this;
    }

    public function boost(?float $boost): self
    {
        $this->boost = $boost;

        return $this;
    }

    /** One of INTERSECTS, CONTAINS, WITHIN (range fields only). */
    public function relation(?string $relation): self
    {
        $this->relation = $relation;

        return $this;
    }

    public function toArray(): array
    {
        $parameters = [];

        if ($this->lt !== null) {
            $parameters['lt'] = $this->lt;
        }

        if ($this->lte !== null) {
            $parameters['lte'] = $this->lte;
        }

        if ($this->gt !== null) {
            $parameters['gt'] = $this->gt;
        }

        if ($this->gte !== null) {
            $parameters['gte'] = $this->gte;
        }

        foreach (['format' => $this->format, 'time_zone' => $this->timeZone, 'boost' => $this->boost, 'relation' => $this->relation] as $key => $value) {
            if ($value !== null) {
                $parameters[$key] = $value;
            }
        }

        return [
            'range' => [
                $this->field => $parameters,
            ],
        ];
    }
}
