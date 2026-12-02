<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['featured' => config('nanghuong.featured')]);
    }

    public function story(): View
    {
        return view('pages.story');
    }

    public function menu(): View
    {
        return view('pages.menu', [
            'main' => config('nanghuong.menu_main'),
            'extra' => config('nanghuong.menu_extra'),
            'drinks' => config('nanghuong.menu_drinks'),
        ]);
    }

    public function branches(): View
    {
        return view('pages.branches', ['branches' => config('nanghuong.branches')]);
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
