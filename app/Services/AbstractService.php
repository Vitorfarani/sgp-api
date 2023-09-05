<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Exception;


abstract class AbstractService
{
    public function applySearch(Builder $query, array $filters, array $searchColumns = []): void
    {
        $query->where(function (Builder $query) use ($filters, $searchColumns) {
            if (isset($filters['search']) && !empty($filters['search']) && !empty($searchColumns)) {
                foreach ($searchColumns as $key => $column) {
                    if ($key === 0) {
                        $query->where($column, 'like', '%' . $filters['search'] . '%');
                    } else {
                        $query->orWhere($column, 'like', '%' . $filters['search'] . '%');
                    }
                }
            }
        });
    }

    public function applyOrder(Builder $query, $filters, array $sortableColumns = ['id']): void
    {
        if (
            isset($filters['sortedColumn']) &&
            isset($filters['sortOrder']) &&
            !empty($sortableColumns) &&
            in_array($filters['sortedColumn'], $sortableColumns)
        ) {
            $query->orderBy($filters['sortedColumn'], $filters['sortOrder']);
        }
    }
    
    public function filterActives(Builder $query, $filters = []): void
    {
        if (isset($filters['active'])) {
            $query->where('active', $filters['active']);
        } else {
            $query->where('active', true);
        }
    }
}
