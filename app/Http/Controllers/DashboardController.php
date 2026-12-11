<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Member;
use App\Models\Category;
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function index() {
        $title = 'Library System';
        $description = 'Ini merupakan aplikasi library system';
        $bookCount = Book::count();
        $categoriesCount = Category::count();
        $memberCount = Member::count();
        $borrowingCount = Borrowing::where('status', 'borrowed')->count();
        $stockCount = Book::sum('stock');

        return view('dashboard.index', compact('title', 'description','bookCount','categoriesCount','memberCount','borrowingCount','stockCount'));
    }
}
