<?php

it('renders home page with brand title and CTA', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('A2C Énergies', false);
    $response->assertSee('Étude gratuite', false);
    $response->assertSee('Reprenez la main sur', false);
});

it('home page exposes canonical and og:image', function () {
    $response = $this->get('/');
    $response->assertSee('<link rel="canonical"', false);
    $response->assertSee('<meta property="og:image"', false);
});
