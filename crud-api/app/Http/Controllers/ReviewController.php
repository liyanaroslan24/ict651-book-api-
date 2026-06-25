<?php
namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Get all reviews for a specific book ID
    public function index($book_id)
    {
        return Review::where('book_id', $book_id)->get();
    }
    // Create a new review
    public function store(Request $request)
    {
        $review = Review::create($request->all());
        return response()->json($review, 201);
    }
}
