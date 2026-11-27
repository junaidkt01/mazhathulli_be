<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\DropletProduct;
use App\Models\Course;
use App\Models\Article;
use App\Models\Order;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Admin CMS Dashboard KPIs
     */
    public function stats()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('order_status', 'new')->count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
        $booksCount = Book::count();
        $dropletCount = DropletProduct::count();
        $articlesCount = Article::count();
        $coursesCount = Course::count();
        $unreadEnquiries = Enquiry::where('status', 'unread')->count();

        $recentOrders = Order::with('items')->orderBy('id', 'desc')->limit(5)->get();
        $recentEnquiries = Enquiry::orderBy('id', 'desc')->limit(5)->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'kpis' => [
                    'total_revenue' => $totalRevenue,
                    'total_orders' => $totalOrders,
                    'pending_orders' => $pendingOrders,
                    'books_count' => $booksCount,
                    'droplet_count' => $dropletCount,
                    'articles_count' => $articlesCount,
                    'courses_count' => $coursesCount,
                    'unread_enquiries' => $unreadEnquiries,
                ],
                'recent_orders' => $recentOrders,
                'recent_enquiries' => $recentEnquiries,
            ],
        ]);
    }

    /**
     * Public Storefront: Aggregated data for homepage
     */
    public function storefrontHome()
    {
        $featuredBooks = Book::where('is_featured', true)->limit(6)->get();
        $bestsellers = Book::where('is_bestseller', true)->limit(6)->get();
        $dropletHighlights = DropletProduct::where('is_featured', true)->limit(4)->get();
        $featuredArticles = Article::where('is_featured', true)->limit(3)->get();
        $featuredCourses = Course::where('is_featured', true)->limit(2)->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'featured_books' => $featuredBooks,
                'bestsellers' => $bestsellers,
                'droplet_highlights' => $dropletHighlights,
                'featured_articles' => $featuredArticles,
                'featured_courses' => $featuredCourses,
            ],
        ]);
    }
}
