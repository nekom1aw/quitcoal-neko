<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>QuitCoal</title>
  @include('components.favicon')
  <meta name="csrf-token" content="{{ csrf_token() }}">

  @vite('resources/css/app.css')
  @livewireStyles
  @include('components.cms.passkey-js')
  @include('components.cms.wajah-js')

</head>

<body class="flex flex-col min-h-screen bg-white text-slate-800 overflow-x-hidden">




  <main class="flex-1">
    @yield('content')
  </main>
  @livewireScripts
</body>

</html>