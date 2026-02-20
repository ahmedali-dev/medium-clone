<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use function Illuminate\Support\minutes;
class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        "title",
        'slug',
        'content',
        'category_id',
        'user_id',
        "published_at"
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function imageUrl()
    {
        return Storage::url($this->image);
    }

    public function readTime($wordPerMinutes = 60)
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = ceil($wordCount / $wordPerMinutes);

        return max(1, $minutes);
    }

    public function category()
    {
        return $this->belongsTo(Categories::class);
    }

    public function claps()
    {
        return $this->hasMany(Claps::class);
    }
}
