<?php

namespace App\Http\Controllers\Banner;

use App\Enums\Banner\BannerGroupFormat;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

use App\Http\Requests\Banner\ExtendBannerRequest;
use App\Http\Requests\Banner\StoreBannerRequest;

use App\Services\BannerService;
use App\Services\CalculatorService;
use App\Services\MetricsService;

use App\Models\Banner\Banner;
use App\Models\Banner\BannerGroup;
use App\Models\Database\Coin;
use App\Models\Forum\ForumQuestion;
use App\Models\Insight\Channel;
use App\Models\Insight\Content\Article;
use App\Models\Insight\Content\Post;
use App\Models\Insight\Content\Video;
use App\Enums\Banner\Layout;
use App\Enums\PaymentMethod;

class BannerController extends Controller
{
    public function index(BannerService $bannerService)
    {
        $bannerGroups = BannerGroup::query()
            ->get(['id', 'name', 'max_active', 'price'])
            ->each(function ($group) use ($bannerService) {
                $group->formats = BannerGroupFormat::forGroup($group->id);
                $group->available_dates = $bannerService->getAvailableStartDates($group);
            })->keyBy('id');

        return view('banner.index', [
            'bannerGroups' => $bannerGroups,
            'durationPresets' => [
                ['months' => 1, 'discount' => 0],
                ['months' => 2, 'discount' => 10],
                ['months' => 3, 'discount' => 20],
            ],
            'templates' => collect(Layout::cases())->mapWithKeys(fn(Layout $layout) => [
                $layout->value => [
                    'name' => $layout->name(),
                    'description' => $layout->description(),
                ],
            ]),
            'payments' => array_map(fn(PaymentMethod $method) => [
                'value' => $method->value,
                'label' => $method->label(),
                'description' => $method->description(),
                'icon' => $method->icon(),
            ], PaymentMethod::cases()),
        ]);
    }

    public function preview(string $template)
    {
        abort_unless(Layout::tryFrom($template), 404);

        $data = ['preview' => true];

        switch ($template) {
            case 'calculator':
                $data = array_merge($data, (new CalculatorService())->getCalculatorData(null, null));
                break;
            case 'home':
                $data = array_merge($data, Cache::get('home_page_data'));
                $data['articles'] = Article::published()->orderByDesc('published_at')->limit(9)->get();
                break;
            case 'insight':
                $now = now();
                $threeMonthsAgo = now()->subMonths(3);

                $data = array_merge($data, [
                    'topChannels' => Channel::orderByDesc('active_subscribers_count')->limit(10)->get(),
                    'newArticles' => Article::published($now)->orderByDesc('published_at')->paginate(4),
                    'popularArticles' => Article::published($now)
                        ->withCount(['views as recent_views_count' => fn($q) => $q->where('created_at', '>=', $threeMonthsAgo)])
                        ->orderByDesc('recent_views_count')->paginate(4),
                    'newPosts' => Post::published($now)->orderByDesc('published_at')->paginate(4),
                    'popularPosts' => Post::published($now)
                        ->withCount(['views as recent_views_count' => fn($q) => $q->where('created_at', '>=', $threeMonthsAgo)])
                        ->orderByDesc('recent_views_count')->paginate(4),
                    'newVideos' => Video::published($now)->orderByDesc('published_at')->paginate(4),
                    'popularVideos' => Video::published($now)
                        ->withCount(['views as recent_views_count' => fn($q) => $q->where('created_at', '>=', $threeMonthsAgo)])
                        ->orderByDesc('recent_views_count')->paginate(4)
                ]);
                break;
            case 'metrics':
                $data = array_merge($data, (new MetricsService())->getdifficultyData(Coin::where('name', 'bitcoin')->first()));
                break;
            case 'forum':
                $forumQuestion = ForumQuestion::has('moderatedForumAnswers', '>', 6)->latest()->with([
                    'moderatedForumAnswers' => fn($q) => $q->withCount('likes')->orderByDesc('likes_count')->orderBy('id')->with([
                        'likes',
                        'user' => fn($q2) => $q2->select(['id', 'name', 'forum_score'])->withCount('moderatedForumAnswers'),
                        'moderatedForumComments',
                        'moderatedForumComments.user' => fn($q2) => $q2->select(['id', 'name'])->withCount('moderatedForumAnswers'),
                    ]),
                    'user' => fn($q) => $q->select(['id', 'name', 'forum_score'])->withCount('moderatedForumAnswers'),
                ])->withCount('views')->firstOrFail();

                $similarQuestions = ForumQuestion::whereIn('id', $forumQuestion->similar_questions)->get();

                $data = array_merge($data, [
                    'category' => $forumQuestion->forumSubcategory->forumCategory,
                    'subcategory' => $forumQuestion->forumSubcategory,
                    'question' => $forumQuestion,
                    'similarQuestions' => $similarQuestions,
                    'user' => request()->user()
                ]);
                break;
        }

        return view("banner.templates.{$template}", $data);
    }

    public function store(StoreBannerRequest $request, BannerService $banners)
    {
        return $banners->save($request->user(), $request->validated());
    }

    public function extend(ExtendBannerRequest $request, Banner $banner, BannerService $banners)
    {
        return $banners->save($request->user(), $request->validated(), $banner);
    }
}
