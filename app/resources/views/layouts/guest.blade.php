@php
    $campusName = $siteSettings['campus_name'] ?? 'Universitas Nusantara';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login Admin — Portal PMB ' . $campusName)</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-light-surface-container-low text-light-on-surface font-body antialiased">
    <main class="min-h-screen flex flex-col items-center justify-center px-4 py-8 sm:p-6">
        @yield('content')
    </main>
</body>
</html>
