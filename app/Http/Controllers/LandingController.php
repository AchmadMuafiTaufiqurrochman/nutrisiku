<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\User;
use App\Models\FoodDetection;

class LandingController extends Controller
{
    public function index()
    {
        // Get latest blog posts
        $latestBlogs = Blog::where('is_published', true)
            ->with('author')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // Get user statistics
        $totalUsers = User::count();
        $totalDetections = FoodDetection::count();

        // Get top users for leaderboard preview
        $topUsers = User::orderBy('points', 'desc')
            ->take(3)
            ->get();

        return view('landing', compact('latestBlogs', 'totalUsers', 'totalDetections', 'topUsers'));
    }
}
