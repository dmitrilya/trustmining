<?php

namespace App\View\Components;

use Illuminate\Support\Facades\Cache;
use Illuminate\View\Component;
use Illuminate\View\View;

class HomeLayout extends Component
{
    public function render(): View
    {
        return view('layouts.home', Cache::get('home_page_data'));
    }
}
