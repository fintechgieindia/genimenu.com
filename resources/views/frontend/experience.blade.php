@extends('layouts.frontend-master')

@section('content')
@include('frontend.partials.dining-experience-section')

@push('scripts')
  @php
    $viteHot = file_exists(public_path('build/hot'));
    $viteManifestPath = public_path('build/manifest.json');
    $viteManifest = (!$viteHot && file_exists($viteManifestPath))
      ? (json_decode(file_get_contents($viteManifestPath), true) ?: [])
      : [];
    $requestedVite = [
      'resources/css/dining-experience.css',
      'resources/js/animations/dining-experience.js',
    ];
    $availableVite = $viteHot
      ? $requestedVite
      : array_values(array_filter($requestedVite, fn ($entry) => array_key_exists($entry, $viteManifest)));
  @endphp

  @if(!empty($availableVite))
    @vite($availableVite)
  @endif

  @if(!$viteHot && !array_key_exists('resources/css/dining-experience.css', $viteManifest))
    <link rel="stylesheet" href="{{ asset('assets/experience/dining-experience.css') }}?v={{ @filemtime(public_path('assets/experience/dining-experience.css')) ?: '1' }}">
  @endif
  @if(!$viteHot && !array_key_exists('resources/js/animations/dining-experience.js', $viteManifest))
    <script defer src="{{ asset('assets/experience/dining-experience.js') }}?v={{ @filemtime(public_path('assets/experience/dining-experience.js')) ?: '1' }}"></script>
  @endif
@endpush
@endsection
