<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class DemoEchecTest extends TestCase
{
    public function test_erreur_volontaire(): void
    {
        $this->assertTrue(false, 'Erreur volontaire pour la demo');
    }
}
