<?php

namespace BradTipper\MaintenanceMode;

/** The optional start and end of a maintenance period. A missing end means "until switched off". */
final class Window
{
    public function __construct(
        public readonly ?int $start,
        public readonly ?int $end,
    ) {
    }

    /** Builds a window from CMS datetime strings (server time zone), ignoring empty values. */
    public static function fromStrings(?string $start, ?string $end): self
    {
        return new self(self::parse($start), self::parse($end));
    }

    public function contains(int $now): bool
    {
        return ($this->start === null || $now >= $this->start)
            && ($this->end === null || $now < $this->end);
    }

    private static function parse(?string $value): ?int
    {
        $value = trim((string) $value);
        if ($value === '' || str_starts_with($value, '0000')) {
            return null;
        }
        $time = strtotime($value);
        return $time === false ? null : $time;
    }
}
