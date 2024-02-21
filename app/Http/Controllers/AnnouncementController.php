<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnnouncementRequest;
use App\Models\Announcement;
use App\Models\Subject;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session as FacadesSession;

class AnnouncementController extends Controller
{
    public function index(Subject $subject)
    {
        $this->authorize('access', $subject);
        $announcement = $subject->announcements;
        return view('subjects.announcements', compact('subject', 'announcement'));
    }

    public function create(Subject $subject)
    {
        $this->authorize('access', $subject);
        return view('announcements.create', ['subject' => $subject]);
    }

    public function store(Subject $subject, StoreAnnouncementRequest $request)
    {
        // $this->authorize('access', $subject);
        // Create the announcement
        Log::debug('Store method called', $request->all());
        $subject->announcements()->create($request->validated());
        // Redirect back to the subject's page with a success message
        return redirect()->route('subjects.announcements.index', ['subject' => $subject->id])
            ->with('success', 'Announcement created successfully.');
    }

    public function edit(Announcement $announcement)
    {
        $this->authorize('access', $announcement);
        $subject = $announcement->subject;
        return view('announcements.edit', compact('announcement', 'subject'));
    }

    public function update(StoreAnnouncementRequest $request, Announcement $announcement)
    {
        $this->authorize('access', $announcement);

        $announcement->update($request->validated());

        // Assuming the subject is related to the announcement and you want to redirect back to the subject's page
        return redirect()->route('subjects.announcements.index', ['subject' => $announcement->subject])
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement)
    {
        $this->authorize('access', $announcement);
        $subject = $announcement->subject;
        $announcement->delete();
        session()->flash('success', 'Announcement deleted successfully.');
        return redirect()->route('subjects.announcements.index', ['subject' => $subject]);
    }
}
