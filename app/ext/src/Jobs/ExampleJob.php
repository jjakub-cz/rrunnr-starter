<?php

namespace Jobs;

use Helpers\Env;
use Helpers\LogJson AS Log;
use Helpers\Various;
use Helpers\AsyncJobInterface;

class ExampleJob implements AsyncJobInterface {
    public function handle(array $payload): void {
        Log::write("Working on async-job in ExampleJob with payload: ".json_encode($payload));

        // do some staff here

        // return nothing!
    }
}
