<?php

namespace Modules\Course\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Course\app\Enums\LessonStatusEnum;

// use Modules\Course\Database\Factories\LessonFactory;

class Lesson extends Model
{
    use softDeletes;

    protected $fillable = [
        'season_id',
        'title',
        'slug',
        'description',
        'video',
        'is_free',
        'status',
        'position',
        'video_hls'
    ];

    protected $casts = [
        'status' => LessonStatusEnum::class,
    ];


    public function season()
    {
        return $this->belongsTo(Season::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
