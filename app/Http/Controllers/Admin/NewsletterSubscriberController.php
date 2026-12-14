<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Http\Request;

class NewsletterSubscriberController extends Controller
{
    public function index()
    {
        $subscribers = NewsletterSubscriber::latest()->paginate(20);

        return view('admin.newsletter-subscribers.index', compact('subscribers'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'boolean'],
        ]);

        $subscriber = NewsletterSubscriber::findOrFail($id);

        $subscriber->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Subscriber status updated successfully.');
    }

    public function destroy($id)
    {
        $subscriber = NewsletterSubscriber::findOrFail($id);

        $subscriber->delete();

        return back()->with('success', 'Subscriber deleted successfully.');
    }

    public function export()
    {
        $fileName = 'newsletter-subscribers-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {

            $handle = fopen('php://output', 'w');

            // Excel UTF-8 support
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'SL',
                'Email Address',
                'Status',
                'Subscribed Date',
            ]);

            NewsletterSubscriber::orderBy('id')->chunk(500, function ($subscribers) use ($handle) {
                static $sl = 1;

                foreach ($subscribers as $subscriber) {
                    fputcsv($handle, [
                        $sl++,
                        $subscriber->email,
                        $subscriber->status ? 'Active' : 'Inactive',
                        $subscriber->created_at?->format('d M Y'),
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
