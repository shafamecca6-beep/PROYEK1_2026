<?php

namespace App\Http\Controllers;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        // Ambil semua data review
        $review = Review::all(); 
        
        // Kirim ke view review.index
        return view('review.index', compact('review'));
    }
}
