<?php

namespace App\Support;

use App\Models\Dealer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Validator as ValidatorInstance;

class AdminDealerFilters
{
    /**
     * @return array{q: string, state: string, status: string}
     */
    public static function normalize(array $validated): array
    {
        $status = (string) ($validated['status'] ?? '');

        if (! in_array($status, self::statusOptions(), true)) {
            $status = '';
        }

        return [
            'q' => trim((string) ($validated['q'] ?? '')),
            'state' => trim((string) ($validated['state'] ?? '')),
            'status' => $status,
        ];
    }

    /**
     * @return list<string>
     */
    public static function statusOptions(): array
    {
        return ['', 'active', 'inactive'];
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'active' => 'Active',
            'inactive' => 'Inactive',
            default => 'All statuses',
        };
    }

    /**
     * @return list<string>
     */
    public static function stateOptions(): array
    {
        $states = Dealer::query()
            ->whereNotNull('state')
            ->where('state', '!=', '')
            ->distinct()
            ->orderBy('state')
            ->pluck('state')
            ->all();

        return array_values($states);
    }

    public static function makeValidator(Request $request): ValidatorInstance
    {
        return Validator::make($request->all(), [
            'q' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'in:'.implode(',', array_filter(self::statusOptions()))],
        ]);
    }

    /**
     * @param  array{q: string, state: string, status: string}  $filters
     */
    public static function hasActiveFilters(array $filters): bool
    {
        return $filters['q'] !== ''
            || $filters['state'] !== ''
            || $filters['status'] !== '';
    }

    /**
     * @param  array{q: string, state: string, status: string}  $filters
     * @return array<string, string>
     */
    public static function queryParameters(array $filters): array
    {
        return array_filter([
            'q' => $filters['q'] !== '' ? $filters['q'] : null,
            'state' => $filters['state'] !== '' ? $filters['state'] : null,
            'status' => $filters['status'] !== '' ? $filters['status'] : null,
        ]);
    }

    /**
     * @param  Builder<Dealer>  $query
     * @param  array{q: string, state: string, status: string}  $filters
     */
    public static function apply(Builder $query, array $filters): void
    {
        if ($filters['q'] !== '') {
            $term = '%'.$filters['q'].'%';

            $query->where(function (Builder $inner) use ($term) {
                $inner->where('name', 'like', $term)
                    ->orWhere('state', 'like', $term)
                    ->orWhere('district', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('address', 'like', $term);
            });
        }

        if ($filters['state'] !== '') {
            $query->where('state', $filters['state']);
        }

        if ($filters['status'] === 'active') {
            $query->where('is_active', true);
        } elseif ($filters['status'] === 'inactive') {
            $query->where('is_active', false);
        }
    }
}
