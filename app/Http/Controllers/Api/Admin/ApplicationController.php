<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with(['user','offer','postbackLogs' ]) ->latest() ->paginate(10);

        return response()->json($applications);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,completed,failed'
        ]);

        $application = Application::findOrFail($id);

        $application->update([
            'status' => $request->status,
            'status_updated_by' => 'admin'
        ]);

        return response()->json([
            'message' => 'Application updated successfully',
            'application' => $application
        ]);
    }
}