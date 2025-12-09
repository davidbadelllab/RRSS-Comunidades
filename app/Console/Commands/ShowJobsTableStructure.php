<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ShowJobsTableStructure extends Command
{
    protected $signature = 'jobs:structure';
    protected $description = 'Show the structure of jobs table';

    public function handle()
    {
        $columns = DB::select('SHOW COLUMNS FROM jobs');
        $rows = array_map(function($column) {
            return (array)$column;
        }, $columns);
        $this->table(['Field', 'Type', 'Null', 'Key', 'Default', 'Extra'], $rows);
    }
}
