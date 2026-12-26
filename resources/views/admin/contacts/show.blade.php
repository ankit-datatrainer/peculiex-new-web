@extends('admin.layouts.app')

@section('title', $contact->name)
@section('subtitle', 'Received '.$contact->created_at->format('M j, Y \a\t g:ia'))

@section('actions')
  <a href="mailto:{{ $contact->email }}?subject=Re:%20Your%20enquiry%20with%20{{ urlencode(setting('site_name', 'Rank Metric Media')) }}"
     class="btn-primary btn-sm sm:!px-5 sm:!py-2.5 sm:!text-[13.5px]">
    <span class="material-symbols-outlined text-[18px]">reply</span>
    <span class="hidden sm:inline">Reply</span>
  </a>
@endsection

@section('content')
<div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">

  <div class="space-y-5">
    <div class="panel p-5 sm:p-6" data-anim-in>
      <h2 class="panel-title mb-5">Enquiry</h2>

      <dl class="grid gap-4 sm:grid-cols-2">
        @foreach([
          ['Name', $contact->name, null],
          ['Email', $contact->email, 'mailto:'.$contact->email],
          ['Phone', $contact->phone ?: '—', $contact->phone ? 'tel:'.$contact->phone : null],
          ['Company', $contact->company ?: '—', null],
          ['Service', $contact->service ?: '—', null],
          ['Budget', $contact->budget ?: '—', null],
        ] as [$label, $value, $href])
          <div>
            <dt class="text-[13.5px] font-semibold text-ink-500">{{ $label }}</dt>
            <dd class="mt-1 text-[14.5px] text-white">
              @if($href)
                <a href="{{ $href }}" class="text-brand-300 hover:text-brand-200">{{ $value }}</a>
              @else
                {{ $value }}
              @endif
            </dd>
          </div>
        @endforeach
      </dl>

      @if($contact->message)
        <div class="mt-6 border-t border-white/8 pt-5">
          <dt class="mb-2 text-[13.5px] font-semibold text-ink-500">Message</dt>
          <p class="whitespace-pre-line text-[14.5px] leading-relaxed text-ink-200">{{ $contact->message }}</p>
        </div>
      @endif
    </div>
  </div>

  <div class="space-y-5">
    <div class="panel p-5" data-anim-in>
      <h2 class="panel-title mb-4">Manage</h2>

      <form method="POST" action="{{ route('admin.contacts.update', $contact) }}" class="space-y-4">
        @csrf @method('PATCH')

        <div>
          <label for="status" class="label">Status</label>
          <select id="status" name="status" class="input">
            @foreach(['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'] as $value => $label)
              <option value="{{ $value }}" @selected($contact->status === $value)>{{ $label }}</option>
            @endforeach
          </select>
        </div>

        <button type="submit" class="btn-primary w-full">
          <span class="material-symbols-outlined text-[18px]">save</span> Update status
        </button>
      </form>

      <div class="mt-5 space-y-2 border-t border-white/8 pt-4 text-[12.5px]">
        <div class="flex justify-between gap-3">
          <span class="text-ink-600">Received</span>
          <span class="text-ink-300">{{ $contact->created_at->format('M j, Y g:ia') }}</span>
        </div>
        @if($contact->ip_address)
          <div class="flex justify-between gap-3">
            <span class="text-ink-600">IP address</span>
            <span class="font-mono text-ink-300">{{ $contact->ip_address }}</span>
          </div>
        @endif
        @if($contact->source)
          <div class="flex justify-between gap-3">
            <span class="shrink-0 text-ink-600">Source</span>
            <span class="truncate text-right text-ink-300" title="{{ $contact->source }}">{{ $contact->source }}</span>
          </div>
        @endif
      </div>
    </div>

    <div class="flex flex-col gap-2">
      <a href="{{ route('admin.contacts.index') }}" class="btn-ghost w-full">Back to inbox</a>
      <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}"
            data-confirm="Delete this lead permanently?">
        @csrf @method('DELETE')
        <button class="btn-danger w-full">
          <span class="material-symbols-outlined text-[17px]">delete</span> Delete lead
        </button>
      </form>
    </div>
  </div>
</div>
@endsection
