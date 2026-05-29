<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::with('vendor')
            ->latest()
            ->paginate(10);

        return response()->json($offers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'title' => 'required|max:255',
            'description' => 'required',
            'reward_amount' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'application_limit' => 'nullable|integer|min:1',
            'status' => 'required'
        ]);

        $offer = Offer::create([
            'vendor_id' => $request->vendor_id,
            'title' => $request->title,
            'description' => $request->description,
            'reward_amount' => $request->reward_amount,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'application_limit' => $request->application_limit,
            'status' => $request->status,
            'created_by' => auth()->id()
        ]);

        return response()->json([
            'message' => 'Offer created',
            'offer' => $offer
        ]);
    }

    public function show(string $id)
    {
        $offer = Offer::with('vendor')
            ->findOrFail($id);

        return response()->json($offer);
    }

    public function update(Request $request, string $id)
    {
        $offer = Offer::findOrFail($id);

        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'title' => 'required|max:255',
            'description' => 'required',
            'reward_amount' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'application_limit' => 'nullable|integer|min:1',
            'status' => 'required'
        ]);

        $offer->update($request->all());

        return response()->json([
            'message' => 'Offer updated',
            'offer' => $offer
        ]);
    }

    public function destroy(string $id)
    {
        $offer = Offer::findOrFail($id);

        $offer->delete();

        return response()->json([
            'message' => 'Offer deleted'
        ]);
    }
}