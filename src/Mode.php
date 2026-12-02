<?php

namespace BradTipper\MaintenanceMode;

/** How maintenance is shown: over everything, or as a bar above the content. */
enum Mode: string
{
    case FullScreen = 'fullscreen';
    case NoticeBar = 'notice-bar';

    public function label(): string
    {
        return match ($this) {
            self::FullScreen => 'Full screen (replaces the page)',
            self::NoticeBar => 'Notice bar (above the content on every page)',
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
