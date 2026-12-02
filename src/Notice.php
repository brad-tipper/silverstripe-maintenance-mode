<?php

namespace BradTipper\MaintenanceMode;

use SilverStripe\Security\Member;

/** The maintenance announcement that is in force right now. */
final class Notice
{
    public function __construct(
        public readonly Mode $mode,
        public readonly Audience $audience,
        public readonly string $messageHtml,
        public readonly ?int $pageId,
        public readonly ?string $pageTitle,
        public readonly ?string $pageUrl,
        public readonly ?int $startsAt,
        public readonly ?int $endsAt,
    ) {
    }

    /** Whether this person is affected: `null` is a signed-out visitor. */
    public function appliesTo(?Member $member): bool
    {
        return $this->audience->covers($member !== null, $member !== null && Maintenance::isAdmin($member));
    }

    /** The same notice shown another way, such as a native app that always goes full screen. */
    public function withMode(Mode $mode): self
    {
        return new self(
            $mode,
            $this->audience,
            $this->messageHtml,
            $this->pageId,
            $this->pageTitle,
            $this->pageUrl,
            $this->startsAt,
            $this->endsAt,
        );
    }

    /** The message as plain text, for places that cannot show HTML (native apps, logs). */
    public function messageText(): string
    {
        return self::htmlToText($this->messageHtml);
    }

    public static function htmlToText(string $html): string
    {
        $breaks = ['</p>', '</li>', '</h1>', '</h2>', '</h3>', '<br>', '<br/>', '<br />'];
        $text = html_entity_decode(strip_tags(str_ireplace($breaks, "\n", $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim((string) preg_replace("/[ \t]*\n[ \t\n]*/", "\n", $text));
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $text = $this->messageText();
        return [
            'mode' => $this->mode->value,
            'messageHtml' => $this->messageHtml !== '' ? $this->messageHtml : null,
            'messageText' => $text !== '' ? $text : null,
            'pageTitle' => $this->pageTitle,
            'pageUrl' => $this->pageUrl,
            'startsAt' => $this->startsAt !== null ? gmdate(DATE_ATOM, $this->startsAt) : null,
            'endsAt' => $this->endsAt !== null ? gmdate(DATE_ATOM, $this->endsAt) : null,
        ];
    }
}
