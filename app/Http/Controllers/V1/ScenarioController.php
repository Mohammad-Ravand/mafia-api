<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreScenarioRequest;
use App\Http\Requests\V1\UpdateScenarioRequest;
use App\Http\Resources\V1\ScenarioResource;
use App\Http\Resources\V1\ScenarioCollection;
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

        $scenarios = $this->scenarioService->getActiveScenarios(request('page', 1));

        return api_success(new ScenarioCollection($scenarios));
    }

    /**
     * Display the specified scenario.
     */
    public function show(int $id)
    {
        $scenario = $this->scenarioService->getScenarioById($id);

        if (! $scenario) {
            return api_error('Scenario not found', 404, 404);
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
        ],'Scenario created successfully', 201);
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
        ],'Scenario updated successfully');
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

        return api_success([],'Scenario deleted successfully');
    }
}
