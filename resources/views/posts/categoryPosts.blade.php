@extends('layout')

@section('meta-title', 'Categoría: ' . $category->name . ' | ' . ($profile['name'] ?? 'Esteban Valles'))
@section('meta-description', 'Artículos publicados en la categoría ' . $category->name . '.')

@section('content')
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Portafolio</a>
                <span>/</span>
                <a href="{{ route('blog.index') }}">Blog</a>
                <span>/</span>
                <span>{{ $category->name }}</span>
            </nav>
            <h1 class="section-title">{{ $category->name }}</h1>
            <p class="section-desc">Artículos filtrados por la categoría {{ $category->name }}.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if(isset($categories) && $categories->count() > 0)
                <div class="category-bar" aria-label="Filtrar por categoría">
                    <a href="{{ route('blog.index') }}" class="category-chip">Todas</a>
                    @foreach($categories as $cat)
                        <a href="{{ route('category.show', $cat) }}" class="category-chip {{ $cat->id === $category->id ? 'is-active' : '' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if($posts->count() > 0)
                <div class="posts-grid">
                    @foreach($posts as $post)
                        @include('partials.post-card', ['post' => $post])
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <p>No hay publicaciones en esta categoría todavía.</p>
                    <div style="margin-top: 1rem;">
                        <a href="{{ route('blog.index') }}" class="btn btn-secondary btn-sm">Ver todas las categorías</a>
                    </div>
                </div>
            @endif

            @if($posts->hasPages())
                <div class="pagination-wrap">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
