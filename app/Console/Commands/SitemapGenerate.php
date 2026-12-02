<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Contracts\Database\Eloquent\Builder;

use App\Models\User\User;
use App\Models\Ad\AdCategory;
use App\Models\Database\AsicBrand;
use App\Models\Database\AsicModel;
use App\Models\Database\GPUBrand;
use App\Models\Database\Algorithm;
use App\Models\Database\Coin;
use App\Models\Blog\BlogArticle;
use App\Models\Insight\Channel;
use App\Models\Dictionary\DictionaryCategory;
use App\Models\Forum\ForumCategory;
use App\Models\Morph\View;

class SitemapGenerate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate actual sitemap XML file';

    protected $host = 'https://trustmining.ru/';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $out = '<?xml version="1.0" encoding="UTF-8"?>';
        $out .= "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';

        $out .= $this->addUrl('');
        $out .= $this->addUrl('hostings');
        $out .= $this->addUrl('services');
        $out .= $this->addUrl('cryptoexchangers');
        $out .= $this->addUrl('companies');
        $out .= $this->addUrl('warranty-check');
        $out .= $this->addUrl('hashrate-converter');
        $out .= $this->addUrl('taxes');

        foreach (AdCategory::select('name')->get() as $adCategory) {
            $out .= $this->addUrl('ads/' . $adCategory->name);
        }

        $coins = [['n' => 'Bitcoin', 'a' => 'BTC'], ['n' => 'Litecoin', 'a' => 'LTC'], ['n' => 'Kaspa', 'a' => 'KAS'], ['n' => 'Zcash', 'a' => 'ZEC']];
        $algos = ['SHA-256', 'Scrypt', 'kHeavyHash', 'Equihash', 'Etchash'];
        $coolings = [['slug' => 'air', 'n' => __('Air')], ['slug' => 'hydro', 'n' => __('Hydro')], ['slug' => 'immersion', 'n' => __('Immersion')]];
        $prices = [['slug' => '50000', 'n' => __('Up to') . ' 50 000 ₽'], ['slug' => '100000', 'n' => __('Up to') . ' 100 000 ₽'], ['slug' => '200000', 'n' => __('Up to') . ' 200 000 ₽']];

        $out .= $this->addUrl('ratings/asic-miners');
        $out .= $this->addUrl('ratings/asic-miners/profit');
        $out .= $this->addUrl('ratings/asic-miners/payback');
        foreach ($coins as $coin) {
            $out .= $this->addUrl('ratings/asic-miners/profit/coin-' . strtolower($coin['n']));
            $out .= $this->addUrl('ratings/asic-miners/payback/coin-' . strtolower($coin['n']));
        }
        foreach ($algos as $algo) {
            $out .= $this->addUrl('ratings/asic-miners/profit/algorithm-' . strtolower($algo));
            $out .= $this->addUrl('ratings/asic-miners/payback/algorithm-' . strtolower($algo));
        }
        foreach ($coolings as $cooling) {
            $out .= $this->addUrl('ratings/asic-miners/profit/cooling-' . $cooling['slug']);
            $out .= $this->addUrl('ratings/asic-miners/payback/cooling-' . $cooling['slug']);
        }
        foreach ($prices as $price) {
            $out .= $this->addUrl('ratings/asic-miners/profit/price-' . $price['slug']);
            $out .= $this->addUrl('ratings/asic-miners/payback/price-' . $price['slug']);
        }

        $out .= $this->addUrl('metrics');
        $out .= $this->addUrl('metrics/network');
        $out .= $this->addUrl('metrics/coin');
        foreach (Coin::whereHas('networkHashrates')->select('slug')->get() as $coin) {
            $out .= $this->addUrl('metrics/network/' . $coin->slug . '/hashrate');
        }

        foreach (Coin::whereHas('networkDifficulties')->select('slug')->get() as $coin) {
            $out .= $this->addUrl('metrics/network/' . $coin->slug . '/difficulty');
        }

        foreach (Coin::whereHas('coinRates')->select('slug')->get() as $coin) {
            $out .= $this->addUrl('metrics/coin/' . $coin->slug . '/rate');
        }

        $users = User::whereHas('offices', fn($q) => $q->where('moderation', 'false'))->with([
            'ads' => fn($q) => $q->whereHas('adCategory', fn($q1) => $q1->whereNotIn('name', ['miners', 'gpus']))->select(['id', 'ad_category_id', 'user_id', 'moderation', 'hidden', 'updated_at']),
            'ads.adCategory:id,name',
            'hosting:user_id,moderation,updated_at',
            'company:user_id,moderation,updated_at',
            'offices:id,user_id,updated_at'
        ])->select(['id', 'slug'])->get();

        foreach ($users as $user) {
            $out .= $this->addUrl('company/' . $user->slug . '/shop');
            if ($user->company && !$user->company->moderation) $out .= $this->addUrl('company/' . $user->slug . '/about', $user->company->updated_at);

            $hostings = $user->hostings()->where('moderation', false)->select(['id', 'user_id', 'city_id', 'updated_at'])->get();
            if ($hostings->count()) {
                $out .= $this->addUrl('company/' . $user->slug . '/hostings', $hostings->sortByDesc('updated_at')->first()->updated_at);

                foreach ($hostings as $hosting) {
                    $out .= $this->addUrl('company/' . $user->slug . '/hosting/' . strtolower($hosting->cityRelation->name['en'] ?? 'unknown-city') . '-' . $hosting->id, $hosting->updated_at);
                }
            }

            foreach ($user->ads->where('moderation', false)->where('hidden', false) as $ad) {
                $out .= $this->addUrl('ads/' . $ad->adCategory->name . '/' . $ad->id, $ad->updated_at);
            }

            $out .= $this->addUrl('company/' . $user->slug . '/offices');
            foreach ($user->offices->where('moderation', false) as $office) {
                $out .= $this->addUrl('company/' . $user->slug . '/offices/' . $office->id, $office->updated_at);
            }

            $out .= $this->addUrl('company/' . $user->slug . '/reviews');
        }

        $out .= $this->addUrl('asic-miners');
        $out .= $this->addUrl('calculator');

        foreach (
            AsicBrand::select(['id', 'slug'])->with([
                'asicModels:id,asic_brand_id,slug',
                'asicModels.asicVersions:id,asic_model_id,hashrate,measurement',
                'asicModels.asicVersions.moderatedAds:id,asic_version_id,user_id,updated_at',
                'asicModels.asicVersions.moderatedAds.user:id,slug'
            ])->get() as $asicBrand
        ) {
            $out .= $this->addUrl('asic-miners/' . $asicBrand->slug);
            foreach ($asicBrand->asicModels as $asicModel) {
                $out .= $this->addUrl('asic-miners/' . $asicBrand->slug . '/' . $asicModel->slug . '/reviews');
                foreach ($asicModel->asicVersions as $asicVersion) {
                    $out .= $this->addUrl('asic-miners/' . $asicBrand->slug . '/' . $asicModel->slug . '/' . $asicVersion->hashrate . strtolower($asicVersion->measurement));
                    $out .= $this->addUrl('calculator/' . $asicModel->slug . '/' . $asicVersion->hashrate);
                    foreach ($asicVersion->moderatedAds as $ad) {
                        $out .= $this->addUrl('asic-miners/' . $asicBrand->slug . '/' . $asicModel->slug . '/' . $asicVersion->hashrate . strtolower($asicVersion->measurement) . '/ads/' . $ad->user->slug . '-' . $ad->id, $ad->updated_at);
                    }
                }
            }
        }

        $models = AsicModel::whereIn('id', View::where('viewable_type', 'asic-model')->select('viewable_id', DB::raw('count(*) as views_count'))
            ->groupBy('viewable_id')->orderBy('views_count', 'desc')->limit(50)->pluck('viewable_id'))->pluck('slug');
        $count = $models->count();

        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $out .= $this->addUrl("asic-miners/compare/$models[$i]-vs-$models[$j]");
            }
        }

        $out .= $this->addUrl('gpus');

        foreach (
            GPUBrand::select(['id', 'slug'])->with([
                'gpuModels:id,gpu_brand_id,slug',
                'gpuModels.moderatedAds:id,gpu_model_id,user_id,updated_at',
                'gpuModels.moderatedAds.user:id,slug'
            ])->get() as $gpuBrand
        ) {
            $out .= $this->addUrl('gpus/' . $gpuBrand->slug);
            foreach ($gpuBrand->gpuModels as $gpuModel) {
                $out .= $this->addUrl('gpus/' . $gpuBrand->slug . '/' . $gpuModel->slug);
                $out .= $this->addUrl('gpus/' . $gpuBrand->slug . '/' . $gpuModel->slug . '/reviews');
                foreach ($gpuModel->moderatedAds as $ad) {
                    $out .= $this->addUrl('gpus/' . $gpuBrand->slug . '/' . $gpuModel->slug . '/ads/' . $ad->user->slug . '-' . $ad->id, $ad->updated_at);
                }
            }
        }

        $out .= $this->addUrl('blog');
        foreach (BlogArticle::select(['id', 'title'])->get() as $article) {
            $out .= $this->addUrl('blog/article/' . $article->id . '-' . Str::slug($article->title));
        }

        $out .= $this->addUrl('insight');
        foreach (
            Channel::select(['id', 'slug'])
                ->with(['publishedArticles:id,title,channel_id,updated_at', 'publishedPosts:id,channel_id,updated_at', 'publishedVideos:id,title,channel_id,updated_at'])->get() as $channel
        ) {
            $out .= $this->addUrl('insight/' . $channel->slug);

            foreach ($channel->publishedArticles as $article)
                $out .= $this->addUrl('insight/' . $channel->slug . '/article/' . $article->id . '-' . Str::slug($article->title), $article->updated_at);

            foreach ($channel->publishedPosts as $post)
                $out .= $this->addUrl('insight/' . $channel->slug . '/post/' . $post->id, $post->updated_at);

            foreach ($channel->publishedVideos as $video)
                $out .= $this->addUrl('insight/' . $channel->slug . '/video/' . $video->id . '-' . Str::slug($video->title), $video->updated_at);
        }

        $out .= $this->addUrl('forum');

        foreach (ForumCategory::select(['id', 'slug'])->with(['forumSubcategories:id,forum_category_id,slug', 'forumSubcategories.forumQuestions:id,forum_subcategory_id,theme'])->get() as $forumCategory) {
            $forumCategoryName = $forumCategory->slug;
            $out .= $this->addUrl('forum/' . $forumCategoryName);
            foreach ($forumCategory->forumSubcategories as $forumSubcategory) {
                $forumSubcategoryName = $forumSubcategory->slug;
                $out .= $this->addUrl('forum/' . $forumCategoryName . '/' . $forumSubcategoryName);
                foreach ($forumSubcategory->forumQuestions as $forumQuestion)
                    $out .= $this->addUrl('forum/' . $forumCategoryName . '/' . $forumSubcategoryName . '/' . $forumQuestion->id . '-' . Str::slug($forumQuestion->theme));
            }
        }

        $out .= $this->addUrl('wiki');
        $out .= $this->addUrl('wiki/dictionary');
        $out .= $this->addUrl('wiki/algorithms');
        $out .= $this->addUrl('wiki/coins');

        foreach (Algorithm::with(['coins:algorithm_id,slug'])->get() as $algorithm) {
            $out .= $this->addUrl('wiki/algorithms/' . $algorithm->slug);

            foreach ($algorithm->coins as $coin) {
                $out .= $this->addUrl('wiki/coins/' . $coin->slug);
            }
        }

        foreach (DictionaryCategory::with(['dictionaryTerms'])->get() as $category) {
            $out .= $this->addUrl('wiki/dictionary/' . $category->name);
            foreach ($category->dictionaryTerms as $term) {
                $out .= $this->addUrl('wiki/dictionary/' . $category->name . '/' . $term->name);
            }
        }

        $out .= $this->addUrl('support');
        $out .= $this->addUrl('privacy');
        $out .= $this->addUrl('agreement');
        $out .= $this->addUrl('tariffs');
        //$out .= $this->addUrl('roadmap');
        $out .= $this->addUrl('login');
        $out .= $this->addUrl('register');

        $out .= '
</urlset>';

        file_put_contents('public_html/sitemap.xml', $out);

        return Command::SUCCESS;
    }

    private function addUrl(string $path, $updatedAt = null)
    {
        $languages = config('app.supported_locales');
        $xml = '';

        foreach ($languages as $currentLang => $currentPrefix) {
            $currentUrl = $this->host . $currentPrefix . $path;

            $xml .= "\n    <url>";
            $xml .= "\n        <loc>" . $currentUrl . "</loc>";

            if ($updatedAt) {
                $xml .= "\n        <lastmod>" . $updatedAt->toIso8601String() . "</lastmod>";
            }

            foreach ($languages as $altLang => $altPrefix) {
                $altUrl = $this->host . $altPrefix . $path;
                $xml .= "\n        <xhtml:link rel=\"alternate\" hreflang=\"" . $altLang . "\" href=\"" . $altUrl . "\" />";
            }

            $xml .= "\n    </url>";
        }

        return $xml;
    }
}
