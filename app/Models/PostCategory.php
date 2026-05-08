<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PostCategory extends Model
{
    // junction table connecting posts and categories
    protected $table = 'post_categories';
    
    protected $fillable = [
        'post_id',
        'category_id'
    ];

    // no timestamps at all on this table
    public $timestamps = false;
    const UPDATED_AT = null;
    const CREATED_AT = null;
}