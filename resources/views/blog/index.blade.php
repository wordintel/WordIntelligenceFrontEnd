@extends('layouts.blog')

@section('content')

@if($posts->isEmpty() && !$featuredPost)
    {{-- Only show the no post alert when there are absolutely no posts --}}
    <div class="no-post-alert" style="background: #fff3cd; border: 1px solid #ffeeba; color: #856404; padding: 20px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
        <i class="fa-solid fa-calendar-xmark" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
        <h3 style="margin: 0;">There are no posts available.</h3>
        <p style="margin: 5px 0 0;">Please check back later for new content.</p>
        <a href="{{ route('blog.index') }}" style="display: inline-block; margin-top: 10px; color: #856404; font-weight: bold;">View All Recent Posts</a>
    </div>
@else
    {{-- Show featured post only if it exists --}}
    <div class="feature-wrapper">
      @if($featuredPost)
        <div class="feature-card">
          <div class="text-section">
            <span class="tag">Today's dose</span>
            <span class="date">{{ $featuredPost->created_at->format('l, jS F Y') }}</span>

            <h2 class="title">{{ $featuredPost->title }}</h2>

            <p class="description">
              {{ Str::limit(strip_tags($featuredPost->description), 200) }}
            </p>

            <button class="read-more">
              <a href="{{ route('blog.show', $featuredPost->slug) }}">Continue Reading →</a>
            </button>
          </div>

          <div class="image-section">
            @if($featuredPost?->photo->count() > 0)
              <img src="{{ Storage::url($featuredPost->photo->path) }}" alt="{{ $featuredPost->title }}" />
            @else
              <img src="{{ asset('listing/blog1.jpg') }}" alt="Default Image" />
            @endif
          </div>
        </div>
      @endif
    </div>

    {{-- Show date-specific no post alert only if searching by date and no posts found --}}
    @if(isset($noPostsFound) && $noPostsFound && request('date'))
        <div class="no-post-alert" style="background: #fff3cd; border: 1px solid #ffeeba; color: #856404; padding: 20px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
            <i class="fa-solid fa-calendar-xmark" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
            <h3 style="margin: 0;">There is no post for <strong>{{ request('date') }}</strong>.</h3>
            <p style="margin: 5px 0 0;">But don't worry! You can read these posts from other days below.</p>
            <a href="{{ route('blog.index') }}" style="display: inline-block; margin-top: 10px; color: #856404; font-weight: bold;">View All Recent Posts</a>
        </div>
    @endif

    {{-- Show regular posts grid if there are posts --}}
    @if(!$posts->isEmpty())
    <div class="blog-grid">
      @foreach($posts as $post)
        <a href="{{ route('blog.show', $post->slug) }}" class="blog-card">
          @if($post?->photo?->count() > 0)
            <img src="{{ Storage::url($post->photo->path) }}"
                 alt="{{ $post->title }}"
                 class="card-image" />
          @else
            <img src="{{ asset('listing/blog1.jpg') }}"
                 alt="{{ $post->title }}"
                 class="card-image" />
          @endif

          <div class="card-content">
            <div class="card-meta">
              <span class="category">{{ strtoupper($post->category->name) }} - {{ $post->created_at->format('M d, Y') }}</span>
              <span class="read-time">{{ ceil(str_word_count(strip_tags($post->description)) / 200) }} MIN READ</span>
            </div>

            <h3 class="card-title">{{ Str::limit($post->title, 60) }}</h3>

            <p class="card-excerpt">
              {{ Str::limit(strip_tags($post->description), 120) }}
            </p>
          </div>
        </a>
      @endforeach
    </div>

    {{-- Pagination --}}
    <div class="pagination">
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
    @endif
@endif

{{-- Show categories, most read, and gallery sections only if there are posts --}}
@if(!$posts->isEmpty() || $featuredPost)
<div class="most-read">
  <div class="most-read-main">
    <h2 class="most-read-title">Categories</h2>
    <a href="#">
      <p class="see-more">See more
        <svg width="10" height="10" viewBox="0 0 299 299" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M74.171 0.488964L74.171 30.1186L247.934 30.1186L0.85251 277.2L11.3633 287.637L21.8006 298.148L268.882 51.0668L268.882 224.83L298.512 224.83L298.512 0.488983L74.171 0.488964Z" fill="black"/>
        </svg>
      </p>
    </a>
  </div>

  <div class="category-grid">
    @foreach($categories as $category)
      <div class="category-card">
        <img src="{{ asset('images/category-' . strtolower($category->name) . '.jpg') }}"
             alt="{{ $category->name }}"
             class="category-image" />

        <div class="category-content">
          <div class="category-meta">
            <span class="new-post">NEW POST</span>
            <span class="category">{{ $category->listings_count }} Posts</span>
          </div>
          <h3 class="category-title">{{ $category->name }}</h3>
        </div>
      </div>
    @endforeach
  </div>
</div>

<div class="posts-grid">
  <div class="most-read-main">
    <h2 class="most-read-title">Most Read</h2>
    <a href="#">
      <p class="see-more">See more
        <svg width="10" height="10" viewBox="0 0 299 299" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M74.171 0.488964L74.171 30.1186L247.934 30.1186L0.85251 277.2L11.3633 287.637L21.8006 298.148L268.882 51.0668L268.882 224.83L298.512 224.83L298.512 0.488983L74.171 0.488964Z" fill="black"/>
        </svg>
      </p>
    </a>
  </div>

  <div class="most-read-grid">
    @foreach($mostRead as $index => $post)
      <div class="post-card">
        <div class="post-image">
           @if($post?->photo?->count() > 0)
            <img src="{{ Storage::url($post->photo->path) }}"
                 alt="{{ $post->title }}"
                 class="card-image" />
          @else
            <img src="{{ asset('listing/blog1.jpg') }}"
                 alt="{{ $post->title }}"
                 class="card-image" />
          @endif
        </div>

        <div class="post-info">
          <h2 class="post-number">#{{ $index + 1 }}</h2>
          <p class="post-title">{{ Str::limit($post->title, 40) }}</p>

          <div class="post-meta">
            <span class="category">{{ strtoupper($post->category->name) }}</span>
            <span class="date">{{ $post->created_at->format('M d, Y') }}</span>
            <span class="read-time">{{ ceil(str_word_count(strip_tags($post->description)) / 200) }} MIN READ</span>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>

<div class="mobile-gallery">
  <div class="most-read-main">
    <h2 class="most-read-title">Gallery</h2>
    <a href="#">
      <p class="see-more">See more
        <svg width="10" height="10" viewBox="0 0 299 299" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M74.171 0.488964L74.171 30.1186L247.934 30.1186L0.85251 277.2L11.3633 287.637L21.8006 298.148L268.882 51.0668L268.882 224.83L298.512 224.83L298.512 0.488983L74.171 0.488964Z" fill="black"/>
        </svg>
      </p>
    </a>
  </div>

  <div class="gallery-grid-mobile">
    @for($i = 1; $i <= 6; $i++)
      <div class="thumb">
        <img src="{{ asset('images/gallery-' . $i . '.jpg') }}" alt="Gallery Image {{ $i }}">
      </div>
    @endfor
  </div>
</div>
@endif

@endsection
