<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DealersExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDealerRequest;
use App\Http\Requests\Admin\UpdateDealerRequest;
use App\Models\Dealer;
use App\Support\AdminDealerFilters;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DealerController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $validator = AdminDealerFilters::makeValidator($request);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.dealers.index', array_filter([
                    'q' => $request->string('q')->toString(),
                    'state' => $request->string('state')->toString(),
                    'status' => $request->string('status')->toString(),
                ]))
                ->withErrors($validator)
                ->withInput();
        }

        $filters = AdminDealerFilters::normalize($validator->validated());

        $dealers = $this->dealerQuery($filters)
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.dealers.index', [
            'dealers' => $dealers,
            'filters' => $filters,
            'hasActiveFilters' => AdminDealerFilters::hasActiveFilters($filters),
            'stateOptions' => AdminDealerFilters::stateOptions(),
            'exportUrl' => route('admin.dealers.export', AdminDealerFilters::queryParameters($filters)),
        ]);
    }

    public function export(Request $request): StreamedResponse|RedirectResponse
    {
        $validator = AdminDealerFilters::makeValidator($request);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.dealers.index', array_filter([
                    'q' => $request->string('q')->toString(),
                    'state' => $request->string('state')->toString(),
                    'status' => $request->string('status')->toString(),
                ]))
                ->withErrors($validator)
                ->withInput();
        }

        $filters = AdminDealerFilters::normalize($validator->validated());
        $filename = 'oakter-dealers-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($filters) {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, DealersExport::headers());

            foreach ($this->dealerQuery($filters)->ordered()->cursor() as $dealer) {
                fputcsv($handle, DealersExport::row($dealer));
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function create(): View
    {
        return view('admin.dealers.create', [
            'dealer' => new Dealer([
                'is_active' => true,
                'is_prime' => false,
                'has_instagram' => false,
                'has_youtube' => false,
                'has_website' => false,
                'has_location' => false,
                'sort_order' => 0,
            ]),
            'states' => Dealer::adminRegionOptions(),
        ]);
    }

    public function store(StoreDealerRequest $request): RedirectResponse
    {
        Dealer::query()->create($request->validated());

        return redirect()
            ->route('admin.dealers.index')
            ->with('status', 'Dealer created successfully.');
    }

    public function edit(Dealer $dealer): View
    {
        return view('admin.dealers.edit', [
            'dealer' => $dealer,
            'states' => Dealer::adminRegionOptions(),
        ]);
    }

    public function update(UpdateDealerRequest $request, Dealer $dealer): RedirectResponse
    {
        $dealer->update($request->validated());

        return redirect()
            ->route('admin.dealers.index')
            ->with('status', 'Dealer updated successfully.');
    }

    public function destroy(Dealer $dealer): RedirectResponse
    {
        $dealer->delete();

        return redirect()
            ->route('admin.dealers.index')
            ->with('status', 'Dealer deleted successfully.');
    }

    /**
     * @param  array{q: string, state: string, status: string}  $filters
     * @return Builder<Dealer>
     */
    private function dealerQuery(array $filters): Builder
    {
        return Dealer::query()
            ->tap(fn (Builder $query) => AdminDealerFilters::apply($query, $filters));
    }
}
