@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="max-w-4xl mx-auto">
        <article>
            <h1 class="text-3xl font-bold mb-4">{{ $post->title }}</h1>
            <div class="prose max-w-none">
                {!! nl2br(e($post->content)) !!}
            </div>
        </article>
        
        <a href="{{ route('posts.index') }}" class="inline-block mt-8 text-blue-600 hover:underline">
            &larr; Retour au blog
        </a>
    </div>
@endsection