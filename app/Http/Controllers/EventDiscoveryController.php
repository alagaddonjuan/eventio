<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Carbon\Carbon;

class EventDiscoveryController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with(['affiliateProgram', 'tickets'])
            ->where('is_suspended', false)
            ->where('tracking_access_token', 'not like', 'stg-%')
            ->where('event_date', '>=', Carbon::now())
            ->orderByDesc('is_featured')
            ->orderBy('event_date', 'asc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('venue_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $events = $query->paginate(12)->withQueryString();
        $categories = Event::CATEGORIES;

        return view('discovery.index', compact('events', 'categories'));
    }
}
