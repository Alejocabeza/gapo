<?php

use function Pest\Laravel\get;
use function Pest\Laravel\post;
use Illuminate\Support\Facades\Session;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
});

it('redirects to pricing when accessing register without a selected plan', function () {
    get(route('register'))
        ->assertRedirect(route('pricing'));
});

it('allows access to register after selecting a plan in pricing', function () {
    // We can simulate selecting a plan by passing it as a query parameter
    // as our middleware handles both session and query params
    get(route('register', ['plan' => 'pro']))
        ->assertOk()
        ->assertViewIs('auth.register');
    
    expect(session('selected_plan'))->toBe('pro');
});

it('shows the checkout page for a valid plan', function () {
    get(route('checkout', ['plan' => 'pro']))
        ->assertOk()
        ->assertViewIs('checkout')
        ->assertSee('Plan Pro')
        ->assertSee('$49,99');
});

it('redirects to pricing for an invalid plan in checkout', function () {
    get(route('checkout', ['plan' => 'invalid']))
        ->assertRedirect(route('pricing'));
});

it('sets the session and redirects to register after successful checkout process', function () {
    $this->withoutMiddleware();
    post(route('checkout.process'), ['plan' => 'business'])
        ->assertRedirect(route('register'))
        ->assertSessionHas('selected_plan', 'business');
    
    get(route('register'))
        ->assertOk()
        ->assertViewIs('auth.register');
});

it('does not show the free plan on the pricing page', function () {
    get(route('pricing'))
        ->assertOk()
        ->assertDontSee('Free')
        ->assertSee('Pro')
        ->assertSee('Business');
});
