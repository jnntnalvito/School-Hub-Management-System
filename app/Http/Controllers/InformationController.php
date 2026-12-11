<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\SchoolEvent;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

/**
 * "Information Hub": announcements and events on one page, switched with tabs.
 * Creating / editing still happens in AnnouncementController and EventController.
 */
class InformationController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [new Middleware('can:announcements.view')];
    }

    public function index(Request $request): View
    {
        $tab = $request->query('tab') === 'events' ? 'events' : 'announcements';

        return view('information.index', [
            'tab' => $tab,
            // Separate page names so each tab paginates on its own.
            'announcements' => Announcement::query()
                ->latest('published_at')
                ->paginate(8, ['*'], 'announcements_page')
                ->withQueryString(),
            'events' => SchoolEvent::query()
                ->orderBy('starts_at', 'desc')
                ->paginate(8, ['*'], 'events_page')
                ->withQueryString(),
        ]);
    }
}
