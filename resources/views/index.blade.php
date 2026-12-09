@extends('layouts.app')

@section('title', __('messages.home'))

@section('content')
<div class="container">
    <section class="hero">
        <p class="eyebrow">@lang('messages.blog_label')</p>
        <h1>@lang('messages.welcome')</h1>
        <p class="hero-description">@lang('messages.home_description')</p>
        <div class="btn-group">
            @auth
                <a href="{{ route('posts.create', ['locale' => $locale]) }}" class="btn">@lang('messages.create_post')</a>
            @else
                <a href="{{ route('login', ['locale' => $locale]) }}" class="btn">@lang('messages.create_post')</a>
            @endauth
            <a href="{{ route('posts.index', ['locale' => $locale]) }}" class="btn btn-secondary">@lang('messages.latest_posts')</a>
        </div>
    </section>

    <section class="latest-section">
        <div class="section-heading">
            <div>
                <p class="eyebrow">@lang('messages.from_the_community')</p>
                <h2>@lang('messages.latest_posts')</h2>
            </div>
            <a href="{{ route('posts.index', ['locale' => $locale]) }}" class="text-link">@lang('messages.view_all_posts')</a>
        </div>

        @if ($posts->isNotEmpty())
            <div class="post-grid">
                @foreach ($posts as $post)
                    <article class="post-card">
                        <p class="post-meta">{{ $post->user->name }} · {{ $post->created_at->format('M j, Y') }}</p>
                        <h3><a href="{{ route('posts.show', ['locale' => $locale, 'post' => $post]) }}">{{ $post->title }}</a></h3>
                        <p>{{ \Illuminate\Support\Str::limit($post->content, 180) }}</p>
                    </article>
                @endforeach
            </div>
        @else
            <div class="post-empty">
                <h3>@lang('messages.no_posts_yet')</h3>
                <p>@lang('messages.no_posts_description')</p>
            </div>
        @endif
    </section>
</div>
@endsection