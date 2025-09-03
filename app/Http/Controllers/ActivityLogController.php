<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    // Only admin should access
    public function index()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(15);
        return view('admin.activitylog', compact('logs'));
    }
}

