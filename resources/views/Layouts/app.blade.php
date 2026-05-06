<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Toko Buku')</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

  <nav class="bg-indigo-600 text-white px-6 py-4">
    <a href="{{ route('books.index') }}" class="font-bold text-lg">📚 Toko Buku</a>
  </nav>

  <main class="max-w-4xl mx-auto px-4 py-8">

    @foreach (['success', 'error', 'warning', 'info'] as $type)
      @if (session($type))
        @php
          $styles = match($type) {
            'success' => 'bg-green-50 border-green-400 text-green-800',
            'error'   => 'bg-red-50 border-red-400 text-red-800',
            'warning' => 'bg-yellow-50 border-yellow-400 text-yellow-800',
            'info'    => 'bg-blue-50 border-blue-400 text-blue-800',
            default   => 'bg-gray-50 border-gray-400 text-gray-800',
          };
          $icons = match($type) {
            'success' => '✅',
            'error'   => '❌',
            'warning' => '⚠️',
            'info'    => 'ℹ️',
            default   => '💬',
          };
        @endphp
        <div class="flex items-start gap-3 border-l-4 px-4 py-3 rounded-r-lg mb-4 {{ $styles }}" role="alert">
          <span class="text-lg">{{ $icons }}</span>
          <p class="text-sm font-medium">{{ session($type) }}</p>
        </div>
      @endif
    @endforeach

    @yield('content')

  </main>
</body>
</html>