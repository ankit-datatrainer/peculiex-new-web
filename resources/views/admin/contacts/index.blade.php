@extends('admin.layouts.app')

@section('title', 'Leads')
@section('subtitle', $counts['new'].' unread of '.$counts['all'].' total')

@section('actions')
  <a href="{{ route('admin.contacts.export') }}" class="btn-ghost btn-sm">
    <span class="material-symbols-outlined text-[17px]">download</span>
    <span class="hidden sm:inline">Export CSV</span>
  </a>
@endsection

@section('content')
<div class="panel" data-anim-in>

  <div class="flex flex-wrap items-center gap-3 border-b border-white/8 px-5 py-4">
    <div class="flex flex-wrap gap-1.5">
      @foreach(['' => 'All', 'new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'] as $status => $label)
        <a href="{{ route('admin.contacts.index', array_filter(['status' => $status])) }}"
           class="rounded-full px-3.5 py-1.5 text-[12.5px] font-semibold transition
                  {{ request('status', '') === $status ? 'bg-white/10 text-white' : 'text-ink-400 hover:bg-white/5 hover:text-white' }}">
          {{ $label }}
          <span class="ml-1 text-[12.5px] text-ink-600">{{ $counts[$status ?: 'all'] }}</span>
        </a>
      @endforeach
    </div>

    <form method="GET" class="relative ml-auto">
      @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
      <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-ink-600">search</span>
      <input type="search" name="q" value="{{ request('q') }}" placeholder="Search leads…"
             class="input !w-[220px] !py-2 !pl-9 !text-[13px]">
    </form>
  </div>

  @if($contacts->isEmpty())
    <div class="px-6 py-16 text-center">
      <span class="material-symbols-outlined mb-2 text-[38px] text-ink-700">inbox</span>
      <p class="font-display text-[17px] font-bold text-white">No enquiries yet</p>
      <p class="mt-1 text-[13.5px] text-ink-500">Submissions from the contact form land here.</p>
    </div>
  @else
    <div class="table-wrap">
      <table class="tbl">
        <thead>
          <tr>
            <th>Contact</th>
            <th>Interest</th>
            <th>Budget</th>
            <th>Status</th>
            <th>Received</th>
            <th class="text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($contacts as $contact)
            <tr class="{{ $contact->status === 'new' ? 'bg-brand-500/[0.04]' : '' }}">
              <td>
                <div class="flex items-center gap-3">
                  <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white/6 text-[12.5px] font-bold text-ink-300">
                    {{ strtoupper(substr($contact->name, 0, 2)) }}
                  </span>
                  <span class="min-w-0">
                    <a href="{{ route('admin.contacts.show', $contact) }}"
                       class="block truncate text-[14px] font-semibold text-white hover:text-brand-300">{{ $contact->name }}</a>
                    <span class="block truncate text-[12.5px] text-ink-600">
                      {{ $contact->email }}@if($contact->company) · {{ $contact->company }}@endif
                    </span>
                  </span>
                </div>
              </td>
              <td class="text-[13px]">{{ $contact->service ?: '—' }}</td>
              <td class="text-[13px] text-ink-400">{{ $contact->budget ?: '—' }}</td>
              <td>
                @php
                  $badge = match($contact->status) {
                      'new' => 'badge-violet',
                      'read' => 'badge-slate',
                      'replied' => 'badge-green',
                      default => 'badge-amber',
                  };
                @endphp
                <span class="{{ $badge }}">{{ $contact->status }}</span>
              </td>
              <td class="whitespace-nowrap text-[13px] text-ink-500">{{ $contact->created_at->diffForHumans(short: true) }}</td>
              <td>
                <div class="flex items-center justify-end gap-1">
                  <a href="mailto:{{ $contact->email }}"
                     class="grid h-8 w-8 place-items-center rounded-lg text-ink-400 transition hover:bg-white/8 hover:text-white" title="Reply by email">
                    <span class="material-symbols-outlined text-[18px]">reply</span>
                  </a>
                  <a href="{{ route('admin.contacts.show', $contact) }}"
                     class="grid h-8 w-8 place-items-center rounded-lg text-ink-400 transition hover:bg-white/8 hover:text-white" title="Open">
                    <span class="material-symbols-outlined text-[18px]">open_in_full</span>
                  </a>
                  <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}"
                        data-confirm="Delete this lead from {{ $contact->name }}?">
                    @csrf @method('DELETE')
                    <button class="grid h-8 w-8 place-items-center rounded-lg text-ink-400 transition hover:bg-red-500/12 hover:text-red-300" title="Delete">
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

    @if($contacts->hasPages())
      <div class="border-t border-white/8 px-5 py-4">{{ $contacts->links('admin.partials.pagination') }}</div>
    @endif
  @endif
</div>
@endsection
