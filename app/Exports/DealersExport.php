<?php

namespace App\Exports;

use App\Models\Dealer;

class DealersExport
{
    /**
     * @return list<string>
     */
    public static function headers(): array
    {
        return [
            'Dealer ID',
            'Name',
            'State',
            'District',
            'Address',
            'Phone',
            'Status',
            'Created date',
        ];
    }

    /**
     * @return list<int|string|null>
     */
    public static function row(Dealer $dealer): array
    {
        return [
            $dealer->id,
            $dealer->name,
            $dealer->state,
            $dealer->district,
            $dealer->address,
            $dealer->phone,
            $dealer->is_active ? 'Active' : 'Inactive',
            $dealer->created_at?->format('d M Y'),
        ];
    }
}
