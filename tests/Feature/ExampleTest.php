<?php

test('the root url redirects to the login page', function () {
    $this->get('/')->assertRedirect(route('login'));
});
