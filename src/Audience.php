<?php

namespace BradTipper\MaintenanceMode;

/** Who maintenance applies to. Everyone else carries on as normal. */
enum Audience: string
{
    case Everyone = 'everyone';
    case SignedOut = 'signed-out';
    case SignedIn = 'signed-in';
    case NonAdmins = 'non-admins';

    public function label(): string
    {
        return match ($this) {
            self::Everyone => 'Everyone',
            self::SignedOut => 'Signed-out visitors only',
            self::SignedIn => 'Signed-in users only',
            self::NonAdmins => 'Everyone except administrators',
        };
    }

    /**
     * @param bool $signedIn whether the person is signed in
     * @param bool $admin whether they are an administrator (ignored when signed out)
     */
    public function covers(bool $signedIn, bool $admin): bool
    {
        return match ($this) {
            self::Everyone => true,
            self::SignedOut => !$signedIn,
            self::SignedIn => $signedIn,
            self::NonAdmins => !($signedIn && $admin),
        };
    }

    /** @return array<string, string> value => label, for a dropdown */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }
        return $options;
    }
}
