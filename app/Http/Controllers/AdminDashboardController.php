<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use App\Models\MentoringRequest;
use App\Models\Post;
use App\Models\Response;
use App\Models\Team;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $data['page_title'] = 'Dashboard';

        $data['stats'] = [
            'students' => User::where('role', 'mahasiswa')->count(),
            // Postingan yang masih terbuka: belum lewat deadline dan kuota belum penuh.
            'open_posts' => Post::whereDate('deadline', '>=', today())
                ->whereColumn('filled_quota', '<', 'quota')
                ->count(),
            'teams' => Team::count(),
            'pending_responses' => Response::where('status', 'Pending')->count(),
            'new_mentoring' => MentoringRequest::where('mentoring_status', MentoringRequest::STATUS_SUBMITTED)->count(),
        ];

        $data['latestMentoring'] = MentoringRequest::with(['team.competition', 'mentor'])
            ->latest()
            ->take(5)
            ->get();

        // Beban mentoring: jumlah permintaan yang belum Closed per mentor.
        $data['mentorLoad'] = Mentor::withCount([
            'mentoringRequests as active_requests_count' => function ($query) {
                $query->where('mentoring_status', '!=', MentoringRequest::STATUS_CLOSED);
            },
        ])
            ->orderByDesc('active_requests_count')
            ->orderBy('name')
            ->take(5)
            ->get();

        return view('admin.dashboard', $data);
    }
}
