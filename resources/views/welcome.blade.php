@extends('layout')

@section('meta-title', 'Blog Técnico | ' . ($profile['name'] ?? 'Esteban Valles'))
@section('meta-description', 'Artículos técnicos sobre Laravel, backend, Docker, Linux, frontend e IoT.')

@section('content')
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Portafolio</a>
                <span>/</span>
                <span>Blog Técnico</span>
            </nav>
            <h1 class="section-title">Blog Técnico &amp; Notas de Ingeniería</h1>
            <p class="section-desc">
                Artículos prácticos sobre arquitectura web, optimización en producción, Linux, Docker e IoT.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if(isset($categories) && $categories->count() > 0)
                <div class="category-bar" aria-label="Filtrar por categoría">
                    <a href="{{ route('blog.index') }}" class="category-chip is-active">Todas</a>
                    @foreach($categories as $category)
                        <a href="{{ route('category.show', $category) }}" class="category-chip">
                            {{ $category->name }}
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
                    <p>No hay publicaciones disponibles en este momento.</p>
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
