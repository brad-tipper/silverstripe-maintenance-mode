> **Beta:** this repo is considered beta and should not be used in production.

# silverstripe-maintenance-mode

A maintenance mode for Silverstripe 6 sites, set in the CMS: a switch, a message or a page, a start and end time, how to show it and who sees it.

```sh
composer require bradtipper/silverstripe-maintenance-mode
```

Run `sake db:build --flush`, then open **Settings, Maintenance**.

## Settings

| Setting | Options |
| --- | --- |
| Maintenance mode is on | on / off |
| How to show it | **Full screen** replaces the page; **Notice bar** sits above the content on every page |
| Who sees it | Everyone; signed-out visitors only; signed-in users only; everyone except administrators |
| What to show | A message (rich text), or a published page used as the coming soon page |
| Starts / Ends | Optional. No start means now, no end means until you switch it off |

Maintenance is on when the switch is on and the current time is inside the dates. There is nothing to switch off at the end time: it simply stops applying.

## On the website

- **Full screen with a message** shows only your message (no heading: add one in the editor if you want it) and answers every public page with a `503` and a `Retry-After` header when an end time is set.
- **Full screen with a page** sends visitors to that page (`302`); the page itself stays reachable.
- **Notice bar**: add `$MaintenanceNotice` to the page template, just inside `<body>`.

The CMS, the login screens and any API routes are not public pages, so they are never held up.

## In code

```php
use BradTipper\MaintenanceMode\Maintenance;
use BradTipper\MaintenanceMode\Mode;

$notice = Maintenance::notice();          // the notice in force now, or null
Maintenance::blocks($member);             // true when it applies to this person (null = signed out)
$notice?->withMode(Mode::FullScreen)->toArray();   // mode, messageHtml, messageText, pageTitle, pageUrl, startsAt, endsAt
```

`bradtipper/silverstripe-restful-framework` uses these to serve `GET /api/v1/maintenance` and to refuse sign-in while maintenance applies.

## Page cache

With `bradtipper/silverstripe-cloudflare-page-cache`, saving the settings already refreshes stored pages, and a queued job refreshes them again when a scheduled start or end arrives, so the server needs `sake tasks:ProcessJobQueueTask` on cron. Without it the API and full screen blocking are still exact, but a cached page may show or hide the notice bar until the next cache refresh.

## Configuration

```yaml
BradTipper\MaintenanceMode\Maintenance:
  admin_permission: ADMIN   # what counts as an administrator
```

## Tests

```sh
composer install
vendor/bin/phpunit
```
