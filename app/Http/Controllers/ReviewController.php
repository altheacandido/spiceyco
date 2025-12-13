<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
public function store(Request $request)
{
    $messages = [
        'name.required'    => 'Please enter your name.',
        'name.max'         => 'Your name may not be longer than 100 characters.',
        'email.required'   => 'Your email address is required.',
        'email.email'      => 'Please enter a valid email address.',
        'rating.required'  => 'Please select a rating.',
        'rating.integer'   => 'The rating must be a number between 1 and 5.',
        'rating.min'       => 'The rating must be at least 1 star.',
        'rating.max'       => 'The rating may not exceed 5 stars.',
        'message.required' => 'Please write a short message.',
        'message.max'      => 'Your message may not exceed 500 characters.',
        'image.image'      => 'The uploaded file must be an image.',
        'image.mimes'      => 'Only JPG, JPEG, PNG, or WEBP files are allowed.',
        'image.max'        => 'The image must not be larger than 2 MB.',
    ];

    $data = $request->validate([
        'name'    => 'required|string|max:100',
        'email'   => 'required|email',
        'rating'  => 'required|integer|min:1|max:5',
        'message' => 'required|string|max:500',
        'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ], $messages);

    // Handle image upload
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('uploads/reviews', 'public');
        $data['image'] = $path;
    }

    Review::create($data);

    return back()->with('review_success', 'Thank you for your feedback!');
}

}
