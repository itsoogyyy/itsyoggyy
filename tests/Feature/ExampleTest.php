<?php

test('the application redirects to the student dashboard', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('students.index'));
});
