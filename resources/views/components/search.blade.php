@extends('layouts.blog')

@section('content')
<div class="search-header mb-5">
    <h1 class="search-title">Search Results</h1>
    <p class="search-query">Showing results for: <strong>"{{ $query }}"</strong></p>
    <div class="search-stats">
        <span class="badge bg-primary">{{ $posts->total() }} Results Found</span>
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
            <i class="fa-solid fa-search fa-3x text-muted"></i>
        </div>
        <h3 class="empty-title">No results found</h3>
        <p class="empty-text text-muted">
            No posts found matching "{{ $query }}". Try different keywords.
        </p>
        <div class="search-suggestions mt-4">
            <h5>Search suggestions:</h5>
            <ul class="list-inline">
                @foreach(App\Models\Category::all() as $category)
                    <li class="list-inline-item">
                        <a href="{{ route('blog.category', $category->slug) }}" class="badge bg-secondary">
                            {{ $category->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <a href="{{ route('blog.index') }}" class="btn btn-primary mt-3">
            <i class="fa-solid fa-arrow-left me-2"></i>Back to Home
        </a>
    </div>
@endif

@push('styles')
<style>
.search-header {
    text-align: center;
    padding: 40px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 10px;
    margin-bottom: 40px;
}

.search-title {
    font-size: 2rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 10px;
}

.search-query {
    font-size: 1.1rem;
    color: #666;
    margin-bottom: 20px;
}

.search-stats {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.search-suggestions ul {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
}

.search-suggestions .badge {
    font-size: 0.9rem;
    padding: 8px 12px;
    border-radius: 20px;
    transition: transform 0.2s;
}

.search-suggestions .badge:hover {
    transform: translateY(-2px);
    text-decoration: none;
}

/* Dark mode styles */
.dark-mode .search-header {
    background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
}

.dark-mode .search-title {
    color: white;
}

.dark-mode .search-query {
    color: #cbd5e0;
}

.dark-mode .search-suggestions .badge {
    background: #4a5568;
}
</style>
@endpush
@endsection
