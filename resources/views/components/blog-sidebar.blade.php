<div class="search-bar">
  <form action="{{ route('blog.search') }}" method="GET">
    <input type="search"
           name="q"
           id="searchFieldDesktop"
           placeholder="Explore..."
           value="{{ request('q') }}" />
    <span class="search-icon">
      <i class="fa-solid fa-magnifying-glass"></i>
    </span>
  </form>
</div>

@if(request()->is('/'))

<div class="category-widget">
  <h4>Categories</h4>
  <ul class="category-list">
    @foreach($categories ?? App\Models\Category::withCount(['listings' => function($query) {
        $query->where('is_published', true);
    }])->limit(6)->get() as $category)
      <li>
        <a href="{{ route('blog.category', $category->slug) }}">
          {{ $category->name }}
        </a>
      </li>
    @endforeach
    <li class="see-all"><a href="#">▸ See all</a></li>
  </ul>
</div>

@elseif (request()->is('post/*'))

<div class="image-download">
  <div class="cover-image">
  <img src="{{ Storage::url($post->photo->path) }}" alt="">
  </div>

  <div class="image-buttons">
  <button class="download-image"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd" clip-rule="evenodd" d="M10.3574 8.88325V3.18676C10.3574 2.97546 10.2734 2.77281 10.124 2.6234C9.97459 2.47398 9.77194 2.39005 9.56064 2.39005C9.34934 2.39005 9.14669 2.47398 8.99728 2.6234C8.84787 2.77281 8.76393 2.97546 8.76393 3.18676V8.88325L6.99523 6.67158C6.93113 6.58625 6.85054 6.51467 6.75825 6.46109C6.66595 6.40751 6.56383 6.37302 6.45795 6.35966C6.35207 6.3463 6.24459 6.35435 6.14188 6.38333C6.03917 6.41232 5.94333 6.46164 5.86005 6.52837C5.77677 6.5951 5.70774 6.67788 5.65707 6.77181C5.60639 6.86573 5.5751 6.96887 5.56506 7.07512C5.55502 7.18137 5.56642 7.28855 5.59859 7.3903C5.63077 7.49205 5.68306 7.58631 5.75236 7.66747L8.9392 11.651C9.01386 11.7441 9.10845 11.8192 9.21601 11.8708C9.32357 11.9224 9.44134 11.9492 9.56064 11.9492C9.67994 11.9492 9.79771 11.9224 9.90527 11.8708C10.0128 11.8192 10.1074 11.7441 10.1821 11.651L13.3689 7.66747C13.4382 7.58631 13.4905 7.49205 13.5227 7.3903C13.5549 7.28855 13.5663 7.18137 13.5562 7.07512C13.5462 6.96887 13.5149 6.86573 13.4642 6.77181C13.4135 6.67788 13.3445 6.5951 13.2612 6.52837C13.178 6.46164 13.0821 6.41232 12.9794 6.38333C12.8767 6.35435 12.7692 6.3463 12.6633 6.35966C12.5574 6.37302 12.4553 6.40751 12.363 6.46109C12.2707 6.51467 12.1902 6.58625 12.1261 6.67158L10.3574 8.88325Z" fill="white"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M7.69434 12.6469L5.8627 10.3571H3.98405C3.56145 10.3571 3.15615 10.525 2.85733 10.8239C2.5585 11.1227 2.39063 11.528 2.39062 11.9506V15.1374C2.39063 15.56 2.5585 15.9653 2.85733 16.2641C3.15615 16.563 3.56145 16.7308 3.98405 16.7308H15.138C15.5606 16.7308 15.9659 16.563 16.2647 16.2641C16.5636 15.9653 16.7314 15.56 16.7314 15.1374V11.9506C16.7314 11.528 16.5636 11.1227 16.2647 10.8239C15.9659 10.525 15.5606 10.3571 15.138 10.3571H13.2594L11.4269 12.6469C11.203 12.9268 10.919 13.1527 10.596 13.308C10.2729 13.4632 9.91906 13.5438 9.56063 13.5438C9.20221 13.5438 8.84837 13.4632 8.52532 13.308C8.20226 13.1527 7.91826 12.9268 7.69434 12.6469ZM13.5446 12.7473C13.3333 12.7473 13.1306 12.8312 12.9812 12.9806C12.8318 13.13 12.7479 13.3327 12.7479 13.544C12.7479 13.7553 12.8318 13.9579 12.9812 14.1074C13.1306 14.2568 13.3333 14.3407 13.5446 14.3407H13.5526C13.7639 14.3407 13.9665 14.2568 14.1159 14.1074C14.2653 13.9579 14.3493 13.7553 14.3493 13.544C14.3493 13.3327 14.2653 13.13 14.1159 12.9806C13.9665 12.8312 13.7639 12.7473 13.5526 12.7473H13.5446Z" fill="white"/>
</svg>Download</button>
  <button class="share-image"> <a href="{{ Storage::url($post->photo->path) }}"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_266_641)">
<path d="M15.5861 5.87423L10.1399 1.17125C9.66314 0.759546 8.91179 1.09377 8.91179 1.73331V4.21045C3.94133 4.26736 0 5.26353 0 9.97397C0 11.8752 1.22478 13.7587 2.57863 14.7434C3.00111 15.0507 3.60321 14.665 3.44744 14.1669C2.04433 9.67963 4.11295 8.48836 8.91179 8.41932V11.1397C8.91179 11.7803 9.66372 12.113 10.1399 11.7018L15.5861 6.99836C15.9287 6.70247 15.9291 6.17052 15.5861 5.87423Z" fill="black"/>
</g>
<defs>
<clipPath id="clip0_266_641">
<rect width="15.8432" height="15.8432" fill="white"/>
</clipPath>
</defs>
</svg>Share</a></button>
  </div>
