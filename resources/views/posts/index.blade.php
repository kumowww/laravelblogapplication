@extends('layouts.app')

@section('title', __('messages.posts'))

@section('content')
<div>
    <div class="section-heading">
        <div>
            <p class="eyebrow">@lang('messages.from_the_community')</p>
            <h1>@lang('messages.latest_posts')</h1>
        </div>
        @auth
            <a href="{{ route('posts.create', ['locale' => $locale]) }}" class="btn">@lang('messages.create_post')</a>
        @else
            <a href="{{ route('login', ['locale' => $locale]) }}" class="btn">@lang('messages.create_post')</a>
        @endauth
    </div>

    @if ($posts->isNotEmpty())
        <div class="post-grid">
            @foreach ($posts as $post)
                <article class="post-card">
                    <p class="post-meta">{{ $post->user->name }} · {{ $post->created_at->format('M j, Y') }}</p>
                    <h2><a href="{{ route('posts.show', ['locale' => $locale, 'post' => $post]) }}">{{ $post->title }}</a></h2>
                    <p>{{ \Illuminate\Support\Str::limit($post->content, 240) }}</p>
                </article>
            @endforeach
        </div>
        <div style="margin-top: 24px;">{{ $posts->links() }}</div>
    @else
        <div class="post-empty">
            <h2>@lang('messages.no_posts_yet')</h2>
            <p>@lang('messages.no_posts_description')</p>
        </div>
    @endif
</div>
@endsection