<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\PostbackLog;
use Illuminate\Http\Request;

class PostbackController extends Controller
{
    public function handle(Request $request)
    {
        
        $request->validate([
            'token' => 'required',
            'status' => 'required|in:success,failure'
        ]);

        $application = Application::where('tracking_token',$request->token)->first();

        if (!$application) {

            return response()->json([
                'message' => 'Invalid token'
            ], 404);
        }

        $applicationStatus = $request->status === 'success' ? 'completed' : 'failed';

        $application->update([
            'status' => $applicationStatus,
            'status_updated_by' => 'vendor_postback'
        ]);

        
        PostbackLog::create([
            'application_id' => $application->id,
            'tracking_token' => $request->token,
            'payload' => json_encode($request->all()),
            'response' => 'Application updated successfully'
        ]);

        return response()->json([
            'message' => 'Postback processed successfully'
        ]);
    }
}