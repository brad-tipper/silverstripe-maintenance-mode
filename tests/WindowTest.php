<?php

namespace BradTipper\MaintenanceMode\Tests;

use BradTipper\MaintenanceMode\Window;
use PHPUnit\Framework\TestCase;

class WindowTest extends TestCase
{
    public function testNoDatesIsAlwaysOn(): void
    {
        $window = Window::fromStrings(null, '');
        $this->assertTrue($window->contains(0));
        $this->assertTrue($window->contains(PHP_INT_MAX));
    }

    public function testStartIsInclusiveAndEndIsExclusive(): void
    {
        $start = strtotime('2026-12-03 09:00:00');
        $end = strtotime('2026-12-03 17:00:00');
        $window = Window::fromStrings('2026-12-03 09:00:00', '2026-12-03 17:00:00');

        $this->assertFalse($window->contains($start - 1));
        $this->assertTrue($window->contains($start));
        $this->assertTrue($window->contains($end - 1));
        $this->assertFalse($window->contains($end));
    }

    public function testOpenEndedAndOpenStarted(): void
    {
        $from = Window::fromStrings('2026-12-03 09:00:00', null);
        $this->assertFalse($from->contains(strtotime('2026-12-03 08:59:59')));
        $this->assertTrue($from->contains(strtotime('2030-01-01')));

        $until = Window::fromStrings(null, '2026-12-03 09:00:00');
        $this->assertTrue($until->contains(strtotime('2020-01-01')));
        $this->assertFalse($until->contains(strtotime('2026-12-03 09:00:00')));
    }

    public function testEmptyDatabaseDatesAreIgnored(): void
    {
        $window = Window::fromStrings('0000-00-00 00:00:00', '  ');
        $this->assertNull($window->start);
        $this->assertNull($window->end);
    }
}
