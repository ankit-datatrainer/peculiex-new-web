@extends('admin.layouts.app')

@section('title', 'Your profile')
@section('subtitle', $user->email.' · '.$user->role_label)

@section('content')
<form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data"
      class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
  @csrf @method('PUT')

  <div class="space-y-5">
    <div class="panel p-5 sm:p-6">
      <h2 class="panel-title mb-5">Details</h2>

      <div class="grid gap-4 sm:grid-cols-2">
        <div>
          <label for="name" class="label">Full name <span class="text-brand-400">*</span></label>
          <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="input">
          @error('name')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div>
          <label for="email" class="label">Email <span class="text-brand-400">*</span></label>
          <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="input">
          @error('email')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="sm:col-span-2">
          <label for="title" class="label">Job title</label>
          <input id="title" name="title" type="text" value="{{ old('title', $user->title) }}" class="input">
        </div>

        <div class="sm:col-span-2">
          <label for="bio" class="label">Author bio</label>
          <textarea id="bio" name="bio" rows="3" class="input !min-h-0"
                    placeholder="Shown alongside your posts">{{ old('bio', $user->bio) }}</textarea>
        </div>
      </div>
    </div>

    <div class="panel p-5 sm:p-6">
      <h2 class="panel-title mb-1">Change password</h2>
      <p class="mb-5 text-[12.5px] text-ink-500">Leave empty to keep your current password.</p>

      <div class="grid gap-4 sm:grid-cols-2">
        <div>
          <label for="password" class="label">New password</label>
          <input id="password" name="password" type="password" autocomplete="new-password" class="input"
                 placeholder="Minimum 8 characters">
          @error('password')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div>
          <label for="password_confirmation" class="label">Confirm new password</label>
          <input id="password_confirmation" name="password_confirmation" type="password"
                 autocomplete="new-password" class="input">
        </div>
      </div>
    </div>
  </div>

  <div class="space-y-5">
    <div class="panel p-5 xl:sticky xl:top-[76px]">
      <h2 class="panel-title mb-4">Avatar</h2>

      <div class="mb-4 flex justify-center">
        <span class="grid h-24 w-24 place-items-center overflow-hidden rounded-full bg-linear-to-br from-brand-500 to-orange-500 font-display text-[28px] font-black text-white">
          @if($user->avatar_url)
            <img id="avatar-preview" src="{{ $user->avatar_url }}" alt="" class="h-full w-full object-cover">
          @else
            <img id="avatar-preview" src="" alt="" class="hidden h-full w-full object-cover">
            <span>{{ $user->initials }}</span>
          @endif
        </span>
      </div>

      <input id="avatar" name="avatar" type="file" accept="image/*" data-image-input="#avatar-preview"
             class="input !py-2.5 file:mr-3 file:rounded-full file:border-0 file:bg-white/8 file:px-3 file:py-1.5 file:text-[12.5px] file:font-semibold file:text-ink-200">
      @error('avatar')<span class="field-error">{{ $message }}</span>@enderror

      <div class="mt-5 space-y-2 border-t border-white/8 pt-4 text-[12.5px]">
        <div class="flex justify-between gap-3">
          <span class="text-ink-600">Role</span>
          <span class="font-semibold text-ink-200">{{ $user->role_label }}</span>
        </div>
        <div class="flex justify-between gap-3">
          <span class="text-ink-600">Last login</span>
          <span class="text-ink-300">{{ $user->last_login_at?->diffForHumans() ?? '—' }}</span>
        </div>
        <div class="flex justify-between gap-3">
          <span class="text-ink-600">Member since</span>
          <span class="text-ink-300">{{ $user->created_at->format('M Y') }}</span>
        </div>
      </div>

      <button type="submit" class="btn-primary mt-5 w-full">
        <span class="material-symbols-outlined text-[18px]">save</span> Save profile
      </button>
    </div>
  </div>
</form>
@endsection
