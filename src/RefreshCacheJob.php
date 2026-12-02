<?php

namespace BradTipper\MaintenanceMode;

use Symbiote\QueuedJobs\Services\AbstractQueuedJob;

/**
 * Runs when maintenance is due to start or end, so stored pages (and the Cloudflare edge) are rebuilt
 * with or without the notice. The API and full-screen blocking read the clock directly and never wait for this.
 *
 * @property int|null $boundary
 */
class RefreshCacheJob extends AbstractQueuedJob
{
    public function __construct(?int $boundary = null)
    {
        $this->boundary = $boundary;
    }

    public function getTitle(): string
    {
        return 'Maintenance mode: refresh the page cache';
    }

    /** Two jobs for the same moment are one job. */
    public function getSignature(): string
    {
        return md5(static::class . '|' . $this->boundary);
    }

    public function process(): void
    {
        $cache = 'BradTipper\CloudflarePageCache\Cache\AppCache';
        $scope = 'BradTipper\CloudflarePageCache\Cache\BustsSiteCache';
        if (class_exists($cache) && class_exists($scope)) {
            $cache::bump($scope::SCOPE);
        }
        $this->isComplete = true;
    }
}
