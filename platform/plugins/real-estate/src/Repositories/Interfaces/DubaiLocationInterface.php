<?php

namespace Botble\RealEstate\Repositories\Interfaces;

use Botble\Support\Repositories\Interfaces\RepositoryInterface;
use Illuminate\Support\Collection;

interface DubaiLocationInterface extends RepositoryInterface
{
    /**
     * @param array $filters
     * @param array $params
     * @return array
     */
    public function getDubaiLocations($filters = [], $params = []);

    /**
     * @param int $projectId
     * @param int $limit
     * @return Collection
     */
    public function getRelatedDubaiLocations(int $dubaiLocationId, $limit = 4);
}
