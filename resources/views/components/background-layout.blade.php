@props(['title' => 'Discover'])
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><meta name="robots" content="noindex, nofollow"><title>{{ $title }} | Replay</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="replay"><a class="skip" href="#main">Skip to content</a>@include('components.menu-bar')
<main id="main" class="shell">
@if(session('catalogue_status'))
    <p role="status" class="catalogue-status">{{ session('catalogue_status') }}</p>
@endif
{{ $slot }}</main>
<footer class="shell replay-footer"><strong>REPLAY<span>.</span></strong><p>Books. Music. Games. &nbsp; | &nbsp; Fictional portfolio catalogue — no purchases.</p></footer></body></html>
