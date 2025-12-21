@props(['url', 'title' => null, 'description' => null, 'width' => null, 'height' => null])

<div class="group image-container rounded-lg shadow-lg overflow-hidden transform transition-transform hover:scale-[1.02]">
    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">
        <img 
            src="{{ $url }}" 
            alt="{{ $title ?? 'Post image' }}" 
            class="w-full h-full object-cover relative z-0"
            loading="lazy"
            decoding="async"
            @if($width) width="{{ $width }}" @endif
            @if($height) height="{{ $height }}" @endif
        >
    </a>
    <button
        class="bookmark-btn"
        onclick="BookmarkManager.toggleBookmark({{ json_encode(['url' => $url, 'title' => $title, 'description' => $description, 'width' => $width, 'height' => $height]) }}, this)"
        data-url="{{ $url }}"
        title="Bookmark station"
    >
        <i class="fas fa-star"></i>
    </button>
    @if($title)
        <div class="post-title-overlay absolute inset-x-0 bottom-0 bg-black bg-opacity-50 text-white p-2">
            {{ $title }}
        </div>
    @endif
</div> 