<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Offer;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with('offer')

            ->where('user_id', auth()->id())

            ->latest()

            ->paginate(10);

        return response()->json($applications);
    }

    public function apply($id)
    {
        $offer = Offer::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Check Offer Status
        |--------------------------------------------------------------------------
        */

        if ($offer->status !== 'live') {

            return response()->json([
                'message' => 'Offer not available'
            ], 400);
        }

        /*
        |--------------------------------------------------------------------------
        | Check Offer Dates
        |--------------------------------------------------------------------------
        */

        if (
            now()->lt($offer->start_date) ||
            now()->gt($offer->end_date)
        ) {

            return response()->json([
                'message' => 'Offer expired or not started'
            ], 400);
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Application
        |--------------------------------------------------------------------------
        */

        $alreadyApplied = Application::where('user_id', auth()->id())
            ->where('offer_id', $offer->id)
            ->exists();

        if ($alreadyApplied) {

            return response()->json([
                'message' => 'You already applied'
            ], 400);
        }

        /*
        |--------------------------------------------------------------------------
        | Check Application Limit
        |--------------------------------------------------------------------------
        */

        if ($offer->application_limit) {

            $totalApplications = Application::where('offer_id', $offer->id)
                ->count();

            if ($totalApplications >= $offer->application_limit) {

                return response()->json([
                    'message' => 'Application limit reached'
                ], 400);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Create Application
        |--------------------------------------------------------------------------
        */

        $application = Application::create([
            'user_id' => auth()->id(),
            'offer_id' => $offer->id,
            'tracking_token' => Str::uuid(),
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Application submitted',
            'application' => $application
        ]);
    }
}