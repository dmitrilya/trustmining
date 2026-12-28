<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\Request;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

use App\Observers\SearchableObserver;
use App\Services\BannerService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with('banners', app(BannerService::class)->getActiveBanners());
        });

        $this->app->extend('url', function (UrlGenerator $url, $app) {
            $generator = new class($app['router']->getRoutes(), $app['request'], $app->config->get('app.asset_url')) extends UrlGenerator {
                public function route($name, $parameters = [], $absolute = true)
                {
                    $currentLocale = app()->getLocale();

                    if ($currentLocale !== 'ru' && $name !== 'locale') {
                        $localizedName = $currentLocale . '.' . $name;
                        if ($this->routes->getByName($localizedName)) $name = $localizedName;
                    }

                    return parent::route($name, $parameters, $absolute);
                }
            };

            $generator->setKeyResolver(fn() => $app['config']->get('app.key'));

            return $generator;
        });

        \Carbon\Carbon::setLocale(app()->getLocale());

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('private');

        $disk->buildTemporaryUrlsUsing(function ($path, $expiration, $options) {
            return URL::temporarySignedRoute(
                'private.temp',
                $expiration,
                array_merge($options, ['path' => $path])
            );
        });

        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject(__('Verify Email Address'))
                ->line(__('Please click the button below to verify your email address and activate your account.'))
                ->action(__('Activate account'), $url)
                ->line(__('If you did not create an account, no further action is required.'));
        });

        Password::defaults(function () {
            return Password::min(4);
        });

        foreach (
            [
                \App\Models\User\User::class,
                \App\Models\User\Company::class,
                \App\Models\Ad\Ad::class,
                \App\Models\Database\AsicBrand::class,
                \App\Models\Database\AsicModel::class,
                \App\Models\Database\Algorithm::class,
                \App\Models\Insight\Channel::class,
                \App\Models\Insight\Series::class,
                \App\Models\Insight\Content\Article::class,
                \App\Models\Insight\Content\Post::class,
                \App\Models\Insight\Content\Video::class,
            ] as $model
        ) {
            $model::observe(SearchableObserver::class);
        }

        Relation::enforceMorphMap([
            'channel'       => \App\Models\Insight\Channel::class,
            'series'        => \App\Models\Insight\Series::class,
            'article'       => \App\Models\Insight\Content\Article::class,
            'post'          => \App\Models\Insight\Content\Post::class,
            'video'         => \App\Models\Insight\Content\Video::class,
            'comment'       => \App\Models\Insight\Comment::class,

            'tariff'        => \App\Models\User\Tariff::class,
            'user'          => \App\Models\User\User::class,
            'phone'         => \App\Models\User\Phone::class,
            'company'       => \App\Models\User\Company::class,
            'office'        => \App\Models\User\Office::class,
            'passport'      => \App\Models\User\Passport::class,
            'hosting'       => \App\Models\Hosting\Hosting::class,
            'ad'            => \App\Models\Ad\Ad::class,
            'banner'        => \App\Models\Banner\Banner::class,
            'track'         => \App\Models\Morph\Track::class,
            'message'       => \App\Models\Chat\Message::class,
            'algorithm'     => \App\Models\Database\Algorithm::class,
            'coin'          => \App\Models\Database\Coin::class,
            'coin_up'       => \App\Models\Database\Coin::class,
            'coin_down'     => \App\Models\Database\Coin::class,
            'asic-brand'    => \App\Models\Database\AsicBrand::class,
            'asic-model'    => \App\Models\Database\AsicModel::class,
            'gpu-brand'     => \App\Models\Database\GPUBrand::class,
            'gpu-model'     => \App\Models\Database\GPUModel::class,
            'review'        => \App\Models\Morph\Review::class,
            'moderation'    => \App\Models\Morph\Moderation::class,

            'forum-question' => \App\Models\Forum\ForumQuestion::class,
            'forum-answer' => \App\Models\Forum\ForumAnswer::class,
            'forum-comment' => \App\Models\Forum\ForumComment::class,

            'term' => \App\Models\Dictionary\DictionaryTerm::class,
        ]);

        $this->configureRateLimiting();
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
