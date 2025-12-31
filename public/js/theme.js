class ThemeToggle {
  constructor() {
    this.body = document.body;
    this.logo = document.getElementById('site-logo');
    this.toggles = document.querySelectorAll('.theme-toggle-checkbox');

    this.init();
  }

  init() {
    this.loadTheme();
    this.bindEvents();
    this.syncToggles();
  }

  loadTheme() {
    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
      this.enableDark(false);
    } else {
      this.disableDark(false);
    }
  }

  bindEvents() {
    this.toggles.forEach(toggle => {
      toggle.addEventListener('change', () => this.toggleTheme());
    });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
      if (!localStorage.getItem('theme')) {
        e.matches ? this.enableDark() : this.disableDark();
      }
    });
  }

  toggleTheme() {
    this.body.classList.contains('dark-mode')
      ? this.disableDark()
      : this.enableDark();
  }

  enableDark(save = true) {
    this.body.classList.add('dark-mode');
    if (save) localStorage.setItem('theme', 'dark');
    this.updateLogo(true);
    this.syncToggles(true);
  }

  disableDark(save = true) {
    this.body.classList.remove('dark-mode');
    if (save) localStorage.setItem('theme', 'light');
    this.updateLogo(false);
    this.syncToggles(false);
  }

  syncToggles(isDark = this.body.classList.contains('dark-mode')) {
    this.toggles.forEach(toggle => toggle.checked = isDark);
  }

  updateLogo(isDark) {
    if (this.logo) {
      this.logo.src = isDark
        ? '/images/Wi-dark.png'
        : '/images/Wi 250.png';
    }
  }
}

document.addEventListener('DOMContentLoaded', () => {
  new ThemeToggle();
});
