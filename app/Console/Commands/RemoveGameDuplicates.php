<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RemoveGameDuplicates extends Command
{
    protected $signature = 'remove:game-duplicates';
    protected $description = 'Remove duplicate games based on matchid';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $duplicates = DB::table('games')
            ->select('matchid', DB::raw('COUNT(*) as count'))
            ->groupBy('matchid')
            ->having(DB::raw('COUNT(*)'), '>', 1)
            ->get();

        foreach ($duplicates as $duplicate) {
            DB::table('games')
                ->where('matchid', $duplicate->matchid)
                ->orderBy('id', 'asc')
                ->skip(1)
                ->take($duplicate->count - 1)
                ->delete();
        }

        $this->info('Duplicate game records removed successfully.');
    }
}
