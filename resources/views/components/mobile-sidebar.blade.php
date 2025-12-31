<div id="mobileSidebar" class="mobile-sidebar">
  <div class="sidebar-header">
    <span id="closeSidebar" class="close-btn">&times;</span>
  </div>

  <nav class="sidebar-menu">
    <a href="{{ route('blog.index') }}">Home</a>
    <a href="#">About</a>
    <a href="#">Categories</a>
    <a href="#">Books</a>
    <a href="#">Contact Us</a>
  </nav>

  <div class="sidebar-footer">
    <!-- mobile theme toggle -->
    <label class="theme-toggle">
      <input type="checkbox" id="toggle-mobile">
      <span class="slider"></span>
    </label>

    <!-- user icon -->
    <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">
      <i class="fa-solid fa-user"></i>
    </a>
  </div>
</div>

<script>
  const menuToggle = document.getElementById('menuToggle');
  const mobileSidebar = document.getElementById('mobileSidebar');
  const closeSidebar = document.getElementById('closeSidebar');

  menuToggle.addEventListener('click', () => {
    mobileSidebar.classList.add('active');
  });

  closeSidebar.addEventListener('click', () => {
    mobileSidebar.classList.remove('active');
  });

  // Optional: close when clicking outside
  document.addEventListener('click', (e) => {
    if (!mobileSidebar.contains(e.target) && !menuToggle.contains(e.target)) {
      mobileSidebar.classList.remove('active');
    }
  });
</script>

