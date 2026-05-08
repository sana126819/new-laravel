<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
     // Tells Laravel: this Model belongs to "contact" table
    // Without this Laravel guesses correctly anyway
    // But writing it makes it clear and easy to find
    // protected = only this class and Laravel's parent Model can read it
    // not public = strangers cant change database table name
    // not private = Laravel's parent Model needs to read it too
    protected $table = 'contact';
    
    // Security whitelist
    // Only these columns can receive data from outside
    // Prevents hackers sending unexpected columns
    // fillable = columns that are allowed to be FILLED with data
    protected $fillable = [
        'name',        
        'email',  
        'country',        
        'suggestion',     
        'admin_id'       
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
    const CREATED_AT = 'submitted_time';
    // This tells Laravel: updated_at column does not exist
    // null = nothing, ignore this completely
    const UPDATED_AT = null;
}
