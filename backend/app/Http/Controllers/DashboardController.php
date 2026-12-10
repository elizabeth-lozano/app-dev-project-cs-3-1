<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $total = $user->tasks()->count();
        $completed = $user->tasks()->where('is_completed', true)->count();
        $pending = $total - $completed;
        $progress = $total > 0 ? round($completed / $total * 100) : 0;

        $overdue = $user->tasks()->with('subject')
            ->where('is_completed', false)
            ->where('due_at', '<', now())
            ->orderBy('due_at')
            ->get();

        $upcoming = $user->tasks()->with('subject')
            ->where('is_completed', false)
            ->where('due_at', '>=', now())
            ->orderBy('due_at')
            ->limit(10)
            ->get();

                $dueSoon = $user->tasks()->with('subject')
            ->where('is_completed', false)
            ->whereBetween('due_at', [now(), now()->addHours(24)])
            ->orderBy('due_at')
            ->get(['id', 'title', 'due_at', 'subject_id']);

        return view('dashboard', compact('total', 'completed', 'pending', 'progress', 'overdue', 'upcoming', 'dueSoon'));
    }
}