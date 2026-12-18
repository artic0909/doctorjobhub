<?php

it('renders all public frontend pages successfully', function (string $uri) {
    $this->get($uri)->assertOk();
})->with([
    '/',
    '/jobs',
    '/doctors',
    '/hospitals',
    '/plans',
    '/about-us',
    '/contact-us',
    '/privacy-policy',
    '/terms-and-conditions',
    '/doctor/login',
    '/doctor/register',
    '/hospital/login',
    '/hospital/register',
    '/account/forgot-password',
]);
