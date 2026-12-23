<?php

namespace App\Http\Controllers\Forum;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use App\Http\Traits\FileTrait;

use App\Models\Forum\ForumCategory;
use App\Models\Forum\ForumSubcategory;
use App\Models\Forum\ForumQuestion;

class ForumController extends Controller
{
    use FileTrait;

    public function index(): View
    {
        $categories = ForumCategory::with(['forumSubcategories' => fn($q) => $q->withCount('publishedForumQuestions')
            ->with(['latestForumQuestion' => fn($q2) => $q2->select(['forum_questions.forum_subcategory_id', 'created_at'])])
            ->orderByDesc('published_forum_questions_count')])->get()->map(function ($category) {
            $category->published_forum_questions_count = $category->forumSubcategories->sum('published_forum_questions_count');
            return $category;
        })->sortByDesc('published_forum_questions_count');
        $questions = ForumQuestion::where('published', true)->select(['id', 'forum_subcategory_id', 'theme', 'created_at'])
            ->with(['forumSubcategory:id,name,slug,forum_category_id', 'forumSubcategory.forumCategory:id,name,slug'])
            ->withCount('moderatedForumAnswers')->withCount('views')->latest()->limit(5)->get();

        return view('forum.index', ['categories' => $categories, 'questions' => $questions]);
    }

    public function category(ForumCategory $forumCategory): View
    {
        $subcategories = $forumCategory->forumSubcategories()->withCount('publishedForumQuestions')->orderByDesc('published_forum_questions_count')
            ->with(['latestForumQuestion' => fn($q) => $q->select(['forum_questions.forum_subcategory_id', 'created_at'])])->get();
        $questions = ForumQuestion::where('published', true)->whereIn('forum_subcategory_id', $subcategories->pluck('id'))
            ->select(['id', 'forum_subcategory_id', 'theme', 'created_at'])
            ->with(['forumSubcategory:id,name,slug,forum_category_id', 'forumSubcategory.forumCategory:id,name,slug'])
            ->withCount('moderatedForumAnswers')->withCount('views')->latest()->limit(5)->get();

        return view('forum.category', ['category' => $forumCategory, 'subcategories' => $subcategories, 'questions' => $questions]);
    }

    public function subcategory(ForumCategory $forumCategory, ForumSubcategory $forumSubcategory): View
    {
        return view('forum.subcategory', [
            'category' => $forumCategory,
            'subcategory' => $forumSubcategory,
            'newQuestions' => $forumSubcategory->publishedForumQuestions()
                ->withCount('moderatedForumAnswers')->withCount('views')->latest()->paginate(20),
            'popularQuestions' => $forumSubcategory->publishedForumQuestions()->withCount([
                'views',
                'views as recent_views_count' => fn($q) => $q->where('created_at', '>=', now()->subMonths(3)),
                'moderatedForumAnswers',
                'moderatedForumComments',
            ])->orderByRaw('(recent_views_count * 1 + moderated_forum_answers_count * 20 + moderated_forum_comments_count * 10) DESC')->paginate(20),
        ]);
    }

    public function get(ForumCategory $forumCategory, ForumSubcategory $forumSubcategory, string $order): JsonResponse
    {
        $questions = $order == 'new' ? $forumSubcategory->publishedForumQuestions()
            ->withCount('moderatedForumAnswers')->withCount('views')->latest()->paginate(20) : $forumSubcategory->publishedForumQuestions()->withCount([
                'views',
                'views as recent_views_count' => fn($q) => $q->where('created_at', '>=', now()->subMonths(3)),
                'moderatedForumAnswers',
                'moderatedForumComments',
            ])->orderByRaw('(recent_views_count * 1 + moderated_forum_answers_count * 20 + moderated_forum_comments_count * 10) DESC')->paginate(20);

        return response()->json([
            'html' => view('forum.components.list', ['questions' => $questions])->render(),
            'hasMore' => $questions->hasMorePages()
        ]);
    }

    public function updateAvatar(Request $request)
    {
        $this->saveFile($request->file('avatar'), 'forum', 'avatar', $request->user()->id, null, 80);

        return back();
    }
}
