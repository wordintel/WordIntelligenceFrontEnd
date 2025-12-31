@extends('layouts.blog')

@section('content')
<section class="text-content">
  <div class="search-card">
    <div class="search-text">
      <h2 class="search-title">{{ $post->title }}</h2>
      <div class="search-meta">
        <span class="category">{{ strtoupper($post->category->name) }} - {{ $post->created_at->format('M. d, Y') }}</span>
        <span class="read-time">
            {{ ceil(str_word_count(strip_tags($post->description)) / 200) }} MIN READ</span>
      </div>

      <div class="blog-text">
        {!! nl2br(e($post->description)) !!}
      </div>
    </div>
  </div>

  @if($post->photo->count() > 0)
    <div class="download-sec mt-5">
      <div class="image-download">
        <div class="cover-image">
          <img src="{{ $post->thumbnail_image_url }}" alt="{{ $post->title }}">
        </div>

        <div class="image-buttons">
          <button class="download-image" onclick="downloadImage('{{ Storage::url($post->photo->first()->path) }}', '{{ $post->title }}')">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M10.3574 8.88325V3.18676C10.3574 2.97546 10.2734 2.77281 10.124 2.6234C9.97459 2.47398 9.77194 2.39005 9.56064 2.39005C9.34934 2.39005 9.14669 2.47398 8.99728 2.6234C8.84787 2.77281 8.76393 2.97546 8.76393 3.18676V8.88325L6.99523 6.67158C6.93113 6.58625 6.85054 6.51467 6.75825 6.46109C6.66595 6.40751 6.56383 6.37302 6.45795 6.35966C6.35207 6.3463 6.24459 6.35435 6.14188 6.38333C6.03917 6.41232 5.94333 6.46164 5.86005 6.52837C5.77677 6.5951 5.70774 6.67788 5.65707 6.77181C5.60639 6.86573 5.5751 6.96887 5.56506 7.07512C5.55502 7.18137 5.56642 7.28855 5.59859 7.3903C5.63077 7.49205 5.68306 7.58631 5.75236 7.66747L8.9392 11.651C9.01386 11.7441 9.10845 11.8192 9.21601 11.8708C9.32357 11.9224 9.44134 11.9492 9.56064 11.9492C9.67994 11.9492 9.79771 11.9224 9.90527 11.8708C10.0128 11.8192 10.1074 11.7441 10.1821 11.651L13.3689 7.66747C13.4382 7.58631 13.4905 7.49205 13.5227 7.3903C13.5549 7.28855 13.5663 7.18137 13.5562 7.07512C13.5462 6.96887 13.5149 6.86573 13.4642 6.77181C13.4135 6.67788 13.3445 6.5951 13.2612 6.52837C13.178 6.46164 13.0821 6.41232 12.9794 6.38333C12.8767 6.35435 12.7692 6.3463 12.6633 6.35966C12.5574 6.37302 12.4553 6.40751 12.363 6.46109C12.2707 6.51467 12.1902 6.58625 12.1261 6.67158L10.3574 8.88325Z" fill="white"/>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M7.69434 12.6469L5.8627 10.3571H3.98405C3.56145 10.3571 3.15615 10.525 2.85733 10.8239C2.5585 11.1227 2.39063 11.528 2.39062 11.9506V15.1374C2.39063 15.56 2.5585 15.9653 2.85733 16.2641C3.15615 16.563 3.56145 16.7308 3.98405 16.7308H15.138C15.5606 16.7308 15.9659 16.563 16.2647 16.2641C16.5636 15.9653 16.7314 15.56 16.7314 15.1374V11.9506C16.7314 11.528 16.5636 11.1227 16.2647 10.8239C15.9659 10.525 15.5606 10.3571 15.138 10.3571H13.2594L11.4269 12.6469C11.203 12.9268 10.919 13.1527 10.596 13.308C10.2729 13.4632 9.91906 13.5438 9.56063 13.5438C9.20221 13.5438 8.84837 13.4632 8.52532 13.308C8.20226 13.1527 7.91826 12.9268 7.69434 12.6469ZM13.5446 12.7473C13.3333 12.7473 13.1306 12.8312 12.9812 12.9806C12.8318 13.13 12.7479 13.3327 12.7479 13.544C12.7479 13.7553 12.8318 13.9579 12.9812 14.1074C13.1306 14.2568 13.3333 14.3407 13.5446 14.3407H13.5526C13.7639 14.3407 13.9665 14.2568 14.1159 14.1074C14.2653 13.9579 14.3493 13.7553 14.3493 13.544C14.3493 13.3327 14.2653 13.13 14.1159 12.9806C13.9665 12.8312 13.7639 12.7473 13.5526 12.7473H13.5446Z" fill="white"/>
            </svg>
            Download
          </button>
          <button class="share-image" onclick="sharePost('{{ route('blog.show', $post->slug) }}', '{{ $post->title }}')">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_266_641)">
                <path d="M15.5861 5.87423L10.1399 1.17125C9.66314 0.759546 8.91179 1.09377 8.91179 1.73331V4.21045C3.94133 4.26736 0 5.26353 0 9.97397C0 11.8752 1.22478 13.7587 2.57863 14.7434C3.00111 15.0507 3.60321 14.665 3.44744 14.1669C2.04433 9.67963 4.11295 8.48836 8.91179 8.41932V11.1397C8.91179 11.7803 9.66372 12.113 10.1399 11.7018L15.5861 6.99836C15.9287 6.70247 15.9291 6.17052 15.5861 5.87423Z" fill="black"/>
              </g>
              <defs>
                <clipPath id="clip0_266_641">
                  <rect width="15.8432" height="15.8432" fill="white"/>
                </clipPath>
              </defs>
            </svg>
            Share
          </button>
        </div>
      </div>
    </div>
  @endif

  <div class="pagination mt-5">
    @php
      $prevPost = App\Models\Listing::where('id', '<', $post->id)
          ->where('is_published', true)
          ->orderBy('id', 'desc')
          ->first();

      $nextPost = App\Models\Listing::where('id', '>', $post->id)
          ->where('is_published', true)
          ->orderBy('id', 'asc')
          ->first();
    @endphp

    <div class="pagination-left">
      @if($prevPost)
        <a href="{{ route('blog.show', $prevPost->slug) }}" class="pagination-scroll-left">
          <i class="fa-solid fa-angle-left"></i> Previous Post
        </a>
      @else
        <button class="pagination-scroll-left" disabled>
          <i class="fa-solid fa-angle-left"></i> Previous Post
        </button>
      @endif
    </div>

    <div class="pagination-right">
      @if($nextPost)
        <a href="{{ route('blog.show', $nextPost->slug) }}" class="pagination-scroll-right">
          Next Post <i class="fa-solid fa-angle-right"></i>
        </a>
      @else
        <button class="pagination-scroll-right" disabled>
          Next Post <i class="fa-solid fa-angle-right"></i>
        </button>
      @endif
    </div>
  </div>

  @if($relatedPosts && $relatedPosts->count() > 0)
    <div class="most-read-post mt-5">
      <div class="most-read-main">
        <h2 class="most-read-title">Related Posts</h2>
        <a href="{{ route('blog.category', $post->category->slug) }}">
          <p class="see-more">See more
            <svg width="10" height="10" viewBox="0 0 299 299" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M74.171 0.488964L74.171 30.1186L247.934 30.1186L0.85251 277.2L11.3633 287.637L21.8006 298.148L268.882 51.0668L268.882 224.83L298.512 224.83L298.512 0.488983L74.171 0.488964Z" fill="black"/>
            </svg>
          </p>
        </a>
      </div>

      <div class="category-grid">
        @foreach($relatedPosts as $related)

            <a href="{{ route('blog.show', $related->slug) }}" class="category-card">

  <div class="category-card">

        <img width="100" src="{{ Storage::url($post->photo->path) }}"  alt="{{ $related->title }}" class="category-image" />
    <div class="category-content">
      <div class="post-meta">
                <span class="category">{{ $related->title }}-</span>
                <span class="date">{{  $related->created_at->format('M d, Y') }}</span>
            </div>
      <h3 class="category-title">{{ strtoupper($related->category->name) }}</h3>
    </div>

  </div>
   </a>

        @endforeach
      </div>
    </div>
  @endif

  <!-- Comments Section -->
  <div class="comments-container mt-5">
    <h2 class="comments-title">Comments</h2>

    <div class="comments-box">
      <div class="comments-header">
        <svg width="50" height="51" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M5.01985 12.4191C4.72919 12.4191 4.48045 12.3157 4.27364 12.1088C4.06683 11.902 3.96324 11.6531 3.96289 11.3621V5.02034C3.96289 4.72968 4.06647 4.48094 4.27364 4.27413C4.4808 4.06731 4.72954 3.96373 5.01985 3.96338H13.4755C13.7662 3.96338 14.0151 4.06696 14.2223 4.27413C14.4294 4.48129 14.5329 4.73003 14.5325 5.02034V14.533L12.4186 12.4191H5.01985Z" fill="black"/>
          <path d="M2.37793 0.661011C1.91052 0.661022 1.494 0.834985 1.16406 1.16492C0.834416 1.49461 0.659869 1.91071 0.660156 2.37781V13.4852L1.78809 12.3583L3.70898 10.4374H10.834C11.3009 10.4373 11.7171 10.2632 12.0469 9.93347C12.3766 9.60368 12.5502 9.18747 12.5508 8.72058V2.37781C12.5507 1.91048 12.3771 1.49361 12.0469 1.16394C11.7172 0.834893 11.3006 0.661577 10.834 0.661011H2.37793Z" fill="black" stroke="#F3F3F3" stroke-width="1.3212"/>
        </svg>
        <span class="comment-count">{{ $post->comments_count }} Comment(s)</span>
      </div>

      <div id="comment-list">
        @foreach($post->comments->whereNull('parent_id') as $comment)
          <div class="comment-item">
            <div class="comment-top">
              <div class="comment-user">
                <i class="fa-solid fa-user"></i>
                <div>
                  <p class="comment-name">{{ $comment->user->name }}</p>
                  <p class="comment-time">{{ $comment->created_at->diffForHumans() }}</p>
                </div>
              </div>
            </div>

            <p class="comment-text">{{ $comment->content }}</p>

            <!-- Replies -->
            @foreach($comment->replies as $reply)
              <div class="comment-item" style="margin-left: 40px;">
                <div class="comment-top">
                  <div class="comment-user">
                    <i class="fa-solid fa-user"></i>
                    <div>
                      <p class="comment-name">{{ $reply->user->name }}</p>
                      <p class="comment-time">{{ $reply->created_at->diffForHumans() }}</p>
                    </div>
                  </div>
                </div>

                <p class="comment-text">{{ $reply->content }}</p>
              </div>
            @endforeach
          </div>
        @endforeach
      </div>

      @auth
        <div class="write-comment mt-4">
          <form id="comment-form" action="{{ route('comments.store') }}" method="POST">
            @csrf
            <input type="hidden" name="listing_id" value="{{ $post->id }}">

            <div class="form-group mb-3">
              <textarea name="content"
                        id="comment-text"
                        placeholder="Write a comment..."
                        rows="4"
                        class="form-control"
                        required></textarea>
            </div>

            <button type="submit" class="comment-submit">ADD COMMENT</button>
          </form>
        </div>
      @else
        <div class="login-to-comment mt-4 p-3 bg-light rounded">
          <p class="mb-0">Please <a href="{{ route('login') }}">login</a> to comment.</p>
        </div>
      @endauth
    </div>
  </div>
