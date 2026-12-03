<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Registration;
use App\Models\Tournament;
use App\Models\User;
use App\Notifications\AnnouncementPublishedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function create(Request $request): View
    {
        $tournaments = Tournament::where('organizer_id', $request->user()->id)->orderBy('title')->get();

        return view('organizer.announcements.form', ['announcement' => new Announcement(), 'tournaments' => $tournaments]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $tournament = Tournament::where('organizer_id', $request->user()->id)->findOrFail($data['tournament_id']);
        $published = $data['publication_status'] === 'published';

        DB::transaction(function () use ($request, $tournament, $data, $published): void {
            $announcement = Announcement::create([
                'tournament_id' => $tournament->id,
                'organizer_id' => $request->user()->id,
                'title' => $data['title'],
                'content' => $data['content'],
                'published_at' => $published ? now() : null,
            ]);

            if ($published) $this->notifyRelevantCaptains($announcement);
        });

        return redirect()->route('organizer.announcements')->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Request $request, Announcement $announcement): View
    {
        $announcement = $this->ownedAnnouncement($request, $announcement);
        $tournaments = Tournament::where('organizer_id', $request->user()->id)->orderBy('title')->get();

        return view('organizer.announcements.form', compact('announcement', 'tournaments'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcementId = $announcement->id;
        $data = $this->validatedData($request);
        $tournament = Tournament::where('organizer_id', $request->user()->id)->findOrFail($data['tournament_id']);
        $shouldPublish = $data['publication_status'] === 'published';

        DB::transaction(function () use ($request, $announcementId, $tournament, $data, $shouldPublish): void {
            $announcement = Announcement::whereKey($announcementId)->lockForUpdate()->firstOrFail();
            $this->ownedAnnouncement($request, $announcement);
            $wasPublished = $announcement->isPublished();

            $announcement->fill([
                'tournament_id' => $tournament->id,
                'title' => $data['title'],
                'content' => $data['content'],
                'published_at' => $shouldPublish ? ($announcement->published_at ?? now()) : null,
            ])->save();

            if ($shouldPublish && ! $wasPublished) $this->notifyRelevantCaptains($announcement);
        });

        return redirect()->route('organizer.announcements')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->ownedAnnouncement($request, $announcement)->delete();

        return redirect()->route('organizer.announcements')->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'tournament_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string', 'max:20000'],
            'publication_status' => ['required', 'in:draft,published'],
        ]);
    }

    private function ownedAnnouncement(Request $request, Announcement $announcement): Announcement
    {
        abort_unless((int) $announcement->organizer_id === (int) $request->user()->id, 404);

        return $announcement;
    }

    private function notifyRelevantCaptains(Announcement $announcement): void
    {
        $captainIds = Registration::where('tournament_id', $announcement->tournament_id)
            ->whereIn('status', [Registration::STATUS_UNPAID, Registration::STATUS_PENDING, Registration::STATUS_VERIFIED])
            ->whereHas('team', fn ($query) => $query->whereNotNull('captain_id'))
            ->with('team:id,captain_id')
            ->get()
            ->pluck('team.captain_id')
            ->filter()
            ->unique();

        $announcement->loadMissing('tournament');
        User::whereIn('id', $captainIds)->get()->each(fn (User $captain) => $captain->notify(new AnnouncementPublishedNotification($announcement)));
    }
}
