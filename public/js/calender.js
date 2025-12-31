function toggleTheme() {
  document.body.classList.toggle('dark-mode');
  const isDark = document.body.classList.contains('dark-mode');
  localStorage.setItem('theme', isDark ? 'dark' : 'light');

  const logo = document.getElementById('site-logo');
  if (logo) {
    logo.src = isDark ? '/images/Wi-dark.png' : '/images/Wi 250.png';
  }
}

document.addEventListener('DOMContentLoaded', () => {
  // Theme initialization
  const savedTheme = localStorage.getItem('theme');
  const isDark = savedTheme === 'dark';
  if (isDark) {
    document.body.classList.add('dark-mode');
  }

  const logo = document.getElementById('site-logo');
  if (logo) {
    logo.src = isDark ? '/images/Wi-dark.png' : '/images/Wi 250.png';
  }

  // Sidebar handling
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

  if (menuToggle) {
    menuToggle.addEventListener('click', openSidebar);
  }

  const closeBtn = sidebar ? sidebar.querySelector('.close-sidebar') : null;
  if (closeBtn) {
    closeBtn.addEventListener('click', closeSidebar);
  }

  // Add backdrop click handler
  document.addEventListener('click', function(event) {
    if (backdrop && event.target === backdrop) {
      closeSidebar();
    }
  });

  // Add CSS for backdrop
  const style = document.createElement('style');
  style.textContent = `
    .sidebar-backdrop {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 999;
    }

    .no-scroll {
      overflow: hidden;
    }
  `;
  document.head.appendChild(style);
});
