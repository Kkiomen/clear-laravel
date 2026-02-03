<?php

test('health endpoint returns ok status', function () {
    $response = $this->get('/api/health');

    $response->assertStatus(200);
    $response->assertJson(['status' => 'ok']);
});
