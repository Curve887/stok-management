<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  @include('layout.partials.auth-head')
  <title>@yield('title', config('app.name', 'Management Stok'))</title>
</head>

<body>
  @yield('content')

  @include('layout.partials.auth-scripts')
  @stack('page-scripts')
</body>

</html>
