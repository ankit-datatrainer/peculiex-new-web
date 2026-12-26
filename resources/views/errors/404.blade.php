@extends('layouts.site')
@php $seo = \App\Support\Seo::withDefaults(['title' => 'Page not found', 'robots' => 'noindex, nofollow']); @endphp
@section('content')
<x-page-hero class="page-hero--404" badge="Error 404" title="This page" accent="isn't here." lead="The link may be old or mistyped. Head back home, or browse our work and articles.">
  <a href="{{ route('home') }}" class="btn btn--primary btn--lg">Back to Home <x-icon name="arrow-right" /></a>
  <a href="{{ route('work') }}" class="btn btn--glass btn--lg">See Our Work</a>
</x-page-hero>
@endsection
