<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin';
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'post'
    ];

    protected $hidden = ['password'];

    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    // one admin has many posts
    public function posts()
    {
        return $this->hasMany(Post::class, 'admin_id');
        // admin_id = column in posts table that links to admin
    }

    // one admin has many videos
    public function videos()
    {
        return $this->hasMany(Video::class, 'admin_id');
        // admin_id = column in videos table that links to admin
    }
}