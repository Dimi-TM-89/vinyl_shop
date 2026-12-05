<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Vinyl Shop {{ isset($title) ? ': ' . strtolower($title) : '' }}</title>
    <meta name="description" content="{{ $description ?? 'Welcome to the Vinyl Shop' }}">
    @include('layouts.vinylshop.favicons')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
    @stack('styles')
</head>
<body class="min-h-screen bg-white antialiased dark:bg-zinc-900 dark:text-white">
{{-- Sidebar section --}}
<flux:sidebar sticky collapsible="mobile"
              class="bg-zinc-50/80 dark:bg-zinc-900/80 border-e border-zinc-200 dark:border-zinc-700 backdrop-blur-xs">
    <flux:sidebar.header>
        <x-app-logo :sidebar="true" href="{{ route('home') }}" wire:navigate />
        <flux:sidebar.collapse class="lg:hidden" />
    </flux:sidebar.header>
    <flux:separator variant="subtle"/>
    {{-- Navbar at the top of the sidebar --}}
    @include('layouts.vinylshop.navbar')
    <flux:spacer/>
    {{-- Profile section on the bottom of the sidebar --}}
    @include('layouts.vinylshop.profile')
</flux:sidebar>

{{-- open/close sidebar on mobile --}}
<flux:header class="lg:hidden">
    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left"/>
</flux:header>

{{-- Main section --}}
<flux:main class="max-w-400">
    <div class="flex items-center justify-between h-10">
        <flux:heading size="xl" level="1">{{ $title ?? "Welcome to the Vinyl Shop" }}</flux:heading>
        @include('layouts.vinylshop.toggle_mode')
    </div>
    <flux:separator variant="subtle" class="mt-2 mb-4"/>
    {{ $slot }}
</flux:main>

{{-- Info section --}}
@include('layouts.vinylshop.info')

@fluxScripts
@stack('scripts')
</body>
</html>
