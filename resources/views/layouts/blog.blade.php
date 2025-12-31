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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/explore.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/underline.css') }}">


  <link rel="icon" type="image/png" href="{{ asset('images/Wi.png') }}">

  <style>
    /* Initial theme based on localStorage or prefers-color-scheme */
    :root {
      --bg-primary: #ffffff;
      --bg-secondary: #f8f9fa;
      --text-primary: #333333;
      --text-secondary: #666666;
      --border-color: #e0e0e0;
      --card-bg: #ffffff;
      --shadow-color: rgba(0,0,0,0.1);
    }

    .dark-mode {
      --bg-primary: #1a1a1a;
      --bg-secondary: #2d2d2d;
      --text-primary: #ffffff;
      --text-secondary: #cccccc;
      --border-color: #444444;
      --card-bg: #2d2d2d;
      --shadow-color: rgba(0,0,0,0.3);
    }

    body {
      background-color: var(--bg-primary);
      color: var(--text-primary);
      transition: background-color 0.3s, color 0.3s;
    }
  </style>

  @livewireStyles
</head>
<body class="{{ session('dark_mode', false) ? 'dark-mode' : '' }}">
  <div class="the-body">
    @include('components.blog-header')

    <main class="blog-grid-container">
      <aside class="sidebar">
        @include('components.blog-sidebar')
      </aside>

      <section class="main-content">
         @yield('content')
      </section>
    </main>

    @include('components.blog-footer')
  </div>

  @include('components.modal')

  <script src="{{ asset('js/theme.js') }}"></script>
  <script src="{{ asset('js/calendar.js') }}"></script>
  <script src="{{ asset('js/modal.js') }}"></script>
  @stack('scripts')
  @livewireScripts
</body>
</html>
