<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Services\AuditService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    /** Live room status map — front desk */
    public function status()
    {
        $rooms = Room::with('roomType')
            ->orderBy('floor')
            ->orderBy('room_number')
            ->get()
            ->groupBy('floor');

        $counts = [
            'occupied'      => Room::where('status', 'occupied')->count(),
            'vacant_clean'  => Room::where('status', 'vacant_clean')->count(),
            'vacant_dirty'  => Room::where('status', 'vacant_dirty')->count(),
            'maintenance'   => Room::where('status', 'maintenance')->count(),
            'booked'        => Room::where('status', 'booked')->count(),
        ];

        $today            = Carbon::today();
        $pendingCheckins  = Booking::whereDate('check_in_date', $today)->where('booking_status', 'confirmed')->count();
        $pendingCheckouts = Booking::whereDate('check_out_date', $today)->where('booking_status', 'checked_in')->count();

        return view('roomstatus', compact('rooms', 'counts', 'pendingCheckins', 'pendingCheckouts'));
    }

    /** Live room status map — housekeeping */
    public function houseStatus()
    {
        $rooms = Room::with('roomType')
            ->orderBy('floor')
            ->orderBy('room_number')
            ->get()
            ->groupBy('floor');

        $counts = [
            'occupied'      => Room::where('status', 'occupied')->count(),
            'vacant_clean'  => Room::where('status', 'vacant_clean')->count(),
            'vacant_dirty'  => Room::where('status', 'vacant_dirty')->count(),
            'maintenance'   => Room::where('status', 'maintenance')->count(),
            'booked'        => Room::where('status', 'booked')->count(),
        ];

        $pendingMaintCount = \App\Models\MaintenanceIssue::whereIn('status', ['pending', 'in_progress'])->count();

        return view('houseroom', compact('rooms', 'counts', 'pendingMaintCount'));
    }

    /** Front Desk: manually set a room to any available status */
    public function updateStatus(Request $request, Room $room)
    {
        $request->validate([
            'status' => ['required', Rule::in(['vacant_clean', 'vacant_dirty', 'occupied'])],
        ]);

        $newStatus = $request->status;

        if ($room->status === $newStatus) {
            return response()->json(['status' => $room->status]);
        }

        $old = ['status' => $room->status];
        $room->update(['status' => $newStatus]);

        AuditService::log(
            'updated room status',
            'rooms',
            $room->id,
            $old,
            ['status' => $newStatus]
        );

        return response()->json(['status' => $newStatus]);
    }

    /** Public: return vacant_clean counts per room type for the guest rooms page */
    public function availability()
    {
        $rows = Room::with('roomType')
            ->get()
            ->groupBy(fn ($r) => $r->roomType->type_name ?? 'Unknown');

        $result = [];
        foreach ($rows as $typeName => $rooms) {
            $result[$typeName] = [
                'available' => $rooms->where('status', 'vacant_clean')->count(),
                'total'     => $rooms->count(),
            ];
        }

        return response()->json($result);
    }

    /** Housekeeping: mark a room as clean */
    public function markClean(Request $request, Room $room)
    {
        if ($room->status !== 'vacant_dirty') {
            return back()->with('error', 'Room is not in a dirty state.');
        }

        $old = $room->only(['status']);
        $room->update(['status' => 'vacant_clean']);

        AuditService::log(
            'marked room clean',
            'rooms',
            $room->id,
            $old,
            ['status' => 'vacant_clean']
        );

        return back()->with('success', "Room {$room->room_number} marked as clean.");
    }
}
