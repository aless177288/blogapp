<div class="gallery-grid" aria-label="Galería del artículo">
    @foreach($post->photos as $photo)
        <div class="gallery-item">
            <img src="{{ url($photo->url) }}" alt="Imagen {{ $loop->iteration }} de {{ $post->title }}" loading="lazy">
        </div>
    @endforeach
</div>
