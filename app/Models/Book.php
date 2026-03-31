<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year',
        'category_id',
        'stock',
        'cover_image',
        'description'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the loans for the book.
     */
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * Get the reviews for the book.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the users who liked the book.
     */
    public function likers()
    {
        return $this->belongsToMany(User::class, 'likes')->withTimestamps();
    }
}
