<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\User;
use App\Notifications\ContactMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function show()
    {
        $page = Page::systemKey(Page::SYSTEM_CONTACT)->where('status', 'published')->first();
        return view('frontend.contact', compact('page'));
    }

    public function store(Request $request)
    {
        $thanks = back()->with('success', 'Your message has been sent successfully! We will get back to you soon.');

        // Honeypot + time-trap reject silently, so bots think the form worked.
        if (filled($request->input('website'))
            || ! \App\Support\FormTimeTrap::passes($request->input(\App\Support\FormTimeTrap::FIELD))) {
            return $thanks;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'files' => 'nullable|array|max:5',
            'files.*' => 'file|mimes:jpg,jpeg,png,webp,tiff,zip,psd|max:10240',
        ]);

        // Persist the message so staff can review it in the admin inbox
        $message = ContactMessage::create(Arr::except($validated, 'files'));

        // Free-trial / reference images live on the private disk, never in public/
        if ($request->hasFile('files')) {
            $directory = 'private/contact/' . $message->id;
            $attachments = [];

            foreach ($request->file('files') as $file) {
                $storedName = Str::random(40) . '.' . strtolower($file->getClientOriginalExtension());
                $file->storeAs($directory, $storedName, 'local');

                $attachments[] = [
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $directory . '/' . $storedName,
                    'file_size' => $file->getSize(),
                ];
            }

            $message->update(['files' => $attachments]);
        }

        // Notify staff about the new contact message
        Notification::send(
            User::staff()->get(),
            new ContactMessageNotification($message)
        );

        return $thanks;
    }
}
