<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Aset frontend tidak dibutuhkan untuk menguji perilaku aplikasi.
        $this->withoutVite();
    }
}
