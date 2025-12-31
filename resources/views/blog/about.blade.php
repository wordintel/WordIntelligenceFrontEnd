<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Word Intelligence</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
  <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-brands/css/uicons-brands.css'>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/explore.css') }}" />

  <link rel="icon" type="image/png" href="{{ asset('images/Wi.png') }}">

  <script src="{{ asset('js/script.js') }}" defer></script>
  <script src="{{ asset('js/count.js') }}"></script>
  <script>
  function toggleTheme() {
    document.body.classList.toggle('dark-mode');
    const isDark = document.body.classList.contains('dark-mode');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
  }

  document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('theme');
    const isDark = savedTheme === 'dark';
    if (isDark) {
      document.body.classList.add('dark-mode');
    }

    const sidebar = document.getElementById('mobileSidebar');
    const menuToggle = document.getElementById('menuToggle');

    let backdrop;

    function openSidebar() {
      sidebar.classList.add('active');
      document.body.classList.add('no-scroll');

      backdrop = document.createElement('div');
      backdrop.classList.add('sidebar-backdrop');
      document.body.appendChild(backdrop);
      backdrop.addEventListener('click', closeSidebar);
    }

    function closeSidebar() {
      sidebar.classList.remove('active');
      document.body.classList.remove('no-scroll');

      if (backdrop) {
        backdrop.removeEventListener('click', closeSidebar);
        backdrop.remove();
      }
    }

    menuToggle.addEventListener('click', openSidebar);

    const closeBtn = sidebar.querySelector('.close-sidebar');
    if (closeBtn) {
      closeBtn.addEventListener('click', closeSidebar);
    }


