<?php
// This file's address in the project
// Like a folder path so Laravel can find it
namespace App\Models;

// Importing Laravel's Model
// Same as "import pandas" in Python
// Gives us all database powers without writing them ourselves
use Illuminate\Database\Eloquent\Model;

// Post class inherits everything from Laravel's Model
// Parent (Model) = knows SELECT, INSERT, DELETE, UPDATE
// Child (Post) = just says which table and which columns
class Post extends Model
{
    // Tells Laravel: this Model belongs to "posts" table
    // Without this Laravel guesses correctly anyway
    // But writing it makes it clear and easy to find
    // protected = only this class and Laravel's parent Model can read it
    // not public = strangers cant change database table name
    // not private = Laravel's parent Model needs to read it too
    protected $table = 'posts';
    
    // Security whitelist
    // Only these columns can receive data from outside
    // Prevents hackers sending unexpected columns
    // fillable = columns that are allowed to be FILLED with data
    protected $fillable = [
        'title',        
        'description',  
        'image',        
        'admin_id',     
        'category', 
        'thumbnail',    
        'type',      
    ];
    
    // YOUR posts table has created_at but NO updated_at
    // Laravel by default looks for BOTH
    // false = stop looking for updated_at, my table doesnt have it
    // public because Laravel's core code reads this from outside
    // if protected Laravel cannot read it and breaks
    public $timestamps = false;

    // BUT you said you have created_at
    // This line tells Laravel exactly which column is your timestamp
    // So Laravel reads created_at correctly when sorting by date
    const CREATED_AT = 'created_at';
    
    // This tells Laravel: updated_at column does not exist
    // null = nothing, ignore this completely
    const UPDATED_AT = null;


      // This is called a "scope"
    // Automatically filters only real blog posts
    // Every time you call Post::all()
    // It will only return type="post" rows
    // Videos stored in posts table get ignored automatically
    protected static function booted()
    {
        static::addGlobalScope('posts_only', function($query) {
            $query->where('type', 'post');
        });
    }
     // post belongs to one admin
    // admin_id in posts table links to id in admin table
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}