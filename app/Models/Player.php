<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Player extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected function casts(): array
    {
        return [
            'profile_fetched_at' => 'datetime',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function games(): BelongsToMany
    {
        return $this->belongsToMany(Game::class, 'participants');
    }

    public function disqualifications(): HasMany
    {
        return $this->hasMany(Disqualification::class);
    }

    public function statCorrections(): HasMany
    {
        return $this->hasMany(PlayerStatCorrection::class);
    }

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'player_badges', 'player_id', 'badge_code');
    }

    public function selectedBadge(): BelongsTo
    {
        return $this->belongsTo(Badge::class, 'selected_badge_code', 'code');
    }

    public function scopeRankedParticipants($query)
    {
        return $query->whereHas('game', function ($query) {
            $query->where('ranked', true);
        });
    }

    public function getTotalGamesAttribute(): int
    {
        return $this->participants()->count();
    }

    public function getTotalRankedGamesAttribute(): int
    {
        return $this->participants()->whereHas('game', function ($query) {
            $query->where('ranked', true);
        })->count();
    }

    public function getTotalScoreAttribute(): int
    {
        // Controleer of er een actief toernooi is
        $currentTournament = Tournament::where('start_date', '<=', now())
            ->where(function ($query) {
                $query->where('end_date', '>=', now())
                    ->orWhereNull('end_date');
            })
            ->orderBy('start_date', 'desc')
            ->first();

        if (! $currentTournament) {
            return 0;
        }

        return $this->getEloForTournament($currentTournament->id);
    }

    public function getTotalRankedScoreAttribute(): int
    {
        return $this->getTotalScoreAttribute();
    }

    public function getTotalGamescoreAttribute(): int
    {
        return $this->participants()->sum('gamescore');
    }

    public function getTotalDurationAttribute(): string
    {
        $totalMilliseconds = $this->games()->sum('duration');

        return $this->formatDuration($totalMilliseconds);
    }

    public function getTotalRankedDurationAttribute(): string
    {
        $totalMilliseconds = $this->games()->where('ranked', true)->sum('duration');

        return $this->formatDuration($totalMilliseconds);
    }

    private function formatDuration($totalMilliseconds): string
    {
        $totalSeconds = $totalMilliseconds / 1000;

        $days = floor($totalSeconds / 86400);
        $hours = floor(($totalSeconds % 86400) / 3600);
        $minutes = floor(($totalSeconds % 3600) / 60);
        $seconds = $totalSeconds % 60;

        return ($days > 0 ? $days.'d ' : '').sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }

    public function getFrequentlyPlayedWithPlayersAttribute()
    {
        $playerCounts = $this->participants()
            ->join('participants as other_participants', 'participants.game_id', '=', 'other_participants.game_id')
            ->where('other_participants.player_id', '!=', $this->id)
            ->select('other_participants.player_id', DB::raw('COUNT(*) as count'))
            ->groupBy('other_participants.player_id')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $topPlayers = Player::whereIn('id', $playerCounts->pluck('player_id'))->get();

        $topPlayers->each(function ($player) use ($playerCounts) {
            $player->matches_played_together = $playerCounts->firstWhere('player_id', $player->id)->count;
        });

        return $topPlayers->sortByDesc('matches_played_together')->values();
    }

    public function getFrequentlyPlayedWithInTournament(Tournament $tournament, bool $onlyRanked = true, int $limit = 10)
    {
        $startMs = Carbon::parse($tournament->start_date)->startOfDay()->timestamp * 1000;
        $endMs = $tournament->end_date
            ? Carbon::parse($tournament->end_date)->endOfDay()->timestamp * 1000
            : now()->endOfDay()->timestamp * 1000;

        $query = DB::table('participants as p1')
            ->join('participants as p2', 'p1.game_id', '=', 'p2.game_id')
            ->join('games', 'p1.game_id', '=', 'games.id')
            ->where('p1.player_id', $this->id)
            ->where('p2.player_id', '!=', $this->id)
            ->whereBetween('games.creation', [$startMs, $endMs]);

        if ($onlyRanked) {
            $query->where('games.ranked', true);
        }

        $playerCounts = $query
            ->select('p2.player_id', DB::raw('COUNT(*) as count'))
            ->groupBy('p2.player_id')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();

        $players = Player::whereIn('id', $playerCounts->pluck('player_id'))->get();

        $players->each(function ($player) use ($playerCounts) {
            $player->matches_played_together = $playerCounts->firstWhere('player_id', $player->id)->count;
        });

        return $players->sortByDesc('matches_played_together')->values();
    }

    public function getRankAttribute(): ?int
    {
        // Controleer of er een actief toernooi is
        $currentTournament = Tournament::where('start_date', '<=', now())
            ->where(function ($query) {
                $query->where('end_date', '>=', now())
                    ->orWhereNull('end_date');
            })
            ->orderBy('start_date', 'desc')
            ->first();

        if (! $currentTournament) {
            return null;
        }

        // Controleer of dit het nieuwe seizoen is (met ELO-systeem)
        $isNewSeason = $currentTournament->start_date >= '2025-03-21';

        if ($isNewSeason) {
            // Gebruik het nieuwe ELO-systeem voor ranked games
            $rankedParticipants = Participant::select('player_id', DB::raw('1000 + SUM(participants.ratingadjustment) as total_score'))
                ->whereHas('game', function ($query) {
                    $query->where('ranked', true);
                })
                ->whereNotNull('ratingadjustment')
                ->groupBy('player_id')
                ->orderBy('total_score', 'desc')
                ->pluck('player_id')
                ->toArray();
        } else {
            // Gebruik het oude gamescore-systeem voor ranked games
            $rankedParticipants = Participant::select('player_id', DB::raw('SUM(gamescore) as total_score'))
                ->whereHas('game', function ($query) {
                    $query->where('ranked', true);
                })
                ->groupBy('player_id')
                ->orderBy('total_score', 'desc')
                ->pluck('player_id')
                ->toArray();
        }

        $rank = array_search($this->id, $rankedParticipants);

        return $rank !== false ? $rank + 1 : null;
    }

    public function getTournamentRanksAttribute(): array
    {
        $tournamentRanks = [];

        $tournaments = Tournament::orderBy('start_date', 'desc')->get();

        foreach ($tournaments as $tournament) {
            $tournamentStartMs = Carbon::parse($tournament->start_date)->timestamp * 1000;
            $tournamentEndMs = $tournament->end_date
                ? Carbon::parse($tournament->end_date)->timestamp * 1000
                : now()->timestamp * 1000;

            $isNewSeason = $tournament->start_date >= '2025-03-21';

            if ($isNewSeason) {
                $participantsQuery = Participant::with('player')
                    ->select('player_id', DB::raw('SUM(participants.ratingadjustment) as adjustment_sum'))
                    ->whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                        $query->where('ranked', true)
                            ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
                    })
                    ->whereNotNull('ratingadjustment')
                    ->groupBy('player_id');

                $participants = $participantsQuery->get()->filter(function ($participant) use ($tournament) {
                    return ! $participant->player->disqualifications
                        ->where('tournament_id', $tournament->id)
                        ->isNotEmpty();
                })->map(function ($participant) use ($tournament) {
                    $correction = $participant->player->statCorrections()
                        ->where('tournament_id', $tournament->id)
                        ->where('type', 'elo')
                        ->sum('value');

                    return [
                        'player_id' => $participant->player_id,
                        'total_score' => 1000 + $participant->adjustment_sum + $correction,
                    ];
                })->sortByDesc('total_score')->values();

                $rankedParticipants = collect($participants)->pluck('player_id')->toArray();
            } else {
                $participantsQuery = Participant::with('player')
                    ->select('player_id', DB::raw('SUM(gamescore) as total_score'))
                    ->whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                        $query->where('ranked', true)
                            ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
                    })
                    ->groupBy('player_id')
                    ->orderByDesc('total_score')
                    ->orderBy('player_id');

                $participantsQuery->whereDoesntHave('player.disqualifications', function ($query) use ($tournament) {
                    $query->where('tournament_id', $tournament->id);
                });

                $rankedParticipants = $participantsQuery->pluck('player_id')->toArray();
            }

            $rank = array_search($this->id, $rankedParticipants);
            $tournamentRanks[$tournament->name] = $rank !== false ? $rank + 1 : null;
        }

        return $tournamentRanks;
    }

    public function getHighestScoreAttribute()
    {
        return $this->participants()->max('gamescore');
    }

    public function getLowestScoreAttribute()
    {
        return $this->participants()->min('gamescore');
    }

    public function getAverageScoreAttribute()
    {
        return round($this->participants()->avg('gamescore'), 2);
    }

    public function getHighestRankedScoreAttribute()
    {
        return $this->participants()->whereHas('game', function ($query) {
            $query->where('ranked', true);
        })->max('gamescore');
    }

    public function getLowestRankedScoreAttribute()
    {
        return $this->participants()->whereHas('game', function ($query) {
            $query->where('ranked', true);
        })->min('gamescore');
    }

    public function getAverageRankedScoreAttribute()
    {
        return round($this->participants()->whereHas('game', function ($query) {
            $query->where('ranked', true);
        })->avg('gamescore'), 2);
    }

    public function getWinsAttribute()
    {
        return $this->participants()
            ->whereHas('team', fn ($q) => $q->where('win', true))
            ->count();
    }

    public function getRankedWinsAttribute()
    {
        return $this->participants()->whereHas('game', function ($query) {
            $query->where('ranked', true);
        })->where('playerplacement', 1)->count();
    }

    public function getTotalTilesLockedAttribute()
    {
        return $this->participants()->sum('totaltileslocked');
    }

    public function getTotalTilesStolenAttribute()
    {
        return $this->participants()->sum('totaltilesstolen');
    }

    public function getTotalTilesColouredAttribute()
    {
        return $this->participants()->sum('totaltitlescoloured');
    }

    public function getWinratioAttribute()
    {
        return $this->total_games > 0 ? round($this->wins / $this->total_games * 100, 2) : 0;
    }

    public function getRankedWinratioAttribute()
    {
        return $this->total_ranked_games > 0 ? round($this->ranked_wins / $this->total_ranked_games * 100, 2) : 0;
    }

    public function getEloAttribute()
    {
        return 1000 + $this->participants()
            ->whereHas('game', function ($query) {
                $query->where('ranked', true);
            })
            ->whereNotNull('ratingadjustment')
            ->sum('ratingadjustment');
    }

    public function getEloForTournament($tournamentId): int
    {
        $tournament = Tournament::find($tournamentId);
        if (! $tournament) {
            return 1000;
        }

        $tournamentStartMs = Carbon::parse($tournament->start_date)->timestamp * 1000;
        $tournamentEndMs = $tournament->end_date
            ? Carbon::parse($tournament->end_date)->timestamp * 1000
            : now()->timestamp * 1000;

        // Controleer of dit het nieuwe seizoen is (met ELO-systeem)
        $isNewSeason = $tournament->start_date >= '2025-03-21';

        if ($isNewSeason) {
            $base = 1000 + $this->participants()
                ->whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                    $query->where('ranked', true)
                        ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
                })
                ->whereNotNull('ratingadjustment')
                ->sum('ratingadjustment');

            $correction = $this->statCorrection('elo', $tournamentId);

            return $base + $correction;
        } else {
            // Gebruik het oude gamescore-systeem voor ranked games
            return $this->participants()
                ->whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                    $query->where('ranked', true)
                        ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
                })
                ->sum('gamescore');
        }
    }

    public function updateEloRating($ratingAdjustment)
    {
        // We slaan de ratingAdjustment op in de participants tabel
        // De ELO rating wordt dynamisch berekend per seizoen

    }

    public function statCorrection(string $type, $tournamentId): int
    {
        return $this->statCorrections()
            ->where('type', $type)
            ->where('tournament_id', $tournamentId)
            ->sum('value');
    }

    public function getRankedStatisticsForTournament(Tournament $tournament): array
    {
        $startMs = Carbon::parse($tournament->start_date)->startOfDay()->timestamp * 1000;
        $endMs = $tournament->end_date
            ? Carbon::parse($tournament->end_date)->endOfDay()->timestamp * 1000
            : now()->endOfDay()->timestamp * 1000;

        $participants = $this->participants()
            ->whereHas('game', function ($query) use ($startMs, $endMs) {
                $query->where('ranked', true)
                    ->whereBetween('creation', [$startMs, $endMs]);
            })
            ->with(['game', 'team']) // ← team is belangrijk voor win check
            ->get();

        $gamesPlayed = $participants->count();

        $wins = $participants->filter(fn ($participant) => $participant->team && $participant->team->win)->count();

        $eloAdjustments = $participants->pluck('ratingadjustment')->filter();

        $averageElo = $eloAdjustments->isNotEmpty()
            ? round(1000 + $eloAdjustments->avg(), 2)
            : 1000;

        $highestElo = $eloAdjustments->isNotEmpty()
            ? 1000 + $eloAdjustments->max()
            : 1000;

        $lowestElo = $eloAdjustments->isNotEmpty()
            ? 1000 + $eloAdjustments->min()
            : 1000;

        return [
            'total_games' => $gamesPlayed,
            'total_score' => $participants->sum('gamescore'),
            'total_elo' => $this->getEloForTournament($tournament->id),
            'average_score' => $gamesPlayed > 0 ? round($participants->avg('gamescore')) : 0,
            'highest_score' => $participants->max('gamescore'),
            'lowest_score' => $participants->min('gamescore'),
            'total_duration' => $this->formatDuration($participants->sum(fn ($p) => optional($p->game)->duration ?? 0)),
            'wins' => $wins,
            'winratio' => $gamesPlayed > 0 ? round($wins / $gamesPlayed * 100, 2) : 0,

            // ✨ Nieuw
            'average_elo' => $averageElo,
            'highest_elo' => $highestElo,
            'lowest_elo' => $lowestElo,

            // Eventueel als je eerder toevoegde:
            'frequently_played_with' => $this->getFrequentlyPlayedWithInTournament($tournament),
        ];
    }
}
