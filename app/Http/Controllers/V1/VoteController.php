<?php

namespace App\Http\Controllers\V1;

use App\Enums\VoteType;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\GetVotesRequest;
use App\Http\Requests\V1\StoreVoteRequest;
use App\Http\Resources\V1\VoteResource;
use App\Http\Services\VoteService;
use App\Models\Game;

class VoteController extends Controller
{
    protected VoteService $voteService;

    public function __construct(VoteService $voteService)
    {
        $this->voteService = $voteService;
    }

    /**
     * Store a newly created vote.
     */
    public function store(StoreVoteRequest $request,Game $game)
    {
        try {
            $data = $request->validated();
            $userId = auth()->id;

            $vote = $this->voteService->createVote($data, $userId,$game);

            // Load relationships
            $vote->load(['game', 'gameTurn', 'voter', 'voted']);

            return api_success([
                'vote' => new VoteResource($vote),
            ], 'Vote created successfully', 201);
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 'VOTE_ERROR', 400);
        }
    }

    /**
     * Get voting report for current game turn.
     */
    public function report(GetVotesRequest $request,Game $game)
    {
        try {
            $data = $request->validated();
            $report = $this->voteService->getVotingReport($game,$data);

            return api_success($report, 'Voting report retrieved successfully');
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 'VOTING_REPORT_ERROR', 400);
        }
    }
}
