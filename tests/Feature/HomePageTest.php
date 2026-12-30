<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_the_home_page_introduces_jigar_and_links_to_every_page(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Backend engineer who loves to build');

        foreach (['about', 'experience', 'projects', 'open-source', 'talks', 'contact'] as $page) {
            $response->assertSee('href="'.route($page).'"', false);
        }
    }

    public function test_the_menu_button_is_wired_to_the_navigation_it_opens(): void
    {
        $response = $this->get(route('home'));

        $response->assertSee('data-nav-toggle', false);
        $response->assertSee('aria-controls="site-nav"', false);
        $response->assertSee('<nav class="site-nav" id="site-nav"', false);
    }

    public function test_the_availability_badge_is_hidden_until_it_is_configured(): void
    {
        config(['portfolio.availability' => null]);

        $this->get(route('home'))->assertDontSee('hero__badge', false);

        config(['portfolio.availability' => 'Open to new work']);

        $this->get(route('home'))->assertSee('Open to new work');
    }

    public function test_the_stat_row_can_be_switched_off(): void
    {
        config(['portfolio.show_stats' => false]);

        $this->get(route('home'))->assertDontSee('Years of experience');
    }
}
