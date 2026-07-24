<?php

use Illuminate\Support\Facades\Broadcast;

// Only kitchen/butcher staff of a branch can listen to that branch's queue.
Broadcast::channel('kitchen.{branchId}', function ($user, $branchId) {
    return $user->role === 'kitchen' && (int) $user->branch_id === (int) $branchId;
});

// Only cashier staff of a branch can listen to that branch's payment feed.
Broadcast::channel('cashier.{branchId}', function ($user, $branchId) {
    return $user->role === 'cashier' && (int) $user->branch_id === (int) $branchId;
});

// A server only sees updates to orders they personally submitted.
Broadcast::channel('server.{userId}', function ($user, $userId) {
    return $user->role === 'server' && (int) $user->id === (int) $userId;
});

// Admin dashboard can watch everything for a branch.
Broadcast::channel('admin.{branchId}', function ($user, $branchId) {
    return $user->role === 'admin';
});
