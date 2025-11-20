<?php

namespace App\Http\Controllers;

use App\Models\Brew;

class PageController extends Controller
{
    public function landing()
    {
        $featured = Brew::with('category')
            ->where('featured', true)
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('pages.landing', compact('featured'));
    }
}
