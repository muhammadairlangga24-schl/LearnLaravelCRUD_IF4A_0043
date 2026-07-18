@extends('master')
@section('title', $post->title)
@section('body')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <article>
                <h1 class="fw-bold">{{ $post->title }}</h1>
                <div class="text-muted mb-3">{{ $post->publisher ?? 'Redaksi' }} • {{ optional($post->event_date)->format('d M Y') ?? $post->created_at->format('d M Y') }}</div>
                @if($post->image_url)
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="img-fluid mb-4">
                @endif
                <div>{!! nl2br(e($post->content)) !!}</div>
            </article>
        </div>
        <div class="col-lg-4">
            <div class="card p-3">
                <a href="/posts/{{ $post->id }}/edit" class="btn btn-outline-primary mb-2">Edit</a>
                <form action="/posts/{{ $post->id }}" method="POST" onsubmit="return confirm('Hapus berita ini?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop
