<?php
// HostWatch – extra routy k base RR serveru
require_once __DIR__ . '/bootstrap.php';

use Helpers\Env;
use Helpers\Log;
use Helpers\Various;
use Helpers\AsyncJob;


// example route #1
$router->addRoute('GET', '/api/hello', fn()=>[200,[],['msg'=>'Hello world!']]);


// example route #2
$router->addRoute('GET', '/api/bye', function($params, $data) {
    AsyncJob::spawnWorker('ExampleJob', ['id'=>66, 'Yoda'=>'What expected did you, hmmm?'] );

    return [200, [], ['id'=>66, 'Yoda'=>'What expected did you, hmmm?']];
}, false);


// security.txt can be handy
$router->addRoute('GET', '/.well-known/security.txt', function($params, $data) {
    try {
        $c = new Security\Api\SecurityTxtController();
        $data = $c->show();

        return [200, [], $data ];
    } catch(Exception $e) {
        // zapsani logu
        Log::write('/.well-known/security.txt failed', 'ERROR');
        throw new \Exception("Something went wrong", 24);
    }

}, false);

