@extends('admin.layouts.app')

@section('title', 'Subscribers')
@section('subtitle', number_format($total).' active subscribers')

@section('actions')
  <a href="{{ route('admin.subscribers.export') }}" class="btn-ghost btn-sm">
    <span class="material-symbols-outlined text-[17px]">download</span>
    <span class="hidden sm:inline">Export CSV</span>
  </a>
@endsection

@section('content')
<div class="panel" data-anim-in>
  <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/8 px-5 py-4">
    <h2 class="panel-title">Newsletter list</h2>
    <form method="GET" class="relative">
      <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-ink-600">search</span>
      <input type="search" name="q" value="{{ request('q') }}" placeholder="Search email…"
             class="input !w-[220px] !py-2 !pl-9 !text-[13px]">
    </form>
  </div>

  @if($subscribers->isEmpty())
    <div class="px-6 py-16 text-center">
      <span class="material-symbols-outlined mb-2 text-[38px] text-ink-700">mail</span>
      <p class="font-display text-[17px] font-bold text-white">No subscribers yet</p>
      <p class="mt-1 text-[13.5px] text-ink-500">Sign-ups from the blog newsletter form appear here.</p>
    </div>
  @else
    <div class="table-wrap">
      <table class="tbl">
        <thead>
          <tr>
            <th>Email</th>
            <th>Name</th>
            <th>Status</th>
            <th>Source</th>
            <th>Subscribed</th>
            <th class="text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($subscribers as $subscriber)
            <tr>
              <td class="font-semibold text-white">{{ $subscriber->email }}</td>
              <td class="text-[13px] text-ink-400">{{ $subscriber->name ?: '—' }}</td>
              <td>
                @if($subscriber->is_active)
                  <span class="badge-green">Active</span>
                @else
                  <span class="badge-slate">Unsubscribed</span>
                @endif
              </td>
              <td class="text-[13px] text-ink-500">{{ $subscriber->source ?: '—' }}</td>
              <td class="whitespace-nowrap text-[13px] text-ink-500">{{ $subscriber->created_at->format('M j, Y') }}</td>
              <td>
                <div class="flex justify-end">
                  <form method="POST" action="{{ route('admin.subscribers.destroy', $subscriber) }}"
                        data-confirm="Remove {{ $subscriber->email }} from the list?">
                    @csrf @method('DELETE')
                    <button class="grid h-8 w-8 place-items-center rounded-lg text-ink-400 transition hover:bg-red-500/12 hover:text-red-300" title="Remove">
                      <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @if($subscribers->hasPages())
      <div class="border-t border-white/8 px-5 py-4">{{ $subscribers->links('admin.partials.pagination') }}</div>
    @endif
  @endif
</div>
@endsection
