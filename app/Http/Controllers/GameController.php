<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MatchRoomModel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    // Configurable constants
    private $minBalance = 0.00; // Minimum balance to play
    private $entryFeeMultiplier = 1; // Deduct full bet amount as entry fee

    public function gamePage($gameId)
    {
        $game = MatchRoomModel::with('getMatchUserOne', 'getMatchUserTwo')
            ->where('id', $gameId)
            ->where('status', 1)
            ->first();
        if ($game) {
            if ($game->room_status == 1) {
                return view('website.game-page', compact('game'));
            } else {
                if ($game->winner_id) {
                    if ($game->winner_id == auth()->user()->id) {
                        return back()->with('success', 'Congrats! You won this game.');
                    } else {
                        return back()->with('error', 'Oops! You lose this match.');
                    }
                } else {
                    return view('website.game-page', compact('game'));
                }
            }
        } else {
            return back()->with('error', 'Match not found!');
        }
    }

    public function newGame(Request $request)
    {
        $request->validate([
            'betting_amount' => 'required|in:5,10,15,20,25'
        ]);

        $user = auth()->user();
        $betAmount = $request->betting_amount;
        $entryFee = $betAmount * $this->entryFeeMultiplier;

        // Check balance
        if ($user->balance < $entryFee) {
            return back()->with('error', 'Insufficient balance. Need at least $' . $entryFee);
        }

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
        $roomCode = Str::random(8, $characters);

        DB::beginTransaction();
        try {
            $matchRoomModel = new MatchRoomModel();
            $matchRoomModel->user_one = $user->id;
            $matchRoomModel->bet_amount = $betAmount;
            $matchRoomModel->room_code = $roomCode;
            $matchRoomModel->code_status = 0;
            $matchRoomModel->room_status = 1;
            $matchRoomModel->save();

            // Deduct entry fee
            $user->decrement('balance', $entryFee);

            DB::commit();
            return redirect()->route('game.Page', $matchRoomModel->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function enterGame(Request $request)
    {
        $request->validate([
            'room_code' => 'required|min:8'
        ]);

        $user = auth()->user();
        $matchRoomModel = MatchRoomModel::where('room_code', $request->room_code)
            ->where('room_status', 1)
            ->where('status', 1)
            ->first();

        if ($matchRoomModel) {
            if (!$matchRoomModel->user_two) {
                $betAmount = $matchRoomModel->bet_amount;
                $entryFee = $betAmount * $this->entryFeeMultiplier;

                // Check balance
                if ($user->balance < $entryFee) {
                    return back()->with('error', 'Insufficient balance. Need at least $' . $entryFee);
                }

                DB::beginTransaction();
                try {
                    $matchRoomModel->user_two = $user->id;
                    $matchRoomModel->code_status = 1;
                    $matchRoomModel->save();

                    // Deduct entry fee
                    $user->decrement('balance', $entryFee);

                    DB::commit();
                    return redirect()->route('game.Page', $matchRoomModel->id);
                } catch (\Exception $e) {
                    DB::rollBack();
                    return back()->with('error', 'Something went wrong: ' . $e->getMessage());
                }
            } elseif ($matchRoomModel->user_two == auth()->user()->id) {
                return redirect()->route('game.Page', $matchRoomModel->id);
            } else {
                return back()->with('error', 'The match is already full.');
            }
        } else {
            return back()->with('error', 'Match not found!');
        }
    }

    public function addSpectators($roomId)
    {
        $matchRoom = MatchRoomModel::where('id', $roomId)->where('room_status', 1)->where('status', 1)->first();
        if ($matchRoom) {
            $currentSpectators = json_decode($matchRoom->spectator_ids, true) ?? [];
            $spectatorId = [auth()->user()->id];
            $updatedSpectators = array_merge($currentSpectators, $spectatorId);
            $uniqueSpectators = array_unique($updatedSpectators);
            $matchRoom->spectator_ids = json_encode($uniqueSpectators);
            $matchRoom->save();
            return redirect()->route('game.Page', $matchRoom->id);
        }
        return back()->with('error', 'Match room not found!');
    }

    public function leaveGame($roomId)
    {
        $user = auth()->user();
        $delroom = MatchRoomModel::where('id', $roomId)->where('user_one', $user->id)->where('user_two', null)->where('room_status', 1)->first();
        if ($delroom) {
            DB::beginTransaction();
            try {
                $user->increment('balance', $delroom->bet_amount); // Refund entry fee
                $delroom->delete();
                DB::commit();
                return redirect()->route('play.Game')->with('success', 'Game exited successfully.');
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Error exiting game: ' . $e->getMessage());
            }
        }

        $matchRoomSpec = MatchRoomModel::find($roomId);
        if ($matchRoomSpec) {
            $spectators = json_decode($matchRoomSpec->spectator_ids, true) ?? [];
            $key = array_search($user->id, $spectators);
            if ($key !== false) {
                unset($spectators[$key]);
                $matchRoomSpec->spectator_ids = json_encode($spectators);
                $matchRoomSpec->save();
                return redirect()->route('play.Game')->with('success', 'Game exited successfully.');
            }
        }

        $matchRoomModel = MatchRoomModel::where('id', $roomId)
            ->where(function ($query) use ($user) {
                $query->where('user_one', $user->id)->orWhere('user_two', $user->id);
            })
            ->where('code_status', 1)
            ->where('room_status', 1)
            ->first();

        if ($matchRoomModel) {
            DB::beginTransaction();
            try {
                if ($matchRoomModel->user_one == $user->id) {
                    $winner_id = $matchRoomModel->user_two;
                    if ($winner_id) {
                        $winner = $matchRoomModel->getMatchUserTwo;
                        if ($winner) {
                            $winner->increment('balance', $matchRoomModel->bet_amount);
                            $user->decrement('balance', $matchRoomModel->bet_amount);
                        }
                    }
                } else {
                    $winner_id = $matchRoomModel->user_one;
                    if ($winner_id) {
                        $winner = $matchRoomModel->getMatchUserOne;
                        if ($winner) {
                            $winner->increment('balance', $matchRoomModel->bet_amount * 2); // Double for user_two quitting
                            $user->decrement('balance', $matchRoomModel->bet_amount);
                        }
                    }
                }
                $matchRoomModel->room_status = 0;
                $matchRoomModel->winner_id = $winner_id;
                $matchRoomModel->save();
                DB::commit();
                return redirect()->route('play.Game')->with('success', 'Game exited successfully.');
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Error exiting game: ' . $e->getMessage());
            }
        } else {
            return back()->with('error', 'Match not found!');
        }
    }

    public function GameCompleted($gameId)
    {
        $game = MatchRoomModel::find($gameId);
        if (!$game) {
            return back()->with('error', 'Game not found.');
        }

        if ($game->room_status === 0) {
            return back()->with('error', 'Game already completed.');
        }

        DB::beginTransaction();
        try {
            $winner_id = $this->determineWinner($game);
            $loser_id = ($game->user_one == $winner_id) ? $game->user_two : $game->user_one;

            $winner = $winner_id ? ($game->getMatchUserOne->id == $winner_id ? $game->getMatchUserOne : $game->getMatchUserTwo) : null;
            $loser = $loser_id ? ($game->getMatchUserOne->id == $loser_id ? $game->getMatchUserOne : $game->getMatchUserTwo) : null;

            if ($winner && $loser) {
                $betAmount = $game->bet_amount;
                $winner->increment('balance', $betAmount * 2); // Winner gets double
                // Loser balance already deducted at entry, no further deduction here
            }

            $game->winner_id = $winner_id;
            $game->room_status = 0;
            $game->save();

            DB::commit();
            return back()->with('success', 'Game completed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error completing game: ' . $e->getMessage());
        }
    }

    private function determineWinner($game)
    {
        // Placeholder logic; replace with actual winner from client (via AJAX)
        $winnerId = request()->input('winner_id', null);
        if ($winnerId && in_array($winnerId, [$game->user_one, $game->user_two])) {
            return $winnerId;
        }
        // Fallback placeholder
        return $game->id % 2 === 0 ? $game->user_one : $game->user_two;
    }
}
