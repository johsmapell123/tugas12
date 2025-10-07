<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'author',
        'body',
    ];

    protected $with = [
        'author',
        'categories'
    ];

    public function author():BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function categories():BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_post');
    }


    #scope
    protected function filter(Builder $query): void
    {
        $query->when(request('search'), function($query, $search){
            $query->where(function($query) use ($search){
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('body', 'like', "%{$search}%");
            });
        });

        $query->when(request('category'), function($query, $category){
            $query->whereHas('categories', function($query) use ($category){
                $query->where('slug', $category);
            });
        });

        $query->when(request('author'), function($query, $author){
            $query->whereHas('author', function($query) use ($author){
                $query->where('username', $author);
            });
        });
    }
}
