<?php

namespace Botble\RealEstate\Repositories\Caches;

use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\RealEstate\Repositories\Interfaces\ProjectSiteInterface;
use Botble\Support\Repositories\Caches\CacheAbstractDecorator;

class ProjectSiteCacheDecorator extends CacheAbstractDecorator implements ProjectSiteInterface
{
    /**
     * {@inheritdoc}
     */
    public function getProjectSites($filters = [], $params = [])
    {
        return $this->getDataIfExistCache(__FUNCTION__, func_get_args());
    }

    /**
     * {@inheritdoc}
     */
    public function getRelatedProjectSites(int $projectSiteId, $limit = 4)
    {
        return $this->getDataIfExistCache(__FUNCTION__, func_get_args());
    }
}
