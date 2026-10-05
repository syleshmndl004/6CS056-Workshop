<?php

test('the home page redirects to students', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('students.index'));
});
