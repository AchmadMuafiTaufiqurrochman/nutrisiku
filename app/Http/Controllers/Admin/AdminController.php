<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\User;
use App\Models\FoodDetection;
use App\Models\Voucher;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_blogs' => Blog::count(),
            'total_detections' => FoodDetection::count(),
            'total_vouchers' => Voucher::count(),
            'published_blogs' => Blog::where('is_published', true)->count(),
            'draft_blogs' => Blog::where('is_published', false)->count(),
        ];

        $recent_blogs = Blog::with('author')
            ->latest()
            ->take(5)
            ->get();

        $recent_users = User::where('role', 'user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_blogs', 'recent_users'));
    }
}
