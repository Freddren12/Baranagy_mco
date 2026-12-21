<?php

use App\Models\ResidentRequest;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function (): void {
    $now = now();
    $threeDaysAgo = $now->copy()->subDays(3);

    ResidentRequest::where('status', 'Ready for pickup')
        ->whereNull('received_confirmed_at')
        ->where(function ($query) use ($threeDaysAgo): void {
            $query->where('status_changed_at', '<=', $threeDaysAgo)
                ->orWhere(function ($query) use ($threeDaysAgo): void {
                    $query->whereNull('status_changed_at')
                        ->where('updated_at', '<=', $threeDaysAgo);
                });
        })
        ->update([
            'status' => 'Stand by',
            'status_changed_at' => $now,
            'status_changed_by' => null,
            'archived_at' => $now,
            'resident_archived_at' => $now,
            'resident_archive_seen_at' => null,
        ]);
})->everyMinute();
