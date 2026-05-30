<?php

test('the public projects endpoint returns a successful response', function () {
    $response = $this->getJson('/api/projects');

    $response->assertStatus(200);
});
