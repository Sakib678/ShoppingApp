@props(['product'])
@php
$path = $product->image;
$demo = is_string($path) && preg_match('~^replay/[a-z0-9-]+\.svg$~D', $path) && is_file(public_path($path));
$upload = is_string($path) && preg_match('~^product_images/[a-zA-Z0-9_-]+\.[a-zA-Z0-9]+$~D', $path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($path);
@endphp
@if($demo || $upload)<img src="{{ $demo ? asset($path) : asset('storage/'.$path) }}" alt="Cover of {{ $product->title }}" loading="lazy" width="480" height="560">
@else<div class="cover-fallback"><span>REPLAY / {{ $product->productType->type ?? 'Title' }}</span><strong>{{ $product->title }}</strong><small>{{ $product->name }}</small></div>@endif