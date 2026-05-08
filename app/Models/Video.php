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
class Video extends Model
{
    // Tells Laravel: this Model belongs to "posts" table
    // Without this Laravel guesses correctly anyway
    // But writing it makes it clear and easy to find
    // protected = only this class and Laravel's parent Model can read it
    // not public = strangers cant change database table name
    // not private = Laravel's parent Model needs to read it too
    protected $table = 'videos';
    
    // Security whitelist
    // Only these columns can receive data from outside
    // Prevents hackers sending unexpected columns
    protected $fillable = [
        'title',        
        'description',  
        'video_url', 
        'thumbnail',      
        'admin_id',     
        'category',     
        'type'          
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
}