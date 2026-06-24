<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Sleep;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ExampleTest extends DuskTestCase
{
    /**
     * A basic browser test example.
     */
    public function test_basic_example(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('contacts.create')
                    ->typeSlowly('name', 'Shahrukh')
                    ->typeSlowly('email', 'shahrukh134@example.com')
                    ->typeSlowly('message', 'Hello, this is a test message.')
                    ->press('Create Contact');
            Sleep::for(5)->seconds();
        });
    }
}
