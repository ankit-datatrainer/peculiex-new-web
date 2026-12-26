@extends('admin.layouts.app')

@section('title', $user->exists ? 'Edit team member' : 'Add team member')
@section('subtitle', $user->exists ? $user->email : 'Give someone access to the admin panel')

@section('content')
<form method="POST"
      action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
      class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
  @csrf
  @if($user->exists) @method('PUT') @endif

  <div class="space-y-5">
    <div class="panel p-5 sm:p-6">
      <h2 class="panel-title mb-5">Account</h2>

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

        <div>
          <label for="password" class="label">
            Password @unless($user->exists)<span class="text-brand-400">*</span>@endunless
          </label>
          <input id="password" name="password" type="password" autocomplete="new-password" class="input"
                 @required(! $user->exists)
                 placeholder="{{ $user->exists ? 'Leave empty to keep current' : 'Minimum 8 characters' }}">
          @error('password')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div>
          <label for="password_confirmation" class="label">Confirm password</label>
          <input id="password_confirmation" name="password_confirmation" type="password"
                 autocomplete="new-password" class="input" @required(! $user->exists)>
        </div>

        <div>
          <label for="title" class="label">Job title</label>
          <input id="title" name="title" type="text" value="{{ old('title', $user->title) }}" class="input"
                 placeholder="Head of Growth">
        </div>

        <div>
          <label for="role" class="label">Role <span class="text-brand-400">*</span></label>
          <select id="role" name="role" class="input">
            @foreach(['editor' => 'Editor', 'admin' => 'Admin', 'super_admin' => 'Super admin'] as $value => $label)
              <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
            @endforeach
          </select>
          @error('role')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="sm:col-span-2">
          <label for="bio" class="label">Author bio</label>
          <textarea id="bio" name="bio" rows="3" class="input !min-h-0"
                    placeholder="Appears on the posts this person writes">{{ old('bio', $user->bio) }}</textarea>
        </div>
      </div>
    </div>
  </div>

  <div class="space-y-5">
    <div class="panel p-5 xl:sticky xl:top-[76px]">
      <h2 class="panel-title mb-4">Access</h2>

      <label class="flex cursor-pointer items-center gap-3 select-none">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" class="switch-input sr-only"
               @checked(old('is_active', $user->is_active ?? true))>
        <span class="switch"></span>
        <span class="min-w-0">
          <span class="block text-[13.5px] font-semibold text-ink-100">Account is active</span>
          <span class="block text-[12px] text-ink-500">Disabled accounts cannot sign in.</span>
        </span>
      </label>

      <div class="mt-5 flex flex-col gap-2 border-t border-white/8 pt-4">
        <button type="submit" class="btn-primary w-full">
          <span class="material-symbols-outlined text-[18px]">save</span>
          {{ $user->exists ? 'Save changes' : 'Create account' }}
        </button>
        <a href="{{ route('admin.users.index') }}" class="btn-ghost w-full">Cancel</a>
      </div>
    </div>
  </div>
</form>
@endsection
