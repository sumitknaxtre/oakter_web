<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RetailOutletsController extends Controller
{
    public function index(): View
    {
        return view('website.retail_outlets', [
            'states' => Dealer::activeStates(),
            'dealersUrl' => route('website.retail_outlets.dealers'),
        ]);
    }

    public function dealers(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'state' => ['required', 'string', Rule::in(Dealer::activeStates())],
        ]);

        $state = $validated['state'];

        $dealers = Dealer::query()
            ->active()
            ->where('state', $state)
            ->get([
                'name',
                'address',
                'phone',
                'map_url',
                'has_location',
                'instagram_url',
                'has_instagram',
                'youtube_url',
                'has_youtube',
                'website_url',
                'has_website',
                'district',
                'is_prime',
            ]);

        $districts = [];

        foreach ($dealers as $dealer) {
            $district = $dealer->district;

            if (! isset($districts[$district])) {
                $districts[$district] = [
                    'name' => $district,
                    'has_prime' => false,
                    'outlets' => [],
                ];
            }

            $isPrime = (bool) $dealer->is_prime;

            if ($isPrime) {
                $districts[$district]['has_prime'] = true;
            }

            $districts[$district]['outlets'][] = [
                'name' => $dealer->name,
                'address' => $dealer->address,
                'phone' => $dealer->phone,
                'map_url' => $dealer->publicMapUrl(),
                'instagram_url' => $dealer->publicInstagramUrl(),
                'youtube_url' => $dealer->publicYoutubeUrl(),
                'website_url' => $dealer->publicWebsiteUrl(),
                'is_prime' => $isPrime,
            ];
        }

        $sortedDistricts = collect($districts)
            ->map(function (array $district) {
                $district['outlets'] = collect($district['outlets'])
                    ->sort(function (array $a, array $b) {
                        if ($a['is_prime'] !== $b['is_prime']) {
                            return $a['is_prime'] ? -1 : 1;
                        }

                        return strcasecmp($a['name'], $b['name']);
                    })
                    ->values()
                    ->all();

                return $district;
            })
            ->sort(function (array $a, array $b) {
                if ($a['has_prime'] !== $b['has_prime']) {
                    return $a['has_prime'] ? -1 : 1;
                }

                return strcasecmp($a['name'], $b['name']);
            })
            ->map(fn (array $district) => [
                'name' => $district['name'],
                'outlets' => $district['outlets'],
            ])
            ->values()
            ->all();

        return response()->json([
            'state' => $state,
            'districts' => $sortedDistricts,
        ]);
    }
}
