@props([
  'title' => null,
  'description' => null,
  'canonical' => null,
  'ogImage' => null,
  'noindex' => false,
])

@php
$brand = config('app.name');
$fullTitle = $title ? "$title · $brand" : "$brand · Installateur photovoltaïque & bornes de recharge en Auvergne-Rhône-Alpes";
$desc = $description ?? "A2C Énergies installe panneaux photovoltaïques et bornes de recharge en Auvergne-Rhône-Alpes. Étude gratuite, certifications RGE, suivi de production.";
$canonical = $canonical ?? url()->current();
$ogImage = $ogImage ?? asset('img/og-default.jpg');
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $desc }}">
<link rel="canonical" href="{{ $canonical }}">
@if($noindex)<meta name="robots" content="noindex, nofollow">@endif

<meta property="og:type" content="website">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:locale" content="fr_FR">
<meta property="og:site_name" content="{{ $brand }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $desc }}">
<meta name="twitter:image" content="{{ $ogImage }}">
