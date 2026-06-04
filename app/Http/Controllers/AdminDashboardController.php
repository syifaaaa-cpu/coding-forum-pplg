<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }

    public function index(): View
    {
        $this->ensureAdmin();

        $todayStart = now()->startOfDay()->timestamp;
        $todayVisitors = 0;
        $totalVisitors = 0;

        if (Schema::hasTable('sessions')) {
            $todayVisitors = DB::table('sessions')->where('last_activity', '>=', $todayStart)->count();
            $totalVisitors = DB::table('sessions')->count();
        }

        $totalComments = Comment::count();
        $totalUsers = User::count();
        $comments = Comment::with(['user', 'discussion'])->latest()->paginate(15);
        $pendingAdmins = User::where('admin_requested', true)->paginate(15);

        return view('admin.dashboard', compact('todayVisitors', 'totalVisitors', 'totalComments', 'totalUsers', 'comments', 'pendingAdmins'));
    }

    public function approve(User $user)
    {
        $this->ensureAdmin();

        if ($user->admin_requested) {
            $user->update([
                'role' => 'admin',
                'admin_requested' => false,
            ]);
        }

        return back()->with('success', 'Permintaan admin disetujui.');
    }

    public function reject(User $user)
    {
        $this->ensureAdmin();

        if ($user->admin_requested) {
            $user->update([
                'admin_requested' => false,
            ]);
        }

        return back()->with('success', 'Permintaan admin ditolak.');
    }
}
