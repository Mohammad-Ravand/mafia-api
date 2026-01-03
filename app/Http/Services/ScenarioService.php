<?php

namespace App\Http\Services;

use App\Models\Scenario;
use Illuminate\Database\Eloquent\Collection;

class ScenarioService
{
    /**
     * Get all scenarios with pagination
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAllScenarios(int $perPage = 15)
    {
        return Scenario::with('roles')
            ->latest('id')
            ->paginate($perPage);
    }

    /**
     * Get only active scenarios
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getActiveScenarios(int $page = 1)
    {
        return Scenario::select('id', 'name', 'active')
            ->with('roles')
            ->where('active', true)
            ->latest('id')
            ->paginate(null, ['*'], 'page', $page);
    }

    /**
     * Get a single scenario by ID
     *
     * @param int $id
     * @return Scenario|null
     */
    public function getScenarioById(int $id): ?Scenario
    {
        return Scenario::with('roles')->find($id);
    }

    /**
     * Create a new scenario
     *
     * @param array $data
     * @return Scenario
     */
    public function createScenario(array $data): Scenario
    {
        return Scenario::create($data);
    }

    /**
     * Update a scenario
     *
     * @param Scenario $scenario
     * @param array $data
     * @return bool
     */
    public function updateScenario(Scenario $scenario, array $data): bool
    {
        return $scenario->update($data);
    }

    /**
     * Delete a scenario
     *
     * @param Scenario $scenario
     * @return bool|null
     */
    public function deleteScenario(Scenario $scenario): ?bool
    {
        return $scenario->delete();
    }

    /**
     * Attach roles to scenario
     *
     * @param Scenario $scenario
     * @param array $roleIds
     * @return void
     */
    public function attachRoles(Scenario $scenario, array $roleIds): void
    {
        $scenario->roles()->sync($roleIds);
    }
}
