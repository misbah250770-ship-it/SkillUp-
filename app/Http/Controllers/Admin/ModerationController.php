<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Discussion;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ModerationController extends Controller
{
    public function index(): View
    {
        $reviews = Review::with(['user', 'course'])->latest()->get();
        $discussions = Discussion::with(['user', 'course'])->whereNull('parent_id')->latest()->get();
        $contacts = Contact::latest()->get();

        return view('admin.moderation', compact('reviews', 'discussions', 'contacts'));
    }

    public function toggleReview(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => !$review->is_approved]);
        return back()->with('success', 'Status ulasan diperbarui.');
    }

    public function destroyReview(Review $review): RedirectResponse
    {
        $review->delete();
        return back()->with('success', 'Ulasan dihapus.');
    }

    public function toggleDiscussion(Discussion $discussion): RedirectResponse
    {
        $discussion->update(['is_hidden' => !$discussion->is_hidden]);
        return back()->with('success', 'Visibilitas diskusi diperbarui.');
    }

    public function resolveDiscussion(Discussion $discussion): RedirectResponse
    {
        $discussion->update(['is_resolved' => !$discussion->is_resolved]);
        return back()->with('success', 'Status selesai diskusi diperbarui.');
    }

    public function destroyDiscussion(Discussion $discussion): RedirectResponse
    {
        $discussion->delete();
        return back()->with('success', 'Diskusi dihapus.');
    }

    public function markContactRead(Contact $contact): RedirectResponse
    {
        $contact->update(['is_read' => true]);
        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    }
}
