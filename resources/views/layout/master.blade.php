<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <script>
    (function () {
      var expanded = false;
      try {
        expanded = localStorage.getItem('sidebarExpanded') === 'true';
      } catch (e) {}
      document.documentElement.classList.add(expanded ? 'expanded' : 'collapsed');
    })();
  </script>
  @include('layout.partials.head')  <title>@yield('title', config('app.name', 'Management Stok'))</title>
</head>

<body>
  <div>
    @include('layout.sidebar-inventory')

    <div id="content" class="position-relative h-100">
      @include('layout.navbar')

      <div class="custom-container">
        @include('components.alert')
        @yield('content')
      </div>
    </div>
  </div>

  @include('layout.partials.scripts')
  @stack('page-scripts')
</body>

</html>
