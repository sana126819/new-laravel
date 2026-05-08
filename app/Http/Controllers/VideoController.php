<?php

// ============================================
// FILE: app/Http/Controllers/VideoController.php
// PURPOSE: Handles API operations for VIDEOS (using same posts table)
// ROUTES: routes/api.php (not web.php)
// URL: /api/videos
// ============================================

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;  // Uses the Video model (same 'posts' table, filtered by type='video')

class VideoController extends Controller
{
    // ============================================
    // 1. INDEX - Get ALL videos (API)
    // ============================================
    // URL: GET /api/videos
    // Called when: External app or JavaScript requests videos
    // Returns: JSON array of all videos
    public function index()
    {
        // Video model has global scope that automatically adds WHERE type = 'video'
        return Video::all();
    }
    
    // ============================================
    // 2. STORE - Create NEW video (API)
    // ============================================
    // URL: POST /api/videos
    // Called when: External app sends video data
    // Returns: JSON of created video
    public function store(Request $request)
    {
        // $request->all() expects: title, description, video_url, etc.
        // Type will be set to 'video' automatically by the model? No, you must set it.
        $data = $request->all();
        $data['type'] = 'video';  // ⭐ IMPORTANT: Must set type to 'video'
        
        return Video::create($data);
    }
    
    // ============================================
    // 3. DESTROY - DELETE a video (API)
    // ============================================
    // URL: DELETE /api/videos/{id}
    // Called when: External app sends delete request
    // Returns: JSON confirmation message
    public function destroy($id)
    {
        Video::destroy($id);
        return ['message' => 'video deleted'];
    }
}