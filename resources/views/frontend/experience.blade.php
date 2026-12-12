@extends('layouts.frontend-master')

@section('content')
@include('frontend.partials.dining-experience-section')

@push('scripts')
  @vite(['resources/css/dining-experience.css', 'resources/js/animations/dining-experience.js'])
@endpush
@endsection
