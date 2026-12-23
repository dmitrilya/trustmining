<?php

namespace App\Http\Controllers\Forum;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use App\Http\Requests\Forum\StoreForumQuestionRequest;
use App\Http\Requests\Forum\UpdateForumQuestionRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use App\Http\Traits\ViewTrait;
use App\Services\Forum\ForumQuestionService;
use App\Models\Forum\ForumCategory;
use App\Models\Forum\ForumSubcategory;
use App\Models\Forum\ForumQuestion;

class ForumQuestionController extends Controller
{
    use ViewTrait;

    public function __construct(protected ForumQuestionService $questionService) {}

    public function index(): View
    {
        return view('forum.question.index', [
            'newQuestions' => ForumQuestion::where('published', true)
                ->withCount('moderatedForumAnswers')->withCount('views')->latest()->paginate(20),
            'popularQuestions' => ForumQuestion::where('published', true)->withCount([
                'views',
                'views as recent_views_count' => fn($q) => $q->where('created_at', '>=', now()->subMonths(3)),
                'moderatedForumAnswers',
                'moderatedForumComments',
            ])->orderByRaw('(recent_views_count * 1 + moderated_forum_answers_count * 20 + moderated_forum_comments_count * 10) DESC')->paginate(20),
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param  string  $order
     * @return \Illuminate\Http\JsonResponse
     */
    public function get(string $order): JsonResponse
    {
        $questions = $order == 'new' ? ForumQuestion::where('published', true)
            ->withCount('moderatedForumAnswers')->withCount('views')->latest()->paginate(20) : ForumQuestion::where('published', true)->withCount([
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

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function myQuestions(Request $request): View
    {
        $questions = $request->user()->forumQuestions()
            ->select(['id', 'forum_subcategory_id', 'theme', 'moderation', 'similar_questions', 'published', 'created_at'])
            ->with(['forumSubcategory:id,name,slug,forum_category_id', 'forumSubcategory.forumCategory:id,name,slug'])
            ->withCount('moderatedForumAnswers')->withCount('views')->latest()->get()->append('similar_questions_list');

        return view('forum.question.mine', ['questions' => $questions]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        return view('forum.question.create');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Forum\ForumCategory  $forumCategory
     * @param  \App\Models\Forum\ForumSubcategory  $forumSubcategory
     * @param  \App\Models\Forum\ForumQuestion  $forumQuestion
     * @return \Illuminate\Contracts\View\View
     */
    public function show(ForumCategory $forumCategory, ForumSubcategory $forumSubcategory, ForumQuestion $forumQuestion): View
    {
        $this->addView(request(), $forumQuestion);

        $forumQuestion->load([
            'moderatedForumAnswers' => fn($q) => $q->withCount('likes')->orderByDesc('likes_count')->orderBy('id')->with([
                'likes',
                'user' => fn($q2) => $q2->select(['id', 'name', 'forum_score'])->withCount('moderatedForumAnswers'),
                'moderatedForumComments',
                'moderatedForumComments.user' => fn($q2) => $q2->select(['id', 'name'])->withCount('moderatedForumAnswers'),
            ]),
            'user' => fn($q) => $q->select(['id', 'name', 'forum_score'])->withCount('moderatedForumAnswers'),
        ])->loadCount('views');

        $similarQuestions = ForumQuestion::whereIn('id', $forumQuestion->similar_questions)->get();

        return view('forum.question.show', [
            'category' => $forumCategory,
            'subcategory' => $forumSubcategory,
            'question' => $forumQuestion,
            'similarQuestions' => $similarQuestions,
            'user' => request()->user()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Forum\StoreForumQuestionRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreForumQuestionRequest $request)
    {
        $this->questionService->store($request->user(), $request->theme, $request->text, $request->file('images'), $request->file('files'));

        return redirect()->route('forum');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Forum\UpdateForumQuestionRequest  $request
     * @param  \App\Models\Forum\ForumQuestion  $forumQuestion
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateForumQuestionRequest $request, ForumQuestion $forumQuestion)
    {
        if ($forumQuestion->moderations()->where('moderation_status_id', 1)->exists())
            return back()->withErrors(['forbidden' => __('Unavailable, currently under moderation')]);

        $this->questionService->update($forumQuestion, $request->text, $request->file('images'), $request->file('files'));

        return back();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Models\Forum\ForumQuestion  $forumQuestion
     * @return \Illuminate\Http\Response
     */
    public function destroy(ForumQuestion $forumQuestion)
    {
        $this->questionService->destroy($forumQuestion);

        return back();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Models\Forum\ForumQuestion  $forumQuestion
     * @return \Illuminate\Http\Response
     */
    public function publish(ForumQuestion $forumQuestion)
    {
        $this->questionService->publish($forumQuestion);

        return back();
    }
}
