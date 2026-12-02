<?php

namespace BradTipper\MaintenanceMode\Tests;

use BradTipper\MaintenanceMode\Audience;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AudienceTest extends TestCase
{
    /** @return array<string, array{Audience, bool, bool, bool}> */
    public static function cases(): array
    {
        return [
            'everyone, signed out' => [Audience::Everyone, false, false, true],
            'everyone, member' => [Audience::Everyone, true, false, true],
            'everyone, admin' => [Audience::Everyone, true, true, true],
            'signed out only, signed out' => [Audience::SignedOut, false, false, true],
            'signed out only, member' => [Audience::SignedOut, true, false, false],
            'signed in only, signed out' => [Audience::SignedIn, false, false, false],
            'signed in only, member' => [Audience::SignedIn, true, false, true],
            'signed in only, admin' => [Audience::SignedIn, true, true, true],
            'non-admins, signed out' => [Audience::NonAdmins, false, false, true],
            'non-admins, member' => [Audience::NonAdmins, true, false, true],
            'non-admins, admin' => [Audience::NonAdmins, true, true, false],
        ];
    }

    #[DataProvider('cases')]
    public function testCovers(Audience $audience, bool $signedIn, bool $admin, bool $expected): void
    {
        $this->assertSame($expected, $audience->covers($signedIn, $admin));
    }

    public function testOptionsListEveryCase(): void
    {
        $this->assertSame(['everyone', 'signed-out', 'signed-in', 'non-admins'], array_keys(Audience::options()));
    }
}
