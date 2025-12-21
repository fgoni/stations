<div class="content-container">
    <div class="content flex-grow">
        @foreach($posts as $post)
            <x-image :url="$post->url" :title="$post->title" :description="$post->description ?? null" />
        @endforeach
    </div>
</div>
@endsection 