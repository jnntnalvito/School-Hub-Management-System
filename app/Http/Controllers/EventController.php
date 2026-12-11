<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksPermissions;
use App\Models\SchoolEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller implements HasMiddleware
{
    use ChecksPermissions;

    /** @var array<string, string> */
    public const CATEGORIES = [
        'academics' => 'Academics',
        'teachers' => 'Teachers',
        'community' => 'Community',
    ];

    public static function middleware(): array
    {
        return self::permissions([
            'events.view' => ['index'],
            'events.create' => ['create', 'store'],
            'events.update' => ['edit', 'update'],
            'events.delete' => ['destroy'],
        ]);
    }

    /** The list now lives in the Information Hub (Events tab). */
    public function index(): RedirectResponse
    {
        return redirect()->route('information.index', ['tab' => 'events']);
    }

    public function create(): View
    {
        return view('events.form', ['event' => null, 'categories' => self::CATEGORIES]);
    }

    public function store(Request $request): RedirectResponse
    {
        SchoolEvent::create($request->validate($this->rules()) + ['created_by' => $request->user()->id]);

        return redirect()->route('information.index', ['tab' => 'events'])->with('status', 'Event created.');
    }

    public function edit(SchoolEvent $event): View
    {
        return view('events.form', ['event' => $event, 'categories' => self::CATEGORIES]);
    }

    public function update(Request $request, SchoolEvent $event): RedirectResponse
    {
        $event->update($request->validate($this->rules()));

        return redirect()->route('information.index', ['tab' => 'events'])->with('status', 'Event updated.');
    }

    public function destroy(SchoolEvent $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('information.index', ['tab' => 'events'])->with('status', 'Event deleted.');
    }

    /** @return array<string, mixed> */
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(self::CATEGORIES))],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
        ];
    }
}
