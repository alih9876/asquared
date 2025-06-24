<?php

namespace Botble\RealEstate\Repositories\Interfaces;

use Botble\Support\Repositories\Interfaces\RepositoryInterface;
use Illuminate\Support\Collection;

interface ProjectSiteInterface extends RepositoryInterface
{
    /**
     * @param array $filters
     * @param array $params
     * @return array
     */
    public function getProjectSites($filters = [], $params = []);

    /**
     * @param int $projectId
     * @param int $limit
     * @return Collection
     */
    public function getRelatedProjectSites(int $projectSiteId, $limit = 4);
}