</div>
@endif

<div class="most-viewed-widget">
  <h4>Most Read</h4>
  <ul class="most-viewed-list">
    @foreach($mostRead ?? App\Models\Listing::where('is_published', true)->orderBy('views_count', 'desc')->limit(5)->get() as $post)
      <li>
        <a href="{{ route('blog.show', $post->slug) }}">
          <span class="post-title">{{ Str::limit($post->title, 40) }}</span>
          <span class="post-meta">
            {{ strtoupper($post->category->name) }} - {{ $post->created_at->format('M d, Y') }}
          </span>
        </a>
      </li>
    @endforeach
  </ul>
  <div class="see-more">
    <a href="#">▸ See more</a>
  </div>
</div>

<div class="widget-gallery">
  <h4>Gallery</h4>
  <div class="gallery-grid">
    @for($i = 1; $i <= 6; $i++)
      <div class="thumb">
        <img src="{{ asset('images/Wi 25_' . sprintf('%03d', $i) . '.jpg') }}"
             alt="Gallery Image {{ $i }}"
             onerror="this.src='{{ asset('images/blog' . $i . '.jpg') }}'">
      </div>
    @endfor
  </div>
</div>

@if(request()->is('/'))
<div class="wrapper">
    <header>
        <p class="current-date"></p>
        <div class="icons">
            <span id="prev" class="material-symbols-rounded">◀</span>
            <span id="next" class="material-symbols-rounded">▶</span>
        </div>
    </header>
    <div class="calendar">
        <ul class="weeks">
            <li>Sun</li><li>Mon</li><li>Tue</li><li>Wed</li><li>Thu</li><li>Fri</li><li>Sat</li>
        </ul>
        <div class="calender-line"></div>
        <ul class="days" id="calendar-days"></ul>
    </div>

    <div class="calendar-footer">
        <div class="date-badge">
            <span>Today</span>
            <strong>{{ now()->format('d') }}</strong>
        </div>
        @if($featuredPost)
        <div class="date-details">
            <h4>{{ request('date') ? 'Posts for ' . \Carbon\Carbon::parse(request('date'))->format('M d') : $featuredPost?->title }}</h4>
        </div>
        @endif
        <a href="{{ route('blog.index') }}" class="read-now" style="text-decoration: none; text-align: center; display: block;">Reset</a>
       </div>
</div>
@endif


<style>
    .days { display: grid; grid-template-columns: repeat(7, 1fr); gap: 5px; padding: 0; }
    .days li {
        list-style: none; text-align: center; padding: 8px; cursor: pointer;
        font-size: 0.9rem; border-radius: 5px; transition: 0.2s;
    }
    .days li:hover:not(.inactive) { background: #f0f0f0; }
    .days li.inactive { color: #ccc; cursor: default; }
    .days li.active { background: #f9a825; color: #fff; font-weight: bold; }
    .days li.has-post { border-bottom: 2px solid #f9a825; } /* Optional visual cue */
</style>

<script>
const currentDate = document.querySelector(".current-date");
const daysTag = document.getElementById("calendar-days");
const prevNextIcon = document.querySelectorAll(".icons span");

let date = new Date();
let currYear = date.getFullYear();
let currMonth = date.getMonth();

const months = ["January","February","March","April","May","June","July","August","September","October","November","December"];

function renderCalendar() {
    let firstDayOfMonth = new Date(currYear, currMonth, 1).getDay();
    let lastDateOfMonth = new Date(currYear, currMonth + 1, 0).getDate();
    let lastDayOfMonth = new Date(currYear, currMonth, lastDateOfMonth).getDay();
    let lastDateOfLastMonth = new Date(currYear, currMonth, 0).getDate();
    let liTag = "";

    // Previous month inactive days
    for (let i = firstDayOfMonth; i > 0; i--) {
        liTag += `<li class="inactive">${lastDateOfLastMonth - i + 1}</li>`;
    }

    // Current month days
    for (let i = 1; i <= lastDateOfMonth; i++) {
        let isToday = i === new Date().getDate() && currMonth === new Date().getMonth()
                      && currYear === new Date().getFullYear() ? "active" : "";

        // Build the date string YYYY-MM-DD
        let m = (currMonth + 1).toString().padStart(2, '0');
        let d = i.toString().padStart(2, '0');
        let fullDate = `${currYear}-${m}-${d}`;

        liTag += `<li class="${isToday}" onclick="filterByDate('${fullDate}')">${i}</li>`;
    }

    // Next month inactive days
    for (let i = lastDayOfMonth; i < 6; i++) {
        liTag += `<li class="inactive">${i - lastDayOfMonth + 1}</li>`;
    }

    currentDate.innerText = `${months[currMonth]} ${currYear}`;
    daysTag.innerHTML = liTag;
}

function filterByDate(dateStr) {
    window.location.href = `{{ route('blog.index') }}?date=${dateStr}`;
}

renderCalendar();

prevNextIcon.forEach(icon => {
    icon.addEventListener("click", () => {
        currMonth = icon.id === "prev" ? currMonth - 1 : currMonth + 1;
        if (currMonth < 0 || currMonth > 11) {
            date = new Date(currYear, currMonth);
            currYear = date.getFullYear();
            currMonth = date.getMonth();
        }
        renderCalendar();
    });
});
</script>
