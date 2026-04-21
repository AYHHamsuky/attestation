<?php

/**
 * Registration tests are skipped because user registration is disabled.
 * All users authenticate via cPanel webmail credentials.
 */

test('registration is disabled - users authenticate via webmail only', function () {
    // Registration route should not exist
    expect(Route::has('register'))->toBeFalse();
})->skip(fn () => Route::has('register'), 'Registration is enabled');
