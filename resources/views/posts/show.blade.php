@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article class="post-card">
        <p class="post-meta">{{ $post->user->name }} · {{ $post->created_at->format('M j, Y') }}</p>
        <h1>{{ $post->title }}</h1>
        <p style="white-space: pre-wrap; line-height: 1.8;">{{ $post->content }}</p>
        <div style="margin-top: 24px;">
            <a href="{{ route('posts.index', ['locale' => $locale]) }}" class="text-link">@lang('messages.back_to_posts')</a>
        </div>
    </article>
@endsection
