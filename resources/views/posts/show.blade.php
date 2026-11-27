@extends('layout')

@section('meta-title', $post->title . ' | ' . ($profile['name'] ?? 'Esteban Valles'))
@section('meta-description', $post->excerpt)

@section('content')
    <div class="article-wrap">
        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="{{ route('home') }}">Portafolio</a>
            <span>/</span>
            <a href="{{ route('blog.index') }}">Blog</a>
            @if($post->category && $post->category->id)
                <span>/</span>
                <a href="{{ route('category.show', $post->category) }}">{{ $post->category->name }}</a>
            @endif
        </nav>

        <article class="article-card">
            @if(optional($post->category)->name)
                <span class="post-cat-badge">{{ $post->category->name }}</span>
            @endif

            <h1 class="article-title">{{ $post->title }}</h1>

            <div class="article-meta-bar">
                <span>
                    <i class="fa-regular fa-calendar"></i>
                    {{ $post->published_at ? $post->published_at->format('d M, Y') : 'Borrador' }}
                </span>
                <span>
                    <i class="fa-regular fa-clock"></i>
                    {{ $post->reading_time }} min de lectura
                </span>
                <span>
                    <i class="fa-regular fa-user"></i>
                    {{ $profile['name'] }}
                </span>
            </div>

            @if($post->photos->count() === 1)
                <figure class="article-hero-figure">
                    <img src="{{ $post->photos->first()->url }}" alt="{{ $post->title }}">
                </figure>
            @elseif($post->photos->count() > 1)
                @include('posts.carousel')
            @endif

            <div class="article-prose">
                {!! $post->body !!}
            </div>

            <footer class="article-footer">
                @if($post->tags->count() > 0)
                    <div class="pill-list">
                        @foreach($post->tags as $tag)
                            <span class="tech-pill">#{{ $tag->name }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="share-group">
                    <a
                        href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}"
                        target="_blank"
                        rel="noopener"
                        class="btn btn-ghost btn-sm"
                        title="Compartir en LinkedIn"
                    >
                        <i class="fa-brands fa-linkedin"></i>
                        LinkedIn
                    </a>
                    <a
                        href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($post->title) }}"
                        target="_blank"
                        rel="noopener"
                        class="btn btn-ghost btn-sm"
                        title="Compartir en X"
                    >
                        <i class="fa-brands fa-x-twitter"></i>
                        X
                    </a>
                    <button type="button" class="btn btn-ghost btn-sm" data-copy="{{ request()->fullUrl() }}">
                        <i class="fa-solid fa-link"></i>
                        <span data-copy-label>Copiar enlace</span>
                    </button>
                </div>
            </footer>
        </article>

        {{-- Tarjeta de autor para conectar el blog con reclutadores --}}
        <aside class="author-cta" aria-label="Sobre el autor">
            <div class="author-cta-left">
                <img src="{{ $profile['avatar'] }}" alt="{{ $profile['name'] }}" class="author-cta-avatar">
                <div>
                    <h3>Escrito por {{ $profile['name'] }}</h3>
                    <p>{{ $profile['role'] }}. {{ $profile['availability'] }}.</p>
                </div>
            </div>
            <div style="display: flex; gap: 0.6rem; flex-wrap: wrap;">
                <a href="{{ route('home') }}#proyectos" class="btn btn-secondary btn-sm">Ver portafolio</a>
                <a href="{{ route('home') }}#contacto" class="btn btn-primary btn-sm">Contactar</a>
            </div>
        </aside>
    </div>
@endsection
