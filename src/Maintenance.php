<?php

namespace BradTipper\MaintenanceMode;

use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Core\Config\Configurable;
use SilverStripe\Security\Member;
use SilverStripe\Security\Permission;
use SilverStripe\SiteConfig\SiteConfig;

/** Reads the maintenance settings from the CMS. Everything else asks this class. */
final class Maintenance
{
    use Configurable;

    /** The permission that makes someone an administrator for the "except administrators" audience. */
    private static string $admin_permission = 'ADMIN';

    /** The notice in force now (switched on and inside its dates, whoever it is for), or null. */
    public static function notice(?int $now = null): ?Notice
    {
        $config = SiteConfig::current_site_config();
        if (!$config->MaintenanceEnabled) {
            return null;
        }
        $window = Window::fromStrings($config->MaintenanceStartsAt, $config->MaintenanceEndsAt);
        if (!$window->contains($now ?? time())) {
            return null;
        }

        $page = null;
        if ($config->MaintenanceSource === 'page' && $config->MaintenancePageID) {
            $candidate = $config->MaintenancePage();
            // Only a published page can be shown to the public.
            $page = $candidate->exists() && $candidate->isPublished() ? $candidate : null;
        }
        $message = $config->MaintenanceSource === 'message' ? trim((string) $config->MaintenanceMessage) : '';
        if ($message === '' && $page === null) {
            return null;
        }

        return new Notice(
            Mode::tryFrom((string) $config->MaintenanceMode) ?? Mode::FullScreen,
            Audience::tryFrom((string) $config->MaintenanceAudience) ?? Audience::Everyone,
            $message,
            $page?->ID,
            $page?->Title,
            $page?->AbsoluteLink(),
            $window->start,
            $window->end,
        );
    }

    /** True when maintenance is in force and covers this person (`null` = signed out). */
    public static function blocks(?Member $member): bool
    {
        return self::notice()?->appliesTo($member) ?? false;
    }

    public static function isAdmin(Member $member): bool
    {
        return Permission::checkMember($member, (string) self::config()->get('admin_permission'));
    }

    /** Whether a page is the one chosen as the maintenance page (it must stay reachable). */
    public static function isNoticePage(?SiteTree $page, ?Notice $notice): bool
    {
        return $page !== null && $notice !== null && $notice->pageId !== null && (int) $page->ID === $notice->pageId;
    }
}