</section>

@push('styles')
<style>
.post-featured-image img {
  width: 100%;
  max-height: 500px;
  object-fit: cover;
  border-radius: 10px;
}

.image-download {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  gap: 20px;
}

.cover-image {
  flex: 1;
}

.cover-image img {
  width: 100%;
  max-height: 300px;
  object-fit: cover;
  border-radius: 10px;
}

.image-buttons {
  display: flex;
  gap: 10px;
}

.download-image, .share-image {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-weight: 500;
}

.download-image {
  background: #333;
  color: white;
}

.share-image {
  background: #f0f0f0;
  color: #333;
}

.share-image a {
  color: #333;
  text-decoration: none;
  display: flex;
  align-items: center;
  gap: 8px;
}

.pagination {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 0;
  border-top: 1px solid #eee;
  border-bottom: 1px solid #eee;
}

.pagination-scroll-left, .pagination-scroll-right {
  padding: 10px 20px;
  border: none;
  background: #f8f9fa;
  border-radius: 5px;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  color: #333;
}

.pagination-scroll-left:disabled, .pagination-scroll-right:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

/* Dark mode styles */
.dark-mode .image-download {
  background: #333;
}

.dark-mode .download-image {
  background: #555;
}

.dark-mode .share-image {
  background: #444;
}

