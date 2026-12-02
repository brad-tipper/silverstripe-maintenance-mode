<?php

namespace BradTipper\MaintenanceMode;

use SilverStripe\CMS\Controllers\ContentController;
use SilverStripe\Control\HTTPResponse;
use SilverStripe\Control\HTTPResponse_Exception;
use SilverStripe\Core\Extension;
use SilverStripe\Model\ArrayData;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\Security\Security;
use SilverStripe\SiteConfig\SiteConfig;

/**
 * On the public website: full screen maintenance replaces the page (a 503, or a redirect to the chosen
 * page), and `$MaintenanceNotice` in a template draws the notice bar. The CMS, the API and the login
 * screens are not content controllers, so they are never held up.
 *
 * @extends Extension<ContentController>
 */
class MaintenanceControllerExtension extends Extension
{
    public function onBeforeInit(): void
    {
        $notice = Maintenance::notice();
        if (!$notice || $notice->mode !== Mode::FullScreen || !$notice->appliesTo(Security::getCurrentUser())) {
            return;
        }
        $page = method_exists($this->getOwner(), 'data') ? $this->getOwner()->data() : null;
        if (Maintenance::isNoticePage($page, $notice)) {
            return;
        }

        if ($notice->pageUrl !== null) {
            $response = HTTPResponse::create('', 302);
            $response->addHeader('Location', $notice->pageUrl);
            $response->addHeader('Cache-Control', 'no-store');
            throw new HTTPResponse_Exception($response);
        }
        throw new HTTPResponse_Exception($this->fullScreenResponse($notice));
    }

    /** The notice bar for the top of every page. Add `$MaintenanceNotice` to the page template. */
    public function maintenanceNotice(): ?DBHTMLText
    {
        $notice = Maintenance::notice();
        if (!$notice || $notice->mode !== Mode::NoticeBar || !$notice->appliesTo(Security::getCurrentUser())) {
            return null;
        }
        return ArrayData::create($this->templateData($notice))->renderWith('BradTipper\MaintenanceMode\MaintenanceBar');
    }

    private function fullScreenResponse(Notice $notice): HTTPResponse
    {
        $html = ArrayData::create($this->templateData($notice))->renderWith('BradTipper\MaintenanceMode\MaintenanceScreen');
        $response = HTTPResponse::create((string) $html, 503);
        $response->addHeader('Content-Type', 'text/html; charset=utf-8');
        $response->addHeader('Cache-Control', 'no-store');
        if ($notice->endsAt !== null && $notice->endsAt > time()) {
            $response->addHeader('Retry-After', (string) ($notice->endsAt - time()));
        }
        return $response;
    }

    /** @return array<string, mixed> */
    private function templateData(Notice $notice): array
    {
        return [
            'SiteTitle' => SiteConfig::current_site_config()->Title,
            'MessageHtml' => DBHTMLText::create()->setValue($notice->messageHtml),
            'HasMessage' => $notice->messageHtml !== '',
            'PageTitle' => $notice->pageTitle,
            'PageUrl' => $notice->pageUrl,
        ];
    }
}
