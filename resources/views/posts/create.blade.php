@extends('layouts.app')

@section('title', __('messages.create_post'))

@section('content')
<div style="max-width: 720px; margin: 0 auto;">
    <p class="eyebrow">@lang('messages.from_the_community')</p>
    <h1>@lang('messages.create_post')</h1>
    
    <form method="POST" action="{{ route('posts.store', ['locale' => $locale]) }}" style="margin-top: 30px;">
        @csrf
        
        <div style="margin-bottom: 20px;">
            <label for="title" style="display: block; margin-bottom: 8px; font-weight: 500;">@lang('messages.post_title')</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" maxlength="255" required
                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px;">
            @error('title') <p role="alert">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label for="content" style="display: block; margin-bottom: 8px; font-weight: 500;">@lang('messages.post_content')</label>
            <textarea id="content" name="content" rows="10" required
                      style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px; font-family: monospace;">{{ old('content') }}</textarea>
            @error('content') <p role="alert">{{ $message }}</p> @enderror
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn">@lang('messages.publish_post')</button>
            <a href="{{ route('posts.index', ['locale' => $locale]) }}" class="btn btn-secondary" style="text-decoration: none;">@lang('messages.cancel')</a>
        </div>
    </form>
</div>
@endsection