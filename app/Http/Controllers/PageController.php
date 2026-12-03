<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\CafeProfile;
use App\Models\Category;
use App\Models\Menu;


class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'profile' => CafeProfile::first(),
            'featured' => Menu::where('is_featured', true)
                ->where('is_available', true)
                ->with('category')
                ->take(6)
                ->get(),
        ]);
    }

    public function menu()
    {
        return view('pages.menu', [
            'profile' => CafeProfile::first(),
            'categories' => Category::with(['menus' => function ($query) {
                $query->where('is_available', true);
            }])->get(),
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'profile' => CafeProfile::first(),
        ]);
    }
    
    public function gallery()
{
    return view('pages.gallery', [
        'profile' => CafeProfile::first(),
        'galleries' => Gallery::latest()->get(),
    ]);
}
}