</script>
</head>
<body>
  <div class="the-body">
  <header class="top-bar-about">
    <nav class="main-nav-about">
      <div class="header-top-about">
        <div class="menu-icon">
          <i class="fa-solid fa-bars-staggered" id="menuToggle"></i>
          <i class="fa-solid fa-magnifying-glass" id="searchFieldMobile"></i>
        </div>

        <div class="mobile-sidebar" id="mobileSidebar">
          <label for="sidebar-toggle" class="close-sidebar">
            <svg class="icon" width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2.1 13.3C1.7134 13.6866 1.0866 13.6866 0.7 13.3V13.3C0.313401 12.9134 0.313401 12.2866 0.7 11.9L5.6 7L0.7 2.1C0.3134 1.7134 0.313401 1.0866 0.7 0.7V0.7C1.0866 0.313401 1.7134 0.313401 2.1 0.7L7 5.6L11.9 0.7C12.2866 0.3134 12.9134 0.313401 13.3 0.7V0.7C13.6866 1.0866 13.6866 1.7134 13.3 2.1L8.4 7L13.3 11.9C13.6866 12.2866 13.6866 12.9134 13.3 13.3V13.3C12.9134 13.6866 12.2866 13.6866 11.9 13.3L7 8.4L2.1 13.3Z" fill="currentColor"/>
            </svg>
          </label>

          <nav class="sidebar-nav">
            <a href="{{ url('/') }}" class="active">Home</a>
            <a href="{{ url('/about') }}">About</a>
            <a href="{{ url('/category') }}">Categories</a>
            <a href="#">Books</a>
            <a href="{{ url('/contact') }}">Contact Us</a>
          </nav>

          <input type="checkbox" id="toggle-mobile">
          <div class="display2">
            <label for="toggle-mobile" onclick="toggleTheme()">
              <div class="circle">
                <svg class="sun" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2.25a.75.75 0 0 1 .75.75v2.25a.75.75 0 0 1-1.5 0V3a.75.75 0 0 1 .75-.75ZM7.5 12a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM18.894 6.166a.75.75 0 0 0-1.06-1.06l-1.591 1.59a.75.75 0 1 0 1.06 1.061l1.591-1.59ZM21.75 12a.75.75 0 0 1-.75.75h-2.25a.75.75 0 0 1 0-1.5H21a.75.75 0 0 1 .75.75ZM17.834 18.894a.75.75 0 0 0 1.06-1.06l-1.59-1.591a.75.75 0 1 0-1.061 1.06l1.59 1.591ZM12 18a.75.75 0 0 1 .75.75V21a.75.75 0 0 1-1.5 0v-2.25A.75.75 0 0 1 12 18ZM7.758 17.303a.75.75 0 0 0-1.061-1.06l-1.591 1.59a.75.75 0 0 0 1.06 1.061l1.591-1.59ZM6 12a.75.75 0 0 1-.75.75H3a.75.75 0 0 1 0-1.5h2.25A.75.75 0 0 1 6 12ZM6.697 7.757a.75.75 0 0 0 1.06-1.06l-1.59-1.591a.75.75 0 0 0-1.061 1.06l1.59 1.591Z" />
                </svg>
                <svg class="moon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                  <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 0 1 .162.819A8.97 8.97 0 0 0 9 6a9 9 0 0 0 9 9 8.97 8.97 0 0 0 3.463-.69.75.75 0 0 1 .981.98 10.503 10.503 0 0 1-9.694 6.46c-5.799 0-10.5-4.7-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 0 1 .818.162Z" clip-rule="evenodd" />
                </svg>
              </div>
            </label>
          </div>

          <div class="account"><i class="fa-solid fa-user"></i></div>
        </div>

        <div class="about-head">
          <input type="checkbox" id="toggle">
          <div class="display">
            <label for="toggle" onclick="toggleTheme()">
              <div class="circle">
                <svg class="sun" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2.25a.75.75 0 0 1 .75.75v2.25a.75.75 0 0 1-1.5 0V3a.75.75 0 0 1 .75-.75ZM7.5 12a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM18.894 6.166a.75.75 0 0 0-1.06-1.06l-1.591 1.59a.75.75 0 1 0 1.06 1.061l1.591-1.59ZM21.75 12a.75.75 0 0 1-.75.75h-2.25a.75.75 0 0 1 0-1.5H21a.75.75 0 0 1 .75.75ZM17.834 18.894a.75.75 0 0 0 1.06-1.06l-1.59-1.591a.75.75 0 1 0-1.061 1.06l1.59 1.591ZM12 18a.75.75 0 0 1 .75.75V21a.75.75 0 0 1-1.5 0v-2.25A.75.75 0 0 1 12 18ZM7.758 17.303a.75.75 0 0 0-1.061-1.06l-1.591 1.59a.75.75 0 0 0 1.06 1.061l1.591-1.59ZM6 12a.75.75 0 0 1-.75.75H3a.75.75 0 0 1 0-1.5h2.25A.75.75 0 0 1 6 12ZM6.697 7.757a.75.75 0 0 0 1.06-1.06l-1.59-1.591a.75.75 0 0 0-1.061 1.06l1.59 1.591Z" />
                </svg>
                <svg class="moon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                  <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 0 1 .162.819A8.97 8.97 0 0 0 9 6a9 9 0 0 0 9 9 8.97 8.97 0 0 0 3.463-.69.75.75 0 0 1 .981.98 10.503 10.503 0 0 1-9.694 6.46c-5.799 0-10.5-4.7-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 0 1 .818.162Z" clip-rule="evenodd" />
                </svg>
              </div>
            </label>
          </div>

          <nav class="nav-menu-about">
            <p id="searchFieldDesktop"><i class="fa-solid fa-magnifying-glass"></i>Explore</p>
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/about') }}" class="active">About</a>
            <a href="{{ url('/category') }}">Categories</a>
            <a href="#">Books</a>
            <a href="{{ url('/contact') }}">Contact Us</a>
          </nav>
        </div>

        <div class="logo-container-about">
          <div class="logo-circle-about">
            <img src="{{ asset('images/Wi-dark.png') }}" alt="Logo" class="logo-about" id="site-logo" />
          </div>
          <div class="about-theme">
            <h1 class="site-title-about">WORD INTELLIGENCE</h1>
            <p class="about-slogan">Daily Dose of Intelligence</p>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <section class="about-body">
    <div class="about-info">
      <img src="{{ asset('images/wisdom-johnson.jpg') }}" alt="Something's about to snap in the Spirit"/>
      <div class="about-text-body">
        <h1>Author</h1>
        <p>Yeah! That’s me! <span class="text-bold">I’m Wisdom</span>—Wisdom Johnson, in full, though I almost always just say, “I’m Wisdom.”
        Born in Lagos, Nigeria, I grew up worshipping at <a href="https://faithtabernacle.org.ng/" class="church-link">Living Faith Church</a>—a foundation where my desire for the knowledge of truth was cultivated. <br> <br>
        As a graphic designer, I've always loved the idea of expressing biblical truths through visual illstrations. What you see here is my response to that God-given, innate passion. <br> <br>
        I began this daily writing journey in 2024 with a rough but sincere start. What began as scattered thoughts has become a disciplined expression of purpose. I strongly believe it is God’s intent that His manifold wisdom be made known, bringing light through the truth of His Word, the understanding and intelligence of the same.
        By His grace, <span class="italic-text">He has made my hands the pen of a ready writer and my tongue that of the learned, to speak a word in season to the weary.</span> This blog reflects that journey of faith, creativity, and hope.</p>
      </div>
    </div>

    <div class="about-anchors">
      <h1>Anchors</h1>
      <div class="about-vison">
        <div class="daily-capsules">
          <img src="{{ asset('images/capsule.png') }}" alt="capsule"/>
          <h3>Daily Word Capsules</h3>
          <p>The Word is prescribed by the Great Physician for daily consumption — Josh. 1:8</p>
        </div>

        <div class="daily-capsules">
          <img src="{{ asset('images/pen.png') }}" alt="pen"/>
          <h3>Biblical Illustrations</h3>
          <p>You may forget what you hear, but no one forgets what he sees — Hab. 2:2</p>
        </div>

        <div class="daily-capsules">
          <img src="{{ asset('images/Abc.png') }}" alt="abc"/>
          <h3>Simplicity of the Word</h3>
          <p>The simplicity in Christ is made known by understanding — II Cor. 11:3</p>
        </div>

        <div class="daily-capsules">
          <img src="{{ asset('images/Bible.png') }}" alt="bible"/>
          <h3>Biblical References</h3>
          <p>Cross-referencing, are these things so? — Acts. 17:11</p>
        </div>
      </div>
    </div>

    <div class="about-abstract">
      <h1>Abstract</h1>
      <p>Word Intelligence (Wi) was born out of inspiration during a personal daily design challenge—a quiet conviction that if creativity could be pursued for personal gratification, it could also be yielded for God’s glorification. That moment became a turning point. <br> <br>
      In a world rapidly evolving from “fast this” to “smart that,” and now to artificial intelligence, Wi calls attention back to the ultimate source of intelligence. “In the beginning was the Word. (John 1:1)” The oldest book remains the most current news—timeless, relevant, and alive. Its content reveals the knowledge of God himself, and as Scripture affirms, <span class="italic-text">“Your word has made me more intelligent than my contemporaries. (Psa. 119:97-98)”</span> <br> <br>
      Word Intelligence exists to translate eternal truth into simple, visual, expository and engaging expressions. Through thoughtful design and intentional storytelling, Wi serves as an appetizer of the Word—awakening curiosity, stirring understanding, and cultivating a daily hunger for God’s truth across cultures and continents.
      </p>
    </div>
  </section>

  <div class="glance">
    <div class="posts-count">
      <h2>Posts <span class="count" data-end="300">0<span class="plus">+</span></span></h2>
    </div>

    <div class="category-count">
      <h2>Categories <span class="count" data-end="20">0<span class="plus">+</span></span></h2>
    </div>

    <div class="read-count">
      <h2>Reads <span class="count" data-end="500000">0<span class="plus">+</span></span></h2>
    </div>

    <div class="reach-count">
      <h2>Countries Reached <span class="count" data-end="50">0<span class="plus">+</span></span></h2>
    </div>
  </div>

  <div class="accounts-social">
    <h1>Accounts</h1>
    <div class="account-icons">
      <a href="https://www.instagram.com/word_intelligence/"><i class="fi fi-brands-instagram"></i><span>Instagram</span></a>
      <a href="https://x.com/word_intel"><i class="fi fi-brands-twitter-alt"></i><span>Twitter X</span></a>
      <a href="https://web.facebook.com/profile.php?id=61554121901201"><i class="fi fi-brands-facebook"></i><span>Facebook</span></a>
      <a href="https://www.pinterest.com/word_intel/_created/"><i class="fa-brands fa-pinterest-p"></i><span>Pinterest</span></a>
      <a href="https://t.me/word_intelligence"><i class="fi fi-brands-telegram"></i><span>Telegram</span></a>
      <a href="https://medium.com/@wordintelligence"><i class="fa-brands fa-medium"></i><span>Medium</span></a>
      <a href="https://wordintelligence.substack.com/"><i class="bi bi-substack"></i><span>Substack</span></a>
      <a href="#"><i class="fa-brands fa-spotify"></i><span>Spotify</span></a>
    </div>
  </div>

    @include("components.blog-footer")
</div>
</body>
</html>
