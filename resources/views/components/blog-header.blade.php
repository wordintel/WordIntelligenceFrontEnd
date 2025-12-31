<header class="top-bar">
  <div class="info-bar">
    <span>
      Follow Us
      <div class="header-social-icons">
        <a href="#"><i class="fa-brands fa-instagram"></i></a>
        <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#"><i class="fa-brands fa-pinterest"></i></a>
        <a href="#"><i class="fa-brands fa-telegram"></i></a>
      </div>
    </span>
    <span>Sign up to get FREE daily newspapers</span>
    <span>(+234) 906-793-2143</span>
  </div>

  <nav class="main-nav">
    <div class="header-top">

      <!-- Mobile Menu Icons -->
      <div class="menu-icon">
        <i class="fa-solid fa-bars-staggered" id="menuToggle"></i>
        <i class="fa-solid fa-magnifying-glass" id="searchFieldMobile"></i>
      </div>

      {{-- Mobile Sidebar --}}
      @include('components.mobile-sidebar')

      <!-- MOBILE THEME TOGGLE -->
      <input type="checkbox" id="toggle-mobile" class="theme-toggle-checkbox">

      <!-- LOGO -->
      <div class="logo-container">
        <div class="logo-circle">
          <img
            src="{{ asset('images/Wi 250.png') }}"
            alt="Logo"
            class="logo"
            id="site-logo"
          />
        </div>
        <h1 class="site-title">WORD INTELLIGENCE</h1>
      </div>

      <!-- RIGHT SIDE -->
      <div class="header-right">

        <!-- DESKTOP THEME TOGGLE -->
        <input type="checkbox" id="toggle" class="theme-toggle-checkbox">

        <div class="display">
          <label for="toggle">
            <div class="circle">
              @include('components.theme-icons')
            </div>
          </label>
        </div>

        <!-- USER ICON -->
        <div class="user-icon">
          @auth
            <a href="{{ route('admin.dashboard') }}">
              <i class="fa-solid fa-user"></i>
            </a>
          @else
            <a href="{{ route('login') }}">
              <i class="fa-solid fa-user"></i>
            </a>
          @endauth
        </div>

      </div>
    </div>

    <!-- MAIN NAV -->
    <nav class="nav-menu">
      <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.index') ? 'active' : '' }}">Home</a>
      <a href="#">About</a>
      <a href="#">Categories</a>
      <a href="#">Books</a>
      <a href="#">Contact Us</a>
    </nav>
  </nav>
</header>
