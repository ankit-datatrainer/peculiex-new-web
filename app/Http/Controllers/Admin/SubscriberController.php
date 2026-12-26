<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.subscribers.index', [
            'subscribers' => Subscriber::query()
                ->when($request->filled('q'), fn ($q) => $q->where('email', 'like', '%'.$request->query('q').'%'))
                ->latest()
                ->paginate(25)
                ->withQueryString(),
            'total' => Subscriber::where('is_active', true)->count(),
        ]);
    }

    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return back()->with('success', 'Subscriber removed.');
    }

    public function export(): StreamedResponse
    {
        $filename = 'subscribers-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Email', 'Name', 'Active', 'Source', 'Subscribed at']);

            Subscriber::query()->orderBy('id')->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    fputcsv($out, [$r->email, $r->name, $r->is_active ? 'yes' : 'no', $r->source, $r->created_at]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
