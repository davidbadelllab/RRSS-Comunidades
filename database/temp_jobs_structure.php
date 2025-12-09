<?php

use Illuminate\Support\Facades\DB;

$structure = DB::select('DESCRIBE jobs');
print_r($structure);
