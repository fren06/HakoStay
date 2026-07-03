<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceIssue;
use App\Models\Room;

class HousekeepingController extends Controller
{
    public function dashboard()
    {
        $totalRooms = Room::count();

        $dirtyRooms = Room::with('roomType')
            ->where('status', 'vacant_dirty')
            ->orderBy('floor')
            ->orderBy('room_number')
            ->get();

        $maintenanceCount = Room::where('status', 'maintenance')->count();
        $cleanCount       = Room::where('status', 'vacant_clean')->count();

        $activeIssues = MaintenanceIssue::with('room.roomType')
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderByRaw("FIELD(status, 'in_progress', 'pending')")
            ->orderByDesc('reported_at')
            ->get();

        $pendingMaintCount = $activeIssues->count();

        return view('housedash', compact(
            'totalRooms', 'dirtyRooms', 'maintenanceCount', 'cleanCount',
            'activeIssues', 'pendingMaintCount'
        ));
    }
}
