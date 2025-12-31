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

  <link rel="icon" type="image/png" href="{{ asset('images/Wi.png') }}">

  @livewireStyles
</head>
<body>
  <div class="the-body">
    @include('components.blog-header')

    <main class="blog-grid-container">
      <aside class="sidebar">
        @include('components.blog-sidebar')
      </aside>

      <section class="main-content">
        {{ $slot }}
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
