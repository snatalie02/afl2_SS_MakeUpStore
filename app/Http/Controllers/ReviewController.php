<?php

namespace App\Http\Controllers;

use App\Models\Review;

class ReviewController extends Controller
{
    public function reviewc()
    {
        $reviews = Review::allData();
        return view('reviews', ['reviews' => $reviews]);
    }
}
