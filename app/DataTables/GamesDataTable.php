<?php

namespace App\DataTables;

use App\Models\Game;
use App\Models\Player;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class GamesDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->filterColumn('games.ranked', function($query, $keyword) {
                $query->where('games.ranked', '=', 'true');
            })
            ->addColumn('gamescore', function($row) {
                // Gebruik de 'player_id' uit de DataTable om de gamescore op te halen
                $participant = $row->participants->where('player_id', $this->player_id)->first();
                return $participant ? $participant->gamescore : null;
            })
            ->addColumn('action', function($row){
                return '<a href="'.route('matches.show', ['match' => $row->id]).'" class="btn btn-success">View</a>';
            })
            ->editColumn('creation', function($row) {
                return \Carbon\Carbon::createFromTimestampMs($row->creation)->format('d-m-Y H:i:s');
            })
            ->editColumn('duration', function($row) {
                return \Carbon\Carbon::createFromTimestampMs($row->duration)->format('i:s');
            })
            ->editColumn('ranked', function($row) {
                return $row->ranked ? '<span class="badge text-bg-warning">Yes</span>' : '<span class="badge text-bg-secondary">No</span>';
            })
            ->rawColumns(['action', 'ranked']);
    }

    public function query(Game $model)
    {
        $playerId = $this->player_id;

        $query = Game::query()
            ->with('participants') // Eager load participants om N+1 problemen te voorkomen
            ->whereHas('participants', function($q) use ($playerId) {
                $q->where('player_id', $playerId);
            })
            ->select('games.*')
            ->orderBy('games.creation', 'desc');

        return $query;
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('games-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->searching(false)
            ->ordering(false)
            ->info(false)
            ->pageLength(25)
            ->lengthChange(false)
            ->setTableAttribute('class', 'table table-borderless table-striped')
            ->processing(true)
            ->serverSide(true);
    }

    protected function getColumns()
    {
        return [
            Column::make('creation')->title('Datetime'),
            Column::make('gamescore')->title('Personal Score'),
            Column::make('duration')->title('Duration'),
            Column::make('ranked')->title('Ranked'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'Games_' . date('YmdHis');
    }
}
