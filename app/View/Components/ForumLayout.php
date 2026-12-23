<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

use App\Models\Forum\ForumQuestion;

class ForumLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        view()->share('newQuestions', ForumQuestion::where('published', true)->select(['id', 'forum_subcategory_id', 'theme'])
            ->with(['forumSubcategory:id,name,slug,forum_category_id', 'forumSubcategory.forumCategory:id,name,slug'])
            ->latest()->limit(5)->get());

        return view('layouts.forum');
    }
}
