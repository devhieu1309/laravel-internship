<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request) {
        // Lấy 5 sản phẩm mới nhất
        $products = Product::orderBy('id', 'desc')->take(5)->get();
        $totalProducts = Product::count();

        // Lấy 5 bài viết mới nhất
        $posts = Post::orderBy('id', 'desc')->take(5)->get();
        $totalPosts = Post::count();

        // Thống kê theo tháng (12 tháng gần nhất)
        $monthlyStats = $this->getMonthlyStats();

        $data = [
            'products' => $products,
            'totalProducts' => $totalProducts,
            'posts' => $posts,
            'totalPosts' => $totalPosts,
            'monthlyStats' => $monthlyStats
        ];

        // Nếu là AJAX request, trả về partial view
        if ($request->ajax()) {
            return view('admin.dashboard.partial', $data)->render();
        }

        return view('admin.dashboard.index', $data);
    }

    private function getMonthlyStats()
    {
        // Lấy 12 tháng gần nhất
        $months = [];
        $productCounts = [];
        $postCounts = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthKey = $date->format('Y-m');
            $monthLabel = $date->format('m/Y');
            
            $months[] = $monthLabel;
            
            // Đếm sản phẩm trong tháng
            $productCount = Product::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $productCounts[] = $productCount;
            
            // Đếm bài viết trong tháng
            $postCount = Post::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $postCounts[] = $postCount;
        }

        return [
            'months' => $months,
            'products' => $productCounts,
            'posts' => $postCounts
        ];
    }
}
