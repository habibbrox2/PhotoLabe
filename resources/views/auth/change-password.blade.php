@extends('layouts.app')

@section('title', 'Change Password')
@section('content')
<section class="bg-surface-50/70 py-12 lg:py-14 min-h-[70vh]">
    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="eyebrow">Account</span>
        <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-gray-900">Change Password</h1>
        <p class="mt-2 text-gray-500">Choose a strong password you do not use anywhere else.</p>

        <x-flash class="mt-6" />

        <div class="surface-card p-8 mt-6">
            <form method="POST" action="{{ route('password.change.update') }}">
                @csrf
                @method('PUT')

                <div class="space-y-5">
                    <div>
                        <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-1.5">Current Password</label>
                        <input id="current_password" type="password" name="current_password" required autocomplete="current-password"
                            class="form-control-modern {{ $errors->has('current_password') ? '!border-red-300' : '' }}">
                        @error('current_password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">New Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            class="form-control-modern {{ $errors->has('password') ? '!border-red-300' : '' }}">
                        @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">Confirm New Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                            class="form-control-modern">
                    </div>
                </div>

                <div class="mt-7 pt-6 border-t border-surface-200 flex flex-wrap items-center gap-4">
                    <button type="submit" class="btn btn-primary">Change Password</button>
                    <a href="{{ route('profile') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Back to profile</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
