<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksPermissions;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnnouncementController extends Controller implements HasMiddleware
{
    use ChecksPermissions;

    /** @var array<string, string> */
    public const CATEGORIES = [
        'administration' => 'Administration',
        'academics' => 'Academics',
        'student affairs' => 'Student affairs',
    ];

    public static function middleware(): array
    {
        return self::permissions([
            'announcements.view' => ['index'],
            'announcements.create' => ['create', 'store'],
            'announcements.update' => ['edit', 'update'],
            'announcements.delete' => ['destroy'],
        ]);
    }

    /** The list now lives in the Information Hub (Announcements tab). */
    public function index(): RedirectResponse
    {
        return redirect()->route('information.index', ['tab' => 'announcements']);
    }

    public function create(): View
    {
        return view('announcements.form', ['announcement' => null, 'categories' => self::CATEGORIES]);
    }

    public function store(Request $request): RedirectResponse
    {
        Announcement::create($request->validate($this->rules()) + ['created_by' => $request->user()->id]);

        return redirect()->route('information.index', ['tab' => 'announcements'])->with('status', 'Announcement published.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('announcements.form', ['announcement' => $announcement, 'categories' => self::CATEGORIES]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($request->validate($this->rules()));

        return redirect()->route('information.index', ['tab' => 'announcements'])->with('status', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('information.index', ['tab' => 'announcements'])->with('status', 'Announcement deleted.');
    }

    /** @return array<string, mixed> */
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:2000'],
            'category' => ['required', Rule::in(array_keys(self::CATEGORIES))],
        ];
    }
}
