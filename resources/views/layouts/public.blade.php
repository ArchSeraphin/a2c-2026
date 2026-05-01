<!DOCTYPE html>
<html lang="fr" class="bg-bg text-ink">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="preload" as="font" type="font/woff2" href="/fonts/inter-600-latin.woff2" crossorigin>

  <x-meta
    :title="$metaTitle ?? null"
    :description="$metaDescription ?? null"
    :canonical="$canonical ?? null"
    :og-image="$ogImage ?? null"
    :noindex="$noindex ?? false"
  />

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="icon" href="/favicon.ico" sizes="any">
</head>
<body class="font-sans">
  <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:bg-green focus:text-white focus:px-3 focus:py-2 focus:rounded-md-token">
    Aller au contenu
  </a>

  <x-header />

  <main id="main" class="max-w-page mx-auto px-14 py-16">
    {{ $slot }}
  </main>

  <x-footer />
</body>
</html>
