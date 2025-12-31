<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreScenarioRequest;
use App\Http\Requests\Api\V1\UpdateScenarioRequest;
use App\Http\Resources\V1\ScenarioResource;
use App\Http\Services\ScenarioService;

class ScenarioController extends Controller
{
    protected ScenarioService $scenarioService;

    public function __construct(ScenarioService $scenarioService)
    {
        $this->scenarioService = $scenarioService;
    }

    /**
     * Display a listing of the scenarios.
     */
    public function index()
    {
        $activeOnly = request()->boolean('active_only', false);

        $scenarios = $activeOnly
            ? $this->scenarioService->getActiveScenarios(request('per_page', 15))
            : $this->scenarioService->getAllScenarios(request('per_page', 15));

        return api_success([
            'scenarios' => ScenarioResource::collection($scenarios->items()),
            'pagination' => [
                'current_page' => $scenarios->currentPage(),
                'last_page' => $scenarios->lastPage(),
                'per_page' => $scenarios->perPage(),
                'total' => $scenarios->total(),
            ],
        ]);
    }

    /**
     * Display the specified scenario.
     */
    public function show(int $id)
    {
        $scenario = $this->scenarioService->getScenarioById($id);

        if (! $scenario) {
            return api_error('Scenario not found', 'SCENARIO_NOT_FOUND', 404);
        }

        return api_success([
            'scenario' => new ScenarioResource($scenario),
        ]);
    }

    /**
     * Store a newly created scenario.
     */
    public function store(StoreScenarioRequest $request)
    {
        $data = $request->validated();
        $roleIds = $data['role_ids'] ?? [];
        unset($data['role_ids']);

        $scenario = $this->scenarioService->createScenario($data);

        if (! empty($roleIds)) {
            $this->scenarioService->attachRoles($scenario, $roleIds);
            $scenario->load('roles');
        }

        return api_success([
            'scenario' => new ScenarioResource($scenario),
            'message' => 'Scenario created successfully',
        ], 201);
    }

    /**
     * Update the specified scenario.
     */
    public function update(UpdateScenarioRequest $request, int $id)
    {
        $scenario = $this->scenarioService->getScenarioById($id);

        if (! $scenario) {
            return api_error('Scenario not found', 'SCENARIO_NOT_FOUND', 404);
        }

        $data = $request->validated();
        $roleIds = $data['role_ids'] ?? null;
        unset($data['role_ids']);

        if (! empty($data)) {
            $this->scenarioService->updateScenario($scenario, $data);
        }

        if ($roleIds !== null) {
            $this->scenarioService->attachRoles($scenario, $roleIds);
        }

        $scenario->load('roles');

        return api_success([
            'scenario' => new ScenarioResource($scenario->fresh(['roles'])),
            'message' => 'Scenario updated successfully',
        ]);
    }

    /**
     * Remove the specified scenario.
     */
    public function destroy(int $id)
    {
        $scenario = $this->scenarioService->getScenarioById($id);

        if (! $scenario) {
            return api_error('Scenario not found', 'SCENARIO_NOT_FOUND', 404);
        }

        $this->scenarioService->deleteScenario($scenario);

        return api_success([
            'message' => 'Scenario deleted successfully',
        ]);
    }
}
