@extends('layouts.blog')

@section('content')
<div class="category-header mb-5">
    <h1 class="category-title">{{ $category->name }}</h1>
    <p class="category-description">{{ $category->description }}</p>
    <div class="category-stats">
        <span class="badge bg-primary">{{ $posts->total() }} Posts</span>
    </div>
</div>

@if($posts->count() > 0)
    <div class="blog-grid">
        @foreach($posts as $post)
            <a href="{{ route('blog.show', $post->slug) }}" class="blog-card">
                <img src="{{ $post->thumbnail_image_url }}"
                     alt="{{ $post->title }}"
                     class="card-image" />

                <div class="card-content">
                    <div class="card-meta">
                        <span class="category">{{ strtoupper($post->category->name) }} - {{ $post->formatted_date }}</span>
                        <span class="read-time">{{ $post->read_time }}</span>
                    </div>

                    <h3 class="card-title">{{ Str::limit($post->title, 60) }}</h3>

                    <p class="card-excerpt">
                        {{ $post->excerpt }}
                    </p>
                </div>
            </a>
        @endforeach
    </div>

    <div class="pagination mt-5">
        <div class="pagination-left">
            <button class="nav-button" {{ $posts->onFirstPage() ? 'disabled' : '' }}>
                <i class="fa-solid fa-caret-left"></i>
            </button>
        </div>

        <div class="pagination-center">
            @foreach($posts->getUrlRange(1, min(4, $posts->lastPage())) as $page => $url)
                <button class="page-button {{ $posts->currentPage() == $page ? 'active' : '' }}">
                    {{ $page }}
                </button>
            @endforeach
        </div>

        <div class="pagination-right">
            <button class="nav-button" {{ $posts->hasMorePages() ? '' : 'disabled' }}>
                <i class="fa-solid fa-caret-right"></i>
            </button>
        </div>
    </div>
@else
    <div class="empty-state text-center py-5">
        <div class="empty-icon mb-4">
            <i class="fa-solid fa-folder-open fa-3x text-muted"></i>
        </div>
        <h3 class="empty-title">No posts found in this category</h3>
        <p class="empty-text text-muted">
            There are no published posts in the "{{ $category->name }}" category yet.
        </p>
        <a href="{{ route('blog.index') }}" class="btn btn-primary mt-3">
            <i class="fa-solid fa-arrow-left me-2"></i>Back to Home
        </a>
    </div>
@endif

<div class="category-features mt-5">
    <div class="most-read-post">
        <div class="most-read-main">
            <h2 class="most-read-title">Most Read in {{ $category->name }}</h2>
            <a href="#">
                <p class="see-more">See more
                    <svg width="10" height="10" viewBox="0 0 299 299" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M74.171 0.488964L74.171 30.1186L247.934 30.1186L0.85251 277.2L11.3633 287.637L21.8006 298.148L268.882 51.0668L268.882 224.83L298.512 224.83L298.512 0.488983L74.171 0.488964Z" fill="black"/>
                    </svg>
                </p>
            </a>
        </div>

        @if($mostRead->count() > 0)
            <div class="most-read-grid">
                @foreach($mostRead as $index => $post)
                    <div class="post-card">
                        <div class="post-image">
                            <img src="{{ $post->thumbnail_image_url }}"
                                 alt="{{ $post->title }}" />
                        </div>

                        <div class="post-info">
                            <h2 class="post-number">#{{ $index + 1 }}</h2>
                            <p class="post-title">{{ Str::limit($post->title, 40) }}</p>

                            <div class="post-meta">
                                <span class="category">{{ strtoupper($post->category->name) }}</span>
                                <span class="date">{{ $post->formatted_date }}</span>
                                <span class="read-time">{{ $post->read_time }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
.category-header {
    text-align: center;
    padding: 40px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 10px;
    margin-bottom: 40px;
}

.category-title {
    font-size: 2.5rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 15px;
}

.category-description {
    font-size: 1.1rem;
    color: #666;
    max-width: 600px;
    margin: 0 auto 20px;
}

.category-stats {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.category-stats .badge {
    font-size: 1rem;
    padding: 8px 16px;
    border-radius: 20px;
}

.empty-state {
    padding: 60px 20px;
    background: #f8f9fa;
    border-radius: 10px;
    border: 2px dashed #dee2e6;
}

.empty-icon {
    color: #6c757d;
}

.empty-title {
    font-size: 1.5rem;
    color: #343a40;
    margin-bottom: 10px;
}

.empty-text {
    font-size: 1rem;
    max-width: 500px;
    margin: 0 auto;
}

.category-features {
    background: #f8f9fa;
    padding: 30px;
    border-radius: 10px;
}

/* Dark mode styles */
.dark-mode .category-header {
    background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
}

.dark-mode .category-title {
    color: white;
}

.dark-mode .category-description {
    color: #cbd5e0;
}

.dark-mode .empty-state {
    background: #2d3748;
    border-color: #4a5568;
}

.dark-mode .empty-title {
    color: #e2e8f0;
}

.dark-mode .empty-text {
    color: #a0aec0;
}

.dark-mode .category-features {
    background: #2d3748;
}
</style>
@endpush
@endsection
