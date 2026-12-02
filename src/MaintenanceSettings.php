<?php

namespace BradTipper\MaintenanceMode;

use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Core\Extension;
use SilverStripe\Core\Validation\ValidationResult;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\DatetimeField;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\OptionsetField;
use SilverStripe\Forms\TreeDropdownField;
use SilverStripe\SiteConfig\SiteConfig;
use Symbiote\QueuedJobs\Services\QueuedJobService;

/**
 * The maintenance settings, on the Maintenance tab of Settings.
 *
 * @extends Extension<SiteConfig>
 */
class MaintenanceSettings extends Extension
{
    private static array $db = [
        'MaintenanceEnabled' => 'Boolean',
        'MaintenanceMode' => 'Enum("fullscreen,notice-bar","fullscreen")',
        'MaintenanceAudience' => 'Enum("everyone,signed-out,signed-in,non-admins","everyone")',
        'MaintenanceSource' => 'Enum("message,page","message")',
        'MaintenanceMessage' => 'HTMLText',
        'MaintenanceStartsAt' => 'Datetime',
        'MaintenanceEndsAt' => 'Datetime',
    ];

    private static array $has_one = [
        'MaintenancePage' => SiteTree::class,
    ];

    public function updateCMSFields(FieldList $fields): void
    {
        $fields->addFieldsToTab('Root.Maintenance', [
            LiteralField::create(
                'MaintenanceIntro',
                '<p class="message notice">Switch maintenance on to show visitors a message or a page. '
                . 'Leave the dates empty to start now and run until you switch it off.</p>'
            ),
            CheckboxField::create('MaintenanceEnabled', 'Maintenance mode is on'),
            DropdownField::create('MaintenanceMode', 'How to show it', Mode::options()),
            DropdownField::create('MaintenanceAudience', 'Who sees it', Audience::options()),
            OptionsetField::create('MaintenanceSource', 'What to show', [
                'message' => 'A message',
                'page' => 'A page (shown as the coming soon page)',
            ]),
            HTMLEditorField::create('MaintenanceMessage', 'Message (when showing a message)')->setRows(8),
            TreeDropdownField::create('MaintenancePageID', 'Page (when showing a page)', SiteTree::class)
                ->setDescription(
                    'Must be published. Full screen shows it instead of the site; the notice bar links to it.'
                ),
            DatetimeField::create('MaintenanceStartsAt', 'Starts')
                ->setDescription('Optional. Server time.'),
            DatetimeField::create('MaintenanceEndsAt', 'Ends')
                ->setDescription('Optional. Server time. Maintenance switches itself off then.'),
        ]);
    }

    public function updateValidate(ValidationResult $result): void
    {
        $owner = $this->getOwner();
        if (!$owner->MaintenanceEnabled) {
            return;
        }
        if ($owner->MaintenanceSource === 'message' && trim(strip_tags((string) $owner->MaintenanceMessage)) === '') {
            $result->addFieldError('MaintenanceMessage', 'Write the message to show, or choose a page.');
        }
        if ($owner->MaintenanceSource === 'page' && !$owner->MaintenancePageID) {
            $result->addFieldError('MaintenancePageID', 'Choose the page to show, or write a message.');
        }
        $window = Window::fromStrings($owner->MaintenanceStartsAt, $owner->MaintenanceEndsAt);
        if ($window->start !== null && $window->end !== null && $window->end <= $window->start) {
            $result->addFieldError('MaintenanceEndsAt', 'The end must be after the start.');
        }
    }

    /** A saved schedule needs the page cache refreshed the moment maintenance begins and ends. */
    public function onAfterWrite(): void
    {
        $owner = $this->getOwner();
        if (!$owner->MaintenanceEnabled || !class_exists(QueuedJobService::class)) {
            return;
        }
        $window = Window::fromStrings($owner->MaintenanceStartsAt, $owner->MaintenanceEndsAt);
        foreach ([$window->start, $window->end] as $boundary) {
            if ($boundary !== null && $boundary > time()) {
                QueuedJobService::singleton()->queueJob(new RefreshCacheJob($boundary), date('Y-m-d H:i:s', $boundary));
            }
        }
    }
}
