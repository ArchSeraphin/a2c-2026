<?php

it('responds 200 with status ok on /healthz', function () {
    $response = $this->get('/healthz');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'application/json');
    $response->assertExactJson([
        'status' => 'ok',
        'app' => 'A2C Énergies',
    ]);
});
