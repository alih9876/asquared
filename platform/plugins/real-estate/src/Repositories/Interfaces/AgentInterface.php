<?php

namespace Botble\RealEstate\Repositories\Interfaces;

use Botble\Support\Repositories\Interfaces\RepositoryInterface;

interface AgentInterface extends RepositoryInterface
{
	/**
     * @param array $filters
     * @param array $params
     * @return array
     */
    public function getAgents($filters = [], $params = []);

    /**
     * @param int $propertyId
     * @param array $with
     * @return array
     */
    public function getAgent(int $propertyId, array $with = []);
}
