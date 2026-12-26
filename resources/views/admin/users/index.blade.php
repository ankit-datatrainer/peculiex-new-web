@extends('admin.layouts.app')

@section('title', 'Team')
@section('subtitle', $users->count().' '.\Illuminate\Support\Str::plural('account', $users->count()).' with panel access')

@section('actions')
  <a href="{{ route('admin.users.create') }}" class="btn-primary btn-sm sm:!px-5 sm:!py-2.5 sm:!text-[13.5px]">
    <span class="material-symbols-outlined text-[18px]">person_add</span>
    <span class="hidden sm:inline">Add member</span>
  </a>
@endsection

@section('content')
<div class="panel" data-anim-in>
  <div class="table-wrap">
    <table class="tbl">
      <thead>
        <tr>
          <th>Member</th>
          <th>Role</th>
          <th class="text-right">Posts</th>
          <th>Status</th>
          <th>Last login</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $member)
          <tr>
            <td>
              <div class="flex items-center gap-3">
                <span class="grid h-9 w-9 shrink-0 place-items-center overflow-hidden rounded-full bg-linear-to-br from-brand-500 to-orange-500 text-[12.5px] font-bold text-white">
                  @if($member->avatar_url)
                    <img src="{{ $member->avatar_url }}" alt="" class="h-full w-full object-cover">
                  @else
                    {{ $member->initials }}
                  @endif
                </span>
                <span class="min-w-0">
                  <span class="block truncate text-[14px] font-semibold text-white">{{ $member->name }}</span>
                  <span class="block truncate text-[12.5px] text-ink-600">{{ $member->email }}</span>
                </span>
              </div>
            </td>
            <td>
              @if($member->isSuperAdmin())
                <span class="badge-violet">Super admin</span>
              @elseif($member->role === 'admin')
                <span class="badge-green">Admin</span>
              @else
                <span class="badge-slate">Editor</span>
              @endif
            </td>
            <td class="text-right font-semibold tabular-nums">{{ $member->posts_count }}</td>
            <td>
              @if($member->is_active)
                <span class="badge-green">Active</span>
              @else
                <span class="badge-red">Disabled</span>
              @endif
            </td>
            <td class="whitespace-nowrap text-[13px] text-ink-500">
              {{ $member->last_login_at?->diffForHumans(short: true) ?? 'Never' }}
            </td>
            <td>
              <div class="flex items-center justify-end gap-1">
                <a href="{{ route('admin.users.edit', $member) }}"
                   class="grid h-8 w-8 place-items-center rounded-lg text-ink-400 transition hover:bg-white/8 hover:text-white" title="Edit">
                  <span class="material-symbols-outlined text-[18px]">edit</span>
                </a>
                @if($member->id !== auth()->id())
                  <form method="POST" action="{{ route('admin.users.destroy', $member) }}"
                        data-confirm="Remove {{ $member->name }} from the team?">
                    @csrf @method('DELETE')
                    <button class="grid h-8 w-8 place-items-center rounded-lg text-ink-400 transition hover:bg-red-500/12 hover:text-red-300" title="Remove">
                      <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="panel mt-5 p-5" data-anim-in>
  <h2 class="panel-title mb-3">Role permissions</h2>
  <div class="grid gap-4 sm:grid-cols-3">
    @foreach([
      ['Super admin', 'Full control including team management, settings and SEO.', 'badge-violet'],
      ['Admin', 'Everything except demoting or deleting the last super admin.', 'badge-green'],
      ['Editor', 'Create and manage blog content; no settings or team access.', 'badge-slate'],
    ] as [$role, $desc, $badge])
      <div class="rounded-xl border border-white/8 bg-white/[0.02] p-4">
        <span class="{{ $badge }}">{{ $role }}</span>
        <p class="mt-2.5 text-[12.5px] leading-relaxed text-ink-400">{{ $desc }}</p>
      </div>
    @endforeach
  </div>
</div>
@endsection
