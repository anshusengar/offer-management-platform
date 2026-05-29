<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Offer;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::with('vendor')

            ->withCount('applications')

            ->where('status', 'live')

            ->whereDate('start_date', '<=', now())

            ->whereDate('end_date', '>=', now())

            ->paginate(10);

        $offers->getCollection()->transform(function ($offer) {

            $offer->is_available = true;

            if (
                $offer->application_limit &&
                $offer->applications_count >= $offer->application_limit
            ) {
                $offer->is_available = false;
            }

            return $offer;
        });

        return response()->json($offers);
    }
}