.dark-mode .share-image a {
  color: white;
}

.dark-mode .pagination-scroll-left,
.dark-mode .pagination-scroll-right {
  background: #444;
  color: white;
}

.dark-mode .pagination {
  border-color: #444;
}

.dark-mode .login-to-comment {
  background: #333;
  color: white;
}
</style>
@endpush

@push('scripts')
<script>
function downloadImage(imageUrl, fileName) {
  const link = document.createElement('a');
  link.href = imageUrl;
  link.download = fileName || 'image.jpg';
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
}

function sharePost(url, title) {
  if (navigator.share) {
    navigator.share({
      title: title,
      url: url
    });
  } else {
    // Fallback: Copy to clipboard
    navigator.clipboard.writeText(url).then(() => {
      alert('Link copied to clipboard!');
    });
  }
}

// Comment form submission
const commentForm = document.getElementById('comment-form');
if (commentForm) {
  commentForm.addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch(this.action, {
      method: 'POST',
      body: formData,
      headers: {
        // IMPORTANT: These two lines tell Laravel to return JSON errors/success
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(async response => {
        const data = await response.json();

        if (response.ok) {
            // Success!
            location.reload();
        } else {
            // This handles validation errors (e.g., content too short)
            alert(data.message || 'Error submitting comment');
        }
    })
    .catch(error => {
        console.error('Fetch Error:', error);
        alert('Internal Server Error. Check your Laravel logs.');
    });
  });
}

</script>
@endpush
@endsection
