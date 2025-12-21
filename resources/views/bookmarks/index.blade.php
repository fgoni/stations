@extends('layouts.app')

@section('content')
    <div class="content-container">
        <div id="bookmarks-container" class="content flex-grow min-h-[300px]">
            <!-- Bookmarks will be loaded here via JavaScript -->
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bookmarks = JSON.parse(localStorage.getItem('bookmarks') || '[]');
            const container = document.getElementById('bookmarks-container');
            
            if (bookmarks.length === 0) {
                container.innerHTML = '<p class="text-white text-center w-full">No bookmarked stations yet.</p>';
                return;
            }

            // Create a document fragment for better performance
            const fragment = document.createDocumentFragment();
            
            // Bookmarks are already in LIFO order from localStorage
            bookmarks.forEach(station => {
                const div = document.createElement('div');
                div.className = 'image-container';
                div.setAttribute('data-url', station.url);
                
                // Create elements instead of using innerHTML for better performance
                const link = document.createElement('a');
                link.href = station.url;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                
                const img = document.createElement('img');
                img.src = station.url;
                img.alt = station.title || 'Bookmarked station';
                img.className = 'w-full h-auto object-cover';
                img.loading = 'lazy';
                img.decoding = 'async';
                img.width = station.width || 800; // Use stored width or default
                img.height = station.height || 600; // Use stored height or default
                
                // Add error handling for images
                img.onerror = function() {
                    this.src = "{{ asset('images/placeholder.jpg') }}"; // Add a placeholder image
                };
                
                const button = document.createElement('button');
                button.className = 'bookmark-btn bookmarked';
                button.onclick = () => toggleBookmark(station, button);
                button.setAttribute('data-url', station.url);
                button.title = 'Remove bookmark';
                button.innerHTML = '<i class="fas fa-star"></i>';
                
                link.appendChild(img);
                div.appendChild(link);
                div.appendChild(button);
                
                // Add title overlay
                if (station.title) {
                    const titleDiv = document.createElement('div');
                    titleDiv.className = 'post-title-overlay absolute bottom-0 left-0 right-0 bg-black bg-opacity-50 text-white p-2';
                    titleDiv.textContent = station.title;
                    div.appendChild(titleDiv);
                }

                // Add description overlay
                if (station.description) {
                    const descriptionDiv = document.createElement('div');
                    descriptionDiv.className = 'post-description-overlay absolute inset-0 bg-black bg-opacity-75 text-white p-4 overflow-auto opacity-0 transition-opacity duration-300 flex items-center justify-center';
                    const p = document.createElement('p');
                    p.className = 'text-center text-sm';
                    p.textContent = station.description;
                    descriptionDiv.appendChild(p);
                    div.appendChild(descriptionDiv);
                }
                
                fragment.appendChild(div);
            });
            
            container.appendChild(fragment);

            // Initialize layout based on saved preference
            const savedLayout = localStorage.getItem('layoutPreference') || 'grid';
            const contentContainer = document.querySelector('.content-container');
            if (savedLayout === 'grid') {
                contentContainer.classList.add('grid-layout');
            } else {
                contentContainer.classList.add('column-layout');
            }
        });
    </script>
@endsection 