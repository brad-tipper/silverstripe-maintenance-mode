<?php

namespace BradTipper\MaintenanceMode\Tests;

use BradTipper\MaintenanceMode\Audience;
use BradTipper\MaintenanceMode\Mode;
use BradTipper\MaintenanceMode\Notice;
use PHPUnit\Framework\TestCase;

class NoticeTest extends TestCase
{
    public function testHtmlToTextKeepsParagraphBreaks(): void
    {
        $html = '<p>We are <strong>upgrading</strong>.</p><p>Back at 5&nbsp;pm &amp; sooner.</p>';
        $this->assertSame("We are upgrading.\nBack at 5\u{a0}pm & sooner.", Notice::htmlToText($html));
    }

    public function testToArrayUsesNullsForMissingParts(): void
    {
        $url = 'https://example.test/soon';
        $notice = new Notice(Mode::NoticeBar, Audience::Everyone, '', 7, 'Coming soon', $url, null, null);
        $data = $notice->toArray();

        $this->assertSame('notice-bar', $data['mode']);
        $this->assertNull($data['messageHtml']);
        $this->assertNull($data['messageText']);
        $this->assertSame('https://example.test/soon', $data['pageUrl']);
        $this->assertNull($data['startsAt']);
        $this->assertNull($data['endsAt']);
    }

    public function testWithModeKeepsEverythingElse(): void
    {
        $notice = new Notice(Mode::NoticeBar, Audience::NonAdmins, '<p>Hi</p>', null, null, null, 100, 200);
        $full = $notice->withMode(Mode::FullScreen);

        $this->assertSame(Mode::FullScreen, $full->mode);
        $this->assertSame(Audience::NonAdmins, $full->audience);
        $this->assertSame('<p>Hi</p>', $full->messageHtml);
        $this->assertSame('1970-01-01T00:01:40+00:00', $full->toArray()['startsAt']);
        $this->assertSame(Mode::NoticeBar, $notice->mode);
    }
}
