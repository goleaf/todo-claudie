<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            // Get user's data
            $notes = Note::where('user_id', $user->id)
                ->with(['category', 'tags'])
                ->active()
                ->latest()
                ->take(10)
                ->get();
            
            $pinnedNotes = Note::where('user_id', $user->id)
                ->pinned()
                ->active()
                ->with(['category', 'tags'])
                ->latest()
                ->take(5)
                ->get();
            
            $favoriteNotes = Note::where('user_id', $user->id)
                ->favorite()
                ->active()
                ->with(['category', 'tags'])
                ->latest()
                ->take(5)
                ->get();
            
            $categories = Category::where('user_id', $user->id)
                ->withCount('notes')
                ->latest()
                ->get();
            
            $tags = Tag::where('user_id', $user->id)
                ->withCount('notes')
                ->latest()
                ->get();
            
            // Statistics
            $stats = [
                'total_notes' => Note::where('user_id', $user->id)->active()->count(),
                'pinned_notes' => Note::where('user_id', $user->id)->pinned()->active()->count(),
                'favorite_notes' => Note::where('user_id', $user->id)->favorite()->active()->count(),
                'archived_notes' => Note::where('user_id', $user->id)->archived()->count(),
                'total_categories' => Category::where('user_id', $user->id)->count(),
                'total_tags' => Tag::where('user_id', $user->id)->count(),
            ];
            
            return view('home', compact('notes', 'pinnedNotes', 'favoriteNotes', 'categories', 'tags', 'stats'));
        }
        
        return view('welcome');
    }
}

