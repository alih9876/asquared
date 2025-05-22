<?php

namespace Botble\RealEstate\Repositories\Caches;

use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\RealEstate\Repositories\Interfaces\DubaiLocationInterface;
use Botble\Support\Repositories\Caches\CacheAbstractDecorator;

class DubaiLocationCacheDecorator extends CacheAbstractDecorator implements DubaiLocationInterface
{
    /**
     * {@inheritdoc}
     */
    public function getDubaiLocations($filters = [], $params = [])
    {
        return $this->getDataIfExistCache(__FUNCTION__, func_get_args());
    }

    /**
     * {@inheritdoc}
     */
    public function getRelatedDubaiLocations(int $dubaiLocationId, $limit = 4)
    {
        return $this->getDataIfExistCache(__FUNCTION__, func_get_args());
    }
}
