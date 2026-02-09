<?php

namespace App\Http\Services;

use App\Models\Game;
use App\Models\NightAction;
use Illuminate\Pagination\Paginator;

class ActionReportService
{
    /**
     * Get action report for a specific game.
     * Groups actions by game turn and includes all related data.
     *
     * @param Game $game
     * @param int $perPage
     * @return Paginator
     */
    public function getActionReport(Game $game, array $data): NightAction|null
    {
        $nightAction = NightAction::with('game')->first();

        $nightAction =  NightAction::where('game_id', $game->id)
            ->when(array_key_exists('game_turn_id', $data), function ($q) use ($data) {
                return $q->where('game_turn_id', $data['game_turn_id']);
            })
            ->with([
                'player.user' => function ($q) {
                    // include the primary key and any foreign keys used by relations (e.g. role_id)
                    $q->select('id','full_name');
                },
                'player.role' => function ($q) {
                    $q->select('id', 'name');
                },
                'targetPlayer.user' => function ($q) {
                    // include the primary key and any foreign keys used by relations (e.g. role_id)
                    $q->select('id','full_name');
                },
                'targetPlayer.role' => function ($q) {
                    $q->select('id', 'name');
                },
            ])
            ->orderBy('game_turn_id', 'desc')
            ->orderBy('created_at', 'desc')
            ->first();
        return $nightAction;
    }
}
