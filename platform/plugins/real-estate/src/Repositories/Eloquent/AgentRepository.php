<?php

namespace Botble\RealEstate\Repositories\Eloquent;

use Botble\Support\Repositories\Eloquent\RepositoriesAbstract;
use Botble\RealEstate\Repositories\Interfaces\AgentInterface;
use Botble\Base\Enums\BaseStatusEnum;

class AgentRepository extends RepositoriesAbstract implements AgentInterface
{
	/**
     * {@inheritdoc}
     */
    public function getAgents($filters = [], $params = [])
    {
        $filters = array_merge([
            'keyword'     => null,
            'type'        => null,
            'group'     => null,
            'title'    => null,
            'email' => null,
        ], $filters);
        // print_r($filters);exit;
        $params = array_merge([
            'condition' => [],
            'order_by'  => [
                'agents.created_at'        => 'DESC',
                'agents.status' => BaseStatusEnum::PUBLISHED,
            ],
            'take'      => null,
            'paginate'  => [
                'per_page'      => 20,
                'current_paged' => 1,
            ],
            'select'    => [
                'agents.*',
            ],
            'with'      => [],
        ], $params);

        $this->model = $this->originalModel;

        $this->model = $this->model->notExpired();

        if ($filters['keyword'] !== null) {
            $this->model = $this->model
            ->where(function (Builder $query) use ($filters) {
                return $query
                ->where('agents.name', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhere('agents.title', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhere('agents.gruop', 'LIKE', '%' . $filters['keyword'] . '%');
            });
        }



        $agents = $this->advancedGet($params);
        $abc = $props->groupBy('group');
        // dd($abc);exit;
        $grps = array();
        foreach ($abc as $group => $agents) {

                $grps[$group] = count($agents);            

        }
        if(!empty($grps))
            ksort($grps);
        $response = array();
        $response['agents'] = $agents;
        $response['grps'] = $grps;
        
        return $response; 
        
    }

    /**
     * {@inheritDoc}
     */
    public function getAgent(int $agentID, array $with = [])
    {
        $params = [
            'condition' => [
                'agents.id'                => $agentID,
                'agents.status' => BaseStatusEnum::PUBLISHED,
            ],
            'with'      => $with,
            'take'      => 1,
        ];

        $this->model = $this->originalModel;

        return $this->advancedGet($params);
    }
}
