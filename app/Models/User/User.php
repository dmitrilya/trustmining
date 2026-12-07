<?php

namespace App\Models\User;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Laravel\Sanctum\HasApiTokens;

use App\Http\Traits\Searchable;
use App\Models\User\NotificationType;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, Searchable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ordering_id',
        'name',
        'slug',
        'phone',
        'email',
        'balance',
        'password',
        'email_verified_at',
        'tariff_id',
        'tariff_from'
    ];

    public static array $searchWeights = [
        'name' => 2,
        'company.name' => 2,
    ];

    public static array $searchableDependents = [
        'name' => [
            \App\Models\Ad\Ad::class => 'ads',
        ],
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::created(function (User $user) {
            $notificationTypes = NotificationType::all();

            $user->settings()->create([
                'notifications' => [
                    $notificationTypes->where('name', 'Moderation completed')->first()->id => ['e' => ['o' => true], 't' => ['o' => true !== 0], 'w' => ['o' => true]],
                    $notificationTypes->where('name', 'Moderation failed')->first()->id => ['e' => ['o' => true], 't' => ['o' => true !== 0], 'w' => ['o' => true]],
                    $notificationTypes->where('name', 'New message')->first()->id => ['e' => ['o' => true, 'f' => 'f'], 't' => ['o' => true !== 0, 'f' => 'a'], 'w' => ['o' => true, 'f' => 'a']],
                    $notificationTypes->where('name', 'New review')->first()->id => ['e' => ['o' => true, 'c' => 'n'], 't' => ['o' => true !== 0, 'c' => 'a'], 'w' => ['o' => true, 'c' => 'a']],
                    $notificationTypes->where('name', 'Review edited')->first()->id => ['e' => ['o' => true, 'c' => 'n'], 't' => ['o' => true !== 0, 'c' => 'a'], 'w' => ['o' => true, 'c' => 'a']],
                    $notificationTypes->where('name', 'Price change')->first()->id => ['e' => ['o' => true, 'c' => 'd'], 't' => ['o' => true !== 0, 'c' => 'c'], 'w' => ['o' => true, 'c' => 'c']],
                    $notificationTypes->where('name', 'Difficulty changing')->first()->id => ['c' => [], 'e' => ['o' => true, 'f' => 'c'], 't' => ['o' => true !== 0, 'f' => 'c'], 'w' => ['o' => true, 'f' => 'c']],
                    $notificationTypes->where('name', 'New publication')->first()->id => ['e' => ['o' => true], 't' => ['o' => true !== 0], 'w' => ['o' => true]],
                ]
            ]);
        });
    }

    /**
     * Retrieve the model for a bound value.
     *
     * @param  mixed  $value
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('slug', $value)->orWhere('id', $value)->first() ?? abort(404);
    }

    public function role()
    {
        return $this->belongsTo(\App\Models\User\Role::class);
    }

    public function settings()
    {
        return $this->hasOne(\App\Models\User\Settings::class);
    }

    public function ads()
    {
        return $this->hasMany(\App\Models\Ad\Ad::class);
    }

    public function moderatedAds()
    {
        return $this->ads()->where('moderation', false);
    }

    public function notHiddenAds()
    {
        return $this->ads()->where('hidden', false);
    }

    public function activeAds()
    {
        return $this->ads()->active();
    }

    public function channel()
    {
        return $this->hasOne(\App\Models\Insight\Channel::class);
    }

    public function user()
    {
        return $this->hasOneThrough(\App\Models\User\User::class, \App\Models\Insight\Channel::class);
    }

    public function subscriptions()
    {
        return $this->belongsToMany(\App\Models\Insight\Channel::class, 'subscriptions', 'user_id', 'channel_id');
    }

    public function activeSubscriptions()
    {
        return $this->subscriptions()->wherePivotNull('unsubscribed_at');
    }

    public function company()
    {
        return $this->hasOne(\App\Models\User\Company::class);
    }

    public function passport()
    {
        return $this->hasOne(\App\Models\User\Passport::class);
    }

    public function hostings()
    {
        return $this->hasMany(\App\Models\Hosting\Hosting::class);
    }

    public function hosting()
    {
        return $this->hasOne(\App\Models\Hosting\Hosting::class)
            ->orderByRaw("(SELECT MIN(t.t) FROM JSON_TABLE(hostings.tariffs, '$[*]' COLUMNS (t DECIMAL(4, 2) PATH '$.t')) AS t) ASC")
            ->orderBy('hostings.id');
    }

    public function offices()
    {
        return $this->hasMany(\App\Models\User\Office::class);
    }

    public function moderatedOffices()
    {
        return $this->offices()->where('moderation', false);
    }

    public function chats()
    {
        return $this->belongsToMany(\App\Models\Chat\Chat::class);
    }

    public function notifications()
    {
        return $this->hasMany(\App\Models\User\Notification::class);
    }

    public function reviews()
    {
        return $this->morphMany(\App\Models\Morph\Review::class, 'reviewable');
    }

    public function moderatedReviews()
    {
        return $this->reviews()->where('moderation', false);
    }

    public function tariff()
    {
        return $this->belongsTo(\App\Models\User\Tariff::class);
    }

    public function orders()
    {
        return $this->hasMany(\App\Models\User\Order::class);
    }

    public function ownPrizes()
    {
        return $this->hasMany(\App\Models\Roulette\RoulettePrize::class, 'user_id');
    }

    public function rouletteSpins()
    {
        return $this->hasMany(\App\Models\Roulette\RouletteSpin::class);
    }

    public function prizes()
    {
        return $this->hasManyThrough(\App\Models\Roulette\RoulettePrize::class, \App\Models\Roulette\RouletteSpin::class);
    }

    public function tracks()
    {
        return $this->hasMany(\App\Models\Morph\Track::class);
    }

    public function trackedAds()
    {
        return $this->morphedByMany(\App\Models\Ad\Ad::class, 'trackable', 'tracks', 'user_id', 'trackable_id');
    }

    public function trackedAsicModels()
    {
        return $this->morphedByMany(\App\Models\Database\AsicModel::class, 'trackable', 'tracks', 'user_id', 'trackable_id');
    }

    public function phones()
    {
        return $this->hasMany(\App\Models\User\Phone::class)->where('destroyed', false);
    }

    public function likes()
    {
        return $this->hasMany(\App\Models\Morph\Like::class);
    }

    public function views()
    {
        return $this->morphMany(\App\Models\Morph\View::class, 'viewable');
    }

    public function crmConnections()
    {
        return $this->hasMany(\App\Models\CRM\CRMConnection::class);
    }

    public function forumQuestions()
    {
        return $this->hasMany(\App\Models\Forum\ForumQuestion::class);
    }

    public function publishedForumQuestions()
    {
        return $this->hasMany(\App\Models\Forum\ForumQuestion::class)->where('published', true);
    }

    public function forumAnswers()
    {
        return $this->hasMany(\App\Models\Forum\ForumAnswer::class);
    }

    public function moderatedForumAnswers()
    {
        return $this->hasMany(\App\Models\Forum\ForumAnswer::class)->where('moderation', false);
    }

    public function forumComments()
    {
        return $this->hasMany(\App\Models\Forum\ForumComment::class);
    }

    public function moderatedForumComments()
    {
        return $this->hasMany(\App\Models\Forum\ForumComment::class)->where('moderation', false);
    }

    public function scopeIsSeller(Builder $query)
    {
        return $query->where(fn(Builder $q) => $q
            ->whereHas('activeAds')
            ->orWhereHas('hostings', fn(Builder $q) => $q->where('moderation', 'false'))
            ->orWhereHas('moderatedOffices', fn(Builder $q) => $q->where(
                fn(Builder $q1) => $q1->whereJsonContains('peculiarities', 'Repair service')
                    ->orWhereJsonContains('peculiarities', 'Cryptoexchanger')
            )));
    }

    public function scopePossiblySeller(Builder $query)
    {
        return $query->where(fn(Builder $q) => $q
            ->whereHas('ads')
            ->orWhereHas('hostings')
            ->orWhereHas('offices', fn(Builder $q) => $q->where(
                fn(Builder $q1) => $q1->whereJsonContains('peculiarities', 'Repair service')
                    ->orWhereJsonContains('peculiarities', 'Cryptoexchanger')
            )));
    }

    public function externalMappings()
    {
        return $this->morphMany(\App\Models\ExternalSourcesMapping::class, 'ratable');
    }

    public function ratingsHistory()
    {
        return $this->hasManyThrough(\App\Models\ExternalRating::class, \App\Models\ExternalSourcesMapping::class, 'ratable_id', 'mapping_id', 'id', 'id')
            ->where('ratable_type', self::class);
    }

    public function getExternalRatings(): \Illuminate\Support\Collection
    {
        $result = collect();

        $directMappings = $this->externalMappings()->with('latestRating')->get();

        foreach ($directMappings as $mapping) {
            if (!$mapping->latestRating) continue;

            $result->put($mapping->rating_source->value, [
                'source_name'    => $mapping->rating_source->name(),
                'logo'           => $mapping->rating_source->logo(),
                'rating'         => (float) $mapping->latestRating->rating,
                'reviews_count'  => (int) $mapping->latestRating->reviews_count,
            ]);
        }

        $offices = $this->offices()->with('externalMappings.latestRating')->get();
        $aggregatedOffices = [];

        foreach ($offices as $office) {
            foreach ($office->externalMappings as $mapping) {
                if (!$mapping->latestRating) continue;

                $sourceKey = $mapping->rating_source->value;

                if (!isset($aggregatedOffices[$sourceKey])) {
                    $aggregatedOffices[$sourceKey] = [
                        'source_name'         => $mapping->rating_source->name(),
                        'logo'                => $mapping->rating_source->logo(),
                        'total_rating_sum'    => 0,
                        'total_reviews_count' => 0,
                        'offices_counted'     => 0,
                    ];
                }

                $aggregatedOffices[$sourceKey]['total_rating_sum'] += (float) $mapping->latestRating->rating;
                $aggregatedOffices[$sourceKey]['total_reviews_count'] += (int) $mapping->latestRating->reviews_count;
                $aggregatedOffices[$sourceKey]['offices_counted']++;
            }
        }

        foreach ($aggregatedOffices as $sourceKey => $item) {
            $result->put($sourceKey, [
                'source_name'    => $item['source_name'],
                'logo'           => $item['logo'],
                'rating'         => $item['offices_counted'] > 0
                    ? round($item['total_rating_sum'] / $item['offices_counted'], 2)
                    : 0,
                'reviews_count'  => $item['total_reviews_count'],
            ]);
        }

        return $result;
    }
}
