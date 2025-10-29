<?php

declare(strict_types=1);


use Closure;
use Illuminate\Contracts\Database\Query\Builder as BuilderContract;
use Illuminate\Database\Eloquent\Builder as Eloquent;
use Illuminate\Database\Query\Builder as Query;

abstract class Filter
{
    protected const ORDER_BY = 'order_by';

    /**
     * Name of the "order_by" parameter.
     */
    protected string $orderBy = self::ORDER_BY;

    /**
     * Filter constructor.
     */
    final public function __construct(
        protected readonly BuilderContract $builder,
        protected readonly array $parameters = [],
    ) {}

    /**
     * Execute filter.
     */
    public function execute(): Eloquent|Query
    {
        $this->applyQueries();

        if ($this->hasNotOrderBy()) {
            $this->defaultOrderBy();
        }

        return $this->builder;
    }

    /**
     * Run filter.
     */
    public static function run(Eloquent|Query $builder, array $parameters = []): Eloquent|Query
    {
        return (new static($builder, $parameters))->execute();
    }

    /**
     * Array of queries by field name.
     *
     * @return array<string, Closure>
     */
    protected function queries(): array
    {
        return [];
    }

    /**
     * Default query for "order_by" field.
     *
     * Example: "$this->builder->orderBy('field_name', 'desc');".
     */
    protected function defaultOrderBy(): void {}

    /**
     * Apply queries for passed parameters.
     */
    private function applyQueries(): void
    {
        if ($this->parameters === []) {
            return;
        }

        $queries = $this->queries();
        if ($queries === []) {
            return;
        }

        foreach ($this->parameters as $key => $value) {
            $query = $queries[$key] ?? null;

            if ($query instanceof Closure) {
                call_user_func($query, $value);
            }
        }
    }

    /**
     * Check if "order_by" is empty in the parameters.
     */
    private function hasNotOrderBy(): bool
    {
        return $this->isEmpty($this->parameters[$this->orderBy] ?? null);
    }

    /**
     * Check if value null or empty string or empty array.
     */
    private function isEmpty(mixed $value): bool
    {
        return $value === null || $value === '' || $value === [];
    }
}
