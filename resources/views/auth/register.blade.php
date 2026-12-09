@extends('layouts.app')

@section('title', __('messages.register'))

@section('content')
<div style="text-align: center; padding: 40px 0;">
    <h1>@lang('messages.register')</h1>
    <form method="POST" action="{{ route('register.store', ['locale' => $locale]) }}" style="max-width: 420px; margin: 24px auto; text-align: left;">
        @csrf
        <div style="margin-bottom: 16px;">
            <label for="name">@lang('messages.name')</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" style="width: 100%; padding: 10px;">
            @error('name') <p role="alert">{{ $message }}</p> @enderror
        </div>
        <div style="margin-bottom: 16px;">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" style="width: 100%; padding: 10px;">
            @error('email') <p role="alert">{{ $message }}</p> @enderror
        </div>
        <div style="margin-bottom: 16px;">
            <label for="password">@lang('messages.password')</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" style="width: 100%; padding: 10px;">
            @error('password') <p role="alert">{{ $message }}</p> @enderror
        </div>
        <div style="margin-bottom: 16px;">
            <label for="password_confirmation">@lang('messages.confirm_password')</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" style="width: 100%; padding: 10px;">
        </div>
        <button type="submit" class="btn">@lang('messages.register')</button>
    </form>
</div>
@endsection