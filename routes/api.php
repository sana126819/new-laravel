<?php

// ============================================
// IMPORTING THE ROUTE CLASS
// ============================================
// This imports Laravel's Route facade which gives us methods like:
// Route::get(), Route::post(), Route::put(), Route::delete()
// Without this line, Laravel doesn't know what "Route" means
// use Illuminate\Support\Facades\Route;

// ============================================
// IMPORTING OUR MODELS
// ============================================
// Models are like blueprints for database tables
// Each model represents ONE table in your database
// Without these imports, Laravel doesn't know what Post, Video, etc. mean
// Think of these like "import pandas" in Python or "require" in Node.js
// use App\Models\Post;
// use App\Models\Video;
// use App\Models\Category;
// use App\Models\Contact;

// ============================================
// GET ALL POSTS (READ operation)
// ============================================
// Route::get = listens for HTTP GET requests only
// GET = user is just READING data, not sending anything to save
// '/posts' = the URL endpoint becomes: yourdomain.com/api/posts
// function() = the code that runs when someone visits this URL
// Post::all() = runs SQL: SELECT * FROM posts
// Returns an array of all posts as JSON automatically
// Route::get('/posts', function () {
//     return Post::all();
// });

// ============================================
// GET ONE POST BY ID (READ single item)
// ============================================
// {id} = this is a URL parameter (variable)
// Example: someone visits /api/posts/5
// Laravel automatically extracts the "5" and puts it into $id variable
// Post::find($id) = runs SQL: SELECT * FROM posts WHERE id = 5
// If post exists → returns that post as JSON
// If post doesn't exist → returns null (empty response)
// Route::get('/posts/{id}', function ($id) {
//     return Post::find($id);
// });

// ============================================
// GET ALL VIDEOS (READ operation)
// ============================================
// Same pattern as posts but for videos table
// Returns all videos from database as JSON
// Route::get('/videos', function () {
//     return Video::all();
// });

// ============================================
// GET ONE VIDEO BY ID (READ single item)
// ============================================
// {id} = URL parameter (variable)
// Example: /api/videos/3 → $id = 3
// Video::find($id) = SELECT * FROM videos WHERE id = 3
// Route::get('/videos/{id}', function ($id) {
//     return Video::find($id);
// });

// ============================================
// GET ALL CATEGORIES (READ operation)
// ============================================
// Categories table stores things like: Technology, Sports, Food, etc.
// Category::all() = SELECT * FROM categories
// Returns all categories as JSON
// Route::get('/categories', function () {
//     return Category::all();
// });

// ============================================
// GET ONE CATEGORY BY ID (READ single item)
// ============================================
// {id} = URL parameter (variable)
// Example: /api/categories/2 → $id = 2
// IMPORTANT: This assumes categories table uses column named "id"
// If your table uses "category_id" instead, change to: Category::find($id, 'category_id')
// Route::get('/categories/{id}', function ($id) {
//     return Category::find($id);
// });

// ============================================
// GET ALL CONTACTS (READ for admin panel)
// ============================================
// Contacts table stores messages from contact form
// Useful for admin to see all submitted messages
// Contact::all() = SELECT * FROM contacts
// Route::get('/contacts', function () {
//     return Contact::all();
// });

// ============================================
// CREATE NEW CONTACT MESSAGE (CREATE operation)
// ============================================
// Route::post = listens for HTTP POST requests only
// POST = user is SENDING data to be saved in database
// Example user sends JSON: {"name": "John", "email": "john@test.com", "suggestion": "Great site!"}
// request() = global helper that gets the current HTTP request object
// request()->all() = extracts ALL data user sent as an array
// Contact::create() = runs SQL: INSERT INTO contacts (name, email, suggestion) VALUES (...)
// Returns the newly created contact as JSON
// IMPORTANT: Contact model MUST have $fillable property defining which columns can be saved
// Route::post('/contacts', function () {
//     return Contact::create(request()->all());
// });

// ============================================
// CREATE NEW BLOG POST (CREATE operation)
// ============================================
// Same pattern as /contacts but for posts table
// User sends POST request to /api/posts with JSON like: {"title": "My Post", "body": "Content here"}
// request()->all() gets everything user sent
// Post::create() inserts into posts table
// Returns the newly created post as JSON
// WARNING: Post model MUST have $fillable = ['title', 'body'] or this will fail with MassAssignmentException
// Route::post('/posts', function () {
//     return Post::create(request()->all());
// });

// ============================================
// CREATE NEW VIDEO (CREATE operation)
// ============================================
// Same pattern as posts but for videos table
// User sends POST to /api/videos with JSON: {"title": "My Video", "url": "youtube.com/xxx"}
// Video::create() runs INSERT INTO videos table
// Route::post('/videos', function () {
//     return Video::create(request()->all());
// });

// ============================================
// UPDATE EXISTING POST (UPDATE operation)
// ============================================
// Route::put = listens for HTTP PUT requests (used for full updates)
// {id} = which post to update (example: /api/posts/5)
// Step 1: Find the post in database using $id → SELECT * FROM posts WHERE id = 5
// Step 2: $post->update() takes user's new data from request()->all()
// Step 3: Updates ONLY the fields user sent → runs SQL: UPDATE posts SET title = 'new', body = 'new' WHERE id = 5
// Step 4: Returns the updated post as JSON
// Route::put('/posts/{id}', function ($id) {
//     $post = Post::find($id);
//     $post->update(request()->all());
//     return $post;
// });

// ============================================
// DELETE A POST (DELETE operation)
// ============================================
// Route::delete = listens for HTTP DELETE requests
// Example: user sends DELETE request to /api/posts/5
// Post::destroy($id) = runs SQL: DELETE FROM posts WHERE id = 5
// Returns a JSON message confirming deletion
// No need to find() first — destroy() handles it directly
// Route::delete('/posts/{id}', function ($id) {
//     Post::destroy($id);
//     return ['message' => 'post deleted'];
// });

// ============================================
// DELETE A VIDEO (DELETE operation)
// ============================================
// Same pattern as deleting posts but for videos table
// Example: DELETE /api/videos/3
// Video::destroy($id) = DELETE FROM videos WHERE id = 3
// Route::delete('/videos/{id}', function ($id) {
//     Video::destroy($id);
//     return ['message' => 'video deleted'];
// });

use App\Http\Controllers\VideoController;
use App\Http\Controllers\PostController;

Route::get('/videos', [VideoController::class, 'index']);
Route::post('/videos', [VideoController::class, 'store']);
Route::delete('/videos/{id}', [VideoController::class, 'destroy']);
Route::get('/posts', [PostController::class, 'index']);