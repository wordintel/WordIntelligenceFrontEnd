<div id="myModal" class="modal">
  <div class="modal-content">
    <span class="close-button" onclick="document.getElementById('myModal').style.display='none'">
      <i class="fa-solid fa-xmark"></i>
    </span>

    <div class="search-position">
      <div class="modal-search-bar">
        <input type="text"
               id="modal-search-input"
               placeholder=" Search..."
               class="modal-search-input"
               onkeyup="searchPosts(this.value)" />
        <span class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
      </div>
    </div>

    <main class="modal-container">
      <div class="search-card-grid" id="search-results">
        <!-- Search results will be loaded here via AJAX -->
      </div>

      <aside class="modal-sidebar">
        <div class="modal-category-widget">
          <h4>Categories</h4>
         <ul class="category-list">
                @foreach(App\Models\Category::all() as $category)
                    <li>
                    <a href="javascript:void(0)" onclick="searchPosts('{{ $category->slug }}', 'category')">
                        {{ $category->name }}
                    </a>
                    </li>
                @endforeach
</ul>
        </div>

        <div class="modal-most-viewed-widget">
          <h4>Most Read</h4>
          <ul class="most-viewed-list">
            @foreach(App\Models\Listing::where('is_published', true)->orderBy('views_count', 'desc')->limit(5)->get() as $post)
              <li>
                <a href="{{ route('blog.show', $post->slug) }}" onclick="closeModal()">
                  <span class="post-title">{{ Str::limit($post->title, 30) }}</span>
                  <span class="post-meta">
                    {{ strtoupper($post->category->name) }} - {{ $post->created_at->format('M d, Y') }}
                  </span>
                </a>
              </li>
            @endforeach
          </ul>
          <div class="see-more">
            <a href="#" onclick="closeModal()">▸ See more</a>
          </div>
        </div>
      </aside>
    </main>
  </div>
</div>

<style>
.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.8);
}

.modal-content {
  background-color: #fff;
  margin: 5% auto;
  padding: 20px;
  width: 90%;
  max-width: 1200px;
  max-height: 80vh;
  overflow-y: auto;
  border-radius: 10px;
}

.close-button {
  float: right;
  font-size: 28px;
  cursor: pointer;
}

.search-position {
  margin: 20px 0;
}

.modal-search-bar {
  position: relative;
  width: 100%;
}

.modal-search-input {
  width: 100%;
  padding: 15px 50px 15px 20px;
  border: 2px solid #ddd;
  border-radius: 30px;
  font-size: 16px;
}

.modal-search-bar .search-icon {
  position: absolute;
  right: 20px;
  top: 50%;
  transform: translateY(-50%);
  color: #666;
}

.modal-container {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 30px;
  margin-top: 30px;
}

.search-card-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 20px;
}

.search-card {
  background: #f9f9f9;
  border-radius: 10px;
  padding: 20px;
  transition: transform 0.3s;
}

.search-card:hover {
  transform: translateY(-5px);
}

.search-card img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  border-radius: 5px;
}

.search-title {
  font-size: 18px;
  margin: 10px 0;
  font-weight: bold;
}

.search-meta {
  display: flex;
  justify-content: space-between;
  color: #666;
  font-size: 14px;
  margin-bottom: 10px;
}

.search-description {
  color: #444;
  line-height: 1.6;
  margin-bottom: 15px;
}

.search-read-button {
  background: #333;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 5px;
  cursor: pointer;
}

.search-loading {
  text-align: center;
  padding: 20px;
  color: #666;
}

.modal-sidebar {
  position: sticky;
  top: 20px;
}

/* Responsive */
@media (max-width: 768px) {
  .modal-container {
    grid-template-columns: 1fr;
  }

  .modal-content {
    width: 95%;
    margin: 2% auto;
  }
}
</style>

<script>
function closeModal() {
  document.getElementById('myModal').style.display = 'none';
}

/**
 * Handles both Text Search and Category Filtering
 * @param {string} query - The search term or category slug
 * @param {string} type  - 'q' for text search, 'category' for sorting
 */
function searchPosts(query, type = 'q') {
  const resultsContainer = document.getElementById('search-results');

  // Requirement: Minimum 2 characters for text search
  if (type === 'q' && query.length < 2) {
    resultsContainer.innerHTML = '';
    return;
  }

  // Visual feedback for the user
  resultsContainer.innerHTML = '<div class="search-loading"><p><i class="fa-solid fa-spinner fa-spin"></i> Finding posts...</p></div>';

  // Build API URL: handles ?q=... OR ?category=...
  const url = `/api/search?${type}=${encodeURIComponent(query)}`;

  fetch(url)
    .then(response => response.json())
    .then(posts => {
      let html = '';

      if (posts.length === 0) {
        html = `
          <div class="search-loading" style="grid-column: 1/-1;">
            <p>No posts found matching "${query}"</p>
          </div>`;
      } else {
        posts.forEach(post => {
          // Constructing the card to match your index.blade.php style
          html += `
            <div class="search-card">
              ${post.image ? `<img src="${post.image}" alt="${post.title}" class="card-image" />` : ''}
              <div class="search-text">
                <div class="search-meta" style="margin-top: 15px; display: flex; justify-content: space-between;">
                  <span class="category" style="color: #f9a825; font-weight: bold; font-size: 12px;">
                    ${post.category.toUpperCase()}
                  </span>
                  <span class="read-time" style="font-size: 12px; color: #666;">
                    ${post.read_time}
                  </span>
                </div>
                <h2 class="search-title" style="margin: 10px 0; font-size: 1.2rem;">${post.title}</h2>
                <p class="search-description" style="font-size: 0.9rem; color: #444; line-height: 1.5;">
                  ${post.excerpt}
                </p>
                <div style="margin-top: 10px; font-size: 11px; color: #888; margin-bottom: 10px;">
                  ${post.date}
                </div>
                <button class="search-read-button"
                        style="width: 100%; cursor: pointer;"
                        onclick="window.location.href='/post/${post.slug}'">
                  Continue Reading →
                </button>
              </div>
            </div>
          `;
        });
      }

      resultsContainer.innerHTML = html;
    })
    .catch(error => {
      console.error('Search error:', error);
      resultsContainer.innerHTML = '<p style="text-align:center; color:red;">Connection error. Please try again.</p>';
    });
}

document.addEventListener('DOMContentLoaded', function() {
  const searchFieldDesktop = document.getElementById('searchFieldDesktop');
  const searchFieldMobile = document.getElementById('searchFieldMobile');
  const modal = document.getElementById('myModal');
  const modalInput = document.getElementById('modal-search-input');

  // Trigger Modal
  [searchFieldDesktop, searchFieldMobile].forEach(field => {
    if (field) {
      field.addEventListener('click', function(e) {
        e.preventDefault();
        modal.style.display = 'block';
        modalInput.focus();
      });
    }
  });

  // Close modal when clicking outside content area
  window.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
});
</script>
