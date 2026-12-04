<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventApiController extends Controller
{
    /**
     * List public upcoming events with filtering, sorting, and pagination.
     */
    public function index(Request $request)
    {
        $query = Event::query()
            ->with([
                'host:id,name',
                'affiliateProgram',
                'tickets' => fn ($q) => $q->withCount('guests')->orderBy('price', 'asc'),
            ])
            ->withCount('guests')
            ->where('is_suspended', false);

        if (!$request->boolean('include_past')) {
            $query->where('event_date', '>=', Carbon::now());
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('venue_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $category = strtolower(trim((string) $request->input('category')));
            if ($category === 'other') {
                $query->where(function ($q) {
                    $q->whereRaw('LOWER(category) = ?', ['other'])
                        ->orWhereNull('category')
                        ->orWhere('category', '');
                });
            } else {
                $query->whereRaw('LOWER(category) = ?', [$category]);
            }
        }

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        if ($request->boolean('trending')) {
            $query->where('page_views', '>=', Event::TRENDING_VIEW_THRESHOLD);
        }

        if ($request->filled('type')) {
            $type = strtolower(trim((string) $request->input('type')));
            if ($type === 'free') {
                $query->where(function ($q) {
                    $q->whereDoesntHave('tickets')
                        ->orWhereHas('tickets', function ($ticketQuery) {
                            $ticketQuery->where('type', 'free')->orWhere('price', '<=', 0);
                        });
                });
            } elseif ($type === 'paid') {
                $query->whereHas('tickets', function ($ticketQuery) {
                    $ticketQuery->where('type', 'paid')->where('price', '>', 0);
                });
            }
        }

        $sort = $request->input('sort', $request->boolean('trending') ? 'trending' : 'upcoming');
        match ($sort) {
            'featured' => $query->orderByDesc('is_featured')->orderBy('event_date', 'asc'),
            'trending' => $query->orderByDesc('page_views')->orderBy('event_date', 'asc'),
            'newest' => $query->orderByDesc('created_at'),
            default => $query->orderBy('event_date', 'asc'),
        };

        $perPage = min(max((int) $request->input('per_page', 12), 1), 50);
        $events = $query->paginate($perPage)->withQueryString();

        return EventResource::collection($events)->additional([
            'status' => 'success',
        ]);
    }

    /**
     * Return active and available event categories.
     */
    public function categories(): JsonResponse
    {
        $baseQuery = Event::query()
            ->where('is_suspended', false)
            ->where('event_date', '>=', Carbon::now());

        $active = (clone $baseQuery)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->values();

        $hasUncategorized = (clone $baseQuery)
            ->where(function ($q) {
                $q->whereNull('category')->orWhere('category', '');
            })
            ->exists();

        if ($hasUncategorized && !$active->contains('Other')) {
            $active = $active->push('Other')->sort()->values();
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'active' => $active,
                'all' => Event::CATEGORIES,
            ],
        ]);
    }

    /**
     * Show a single public event by tracking_access_token or numeric ID.
     */
    public function show(Request $request, string $token)
    {
        $query = Event::query()
            ->with([
                'host:id,name',
                'affiliateProgram',
                'tickets' => fn ($q) => $q->withCount('guests')->orderBy('price', 'asc'),
                'customQuestions',
            ])
            ->withCount('guests')
            ->where('is_suspended', false);

        if (ctype_digit($token)) {
            $query->where(function ($q) use ($token) {
                $q->where('tracking_access_token', $token)
                    ->orWhere('id', (int) $token);
            });
        } else {
            $query->where('tracking_access_token', $token);
        }

        $event = $query->first();

        if (!$event) {
            return response()->json([
                'status' => 'error',
                'message' => 'Event not found.',
            ], 404);
        }

        if (!$request->boolean('no_track')) {
            $event->increment('page_views');
        }

        return (new EventResource($event))->additional([
            'status' => 'success',
        ]);
    }
}
