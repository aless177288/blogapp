<article class="post-card">
    @if($post->photos->count() > 0)
        <a href="{{ route('posts.show', $post) }}" class="post-card-media" aria-label="{{ $post->title }}">
            <img src="{{ $post->photos->first()->url }}" alt="{{ $post->title }}" loading="lazy">
        </a>
    @endif

    <div class="post-card-body">
        <div class="post-meta">
            @if(optional($post->category)->name)
                <a href="{{ $post->category && $post->category->id ? route('category.show', $post->category) : route('blog.index') }}" class="post-cat-badge">
                    {{ $post->category->name }}
                </a>
            @endif
            <span>
                {{ $post->published_at ? $post->published_at->format('d M, Y') : '' }}
                &middot; {{ $post->reading_time }} min
            </span>
        </div>

        <h3 class="post-card-title">
            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
        </h3>

        <p class="post-card-excerpt">{{ $post->excerpt }}</p>

        <div class="post-card-footer">
            <a href="{{ route('posts.show', $post) }}" class="post-read-link">
                Leer artículo <i class="fa-solid fa-arrow-right"></i>
            </a>

            @if($post->tags->count() > 0)
                <div class="post-tags">
                    @foreach($post->tags->take(3) as $tag)
                        <span class="post-tag">#{{ $tag->name }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</article>
