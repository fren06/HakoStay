<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceIssue;
use App\Models\Room;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
{
    public function index()
    {
        $rooms = Room::with('roomType')
            ->whereNotIn('status', ['maintenance'])
            ->orderBy('floor')
            ->orderBy('room_number')
            ->get();

        $myIssues = MaintenanceIssue::with(['room.roomType'])
            ->where('reported_by', Auth::id())
            ->orderByRaw("FIELD(status, 'in_progress', 'pending', 'resolved')")
            ->orderByDesc('reported_at')
            ->get();

        $pendingMaintCount = MaintenanceIssue::whereIn('status', ['pending', 'in_progress'])->count();

        return view('maintenance', compact('rooms', 'myIssues', 'pendingMaintCount'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'           => ['required', 'exists:rooms,id'],
            'issue_type'        => ['required', 'string', 'max:50'],
            'priority'          => ['required', 'in:Low,Normal,High,Urgent'],
            'issue_description' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $issue = null;
        $room  = null;

        DB::transaction(function () use ($validated, &$issue, &$room) {
            $issue = MaintenanceIssue::create([
                'room_id'           => $validated['room_id'],
                'reported_by'       => Auth::id(),
                'issue_description' => $validated['issue_description'],
                'issue_type'        => $validated['issue_type'],
                'priority'          => $validated['priority'],
                'status'            => 'pending',
                'reported_at'       => now(),
            ]);

            $room    = Room::findOrFail($validated['room_id']);
            $oldRoom = $room->only(['status']);
            $room->update(['status' => 'maintenance']);

            AuditService::log('logged maintenance issue', 'maintenance_issues', $issue->id, null, $issue->toArray());
            AuditService::log('status changed to maintenance', 'rooms', $room->id, $oldRoom, ['status' => 'maintenance']);
        });

        return back()
            ->with('overlay_issue_id', 'MNT-' . str_pad($issue->id, 4, '0', STR_PAD_LEFT))
            ->with('overlay_room', 'Room ' . $room->room_number . ' (Floor ' . $room->floor . ')')
            ->with('overlay_type', $validated['issue_type'])
            ->with('overlay_priority', $validated['priority']);
    }

    public function update(Request $request, MaintenanceIssue $maintenanceIssue)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:in_progress,resolved'],
        ]);

        DB::transaction(function () use ($validated, $maintenanceIssue) {
            $old = $maintenanceIssue->only(['status', 'resolved_at']);

            $updates = ['status' => $validated['status']];

            if ($validated['status'] === 'resolved') {
                $updates['resolved_at'] = now();
                $room    = $maintenanceIssue->room;
                $oldRoom = $room->only(['status']);
                $room->update(['status' => 'vacant_dirty']);
                AuditService::log('status changed to vacant_dirty', 'rooms', $room->id, $oldRoom, ['status' => 'vacant_dirty']);
            }

            $maintenanceIssue->update($updates);

            AuditService::log(
                "maintenance issue {$validated['status']}",
                'maintenance_issues',
                $maintenanceIssue->id,
                $old,
                $maintenanceIssue->fresh()->only(['status', 'resolved_at'])
            );
        });

        return back()->with('success', 'Maintenance issue updated.');
    }
}
