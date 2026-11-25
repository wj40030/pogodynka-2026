<?php

namespace App\Tests\Entity;

use App\Entity\Measurement;
use PHPUnit\Framework\TestCase;

class MeasurementTest extends TestCase
{
    public function testGetFahrenheit(): void
    {
        $measurement = new Measurement();

        $measurement->setCelsius('0');
        $this->assertSame(32.0, $measurement->getFahrenheit());

        $measurement->setCelsius('-100');
        $this->assertSame(-148.0, $measurement->getFahrenheit());

        $measurement->setCelsius('100');
        $this->assertSame(212.0, $measurement->getFahrenheit());
    }
}
