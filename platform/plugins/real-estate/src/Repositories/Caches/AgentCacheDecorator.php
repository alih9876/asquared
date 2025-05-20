<?php

namespace Botble\RealEstate\Repositories\Caches;

use Botble\Support\Repositories\Caches\CacheAbstractDecorator;
use Botble\RealEstate\Repositories\Interfaces\AgentInterface;

class AgentCacheDecorator extends CacheAbstractDecorator implements AgentInterface
{
	 /**
     * {@inheritdoc}
     */
    public function getAgents($filters = [], $params = [])
    {
        return $this->getDataIfExistCache(__FUNCTION__, func_get_args());
    }
	/**
     * {@inheritdoc}
     */
    public function getAgent(int $propertyId, array $with = [])
    {
        return $this->getDataIfExistCache(__FUNCTION__, func_get_args());
    }
}
