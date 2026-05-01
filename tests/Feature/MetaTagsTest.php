<?php

it('home page renders canonical, og and twitter meta tags', function () {
    $response = $this->get('/');

    $response->assertSee('<link rel="canonical" href="' . url('/') . '"', false);
    $response->assertSee('<meta property="og:type" content="website">', false);
    $response->assertSee('<meta property="og:locale" content="fr_FR">', false);
    $response->assertSee('<meta name="twitter:card" content="summary_large_image">', false);
});

it('home page title contains brand name', function () {
    $response = $this->get('/');

    $response->assertSee('<title>', false);
    $response->assertSee('A2C Énergies', false);
});
