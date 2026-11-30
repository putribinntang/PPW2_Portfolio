<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPortfolioPagesTest extends TestCase
{
    public function test_home_and_about_present_portfolio_identity_and_public_navigation(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<title>Home</title>', false)
            ->assertSee('Putri Bintang')
            ->assertSee('Home')
            ->assertSee('About')
            ->assertDontSee('Curious by nature.')
            ->assertSee('Putri Bintang home')
            ->assertSee('tracking-tight">Putri Bintang</span>', false)
            ->assertDontSee('aria-label="Portfolio home"', false)
            ->assertSee(route('projects.index'))
            ->assertDontSee(route('admin.educations.index'));

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('<title>About</title>', false)
            ->assertSee('2nd-year Software Engineering student')
            ->assertSee('selected projects alongside my learning and experience');
    }
}
