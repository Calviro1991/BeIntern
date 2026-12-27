<?php

test('guests are redirected to the login page', function () {
    $this->get('/')
        ->assertRedirect(route('login'));
});

test('the login page is accessible', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('BeIntern');
});

test('the dashboard requires authentication', function () {
    $this->get('/dashboard')
        ->assertRedirect(route('login'));
});
