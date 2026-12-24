<?php
declare(strict_types=1);
require __DIR__.'/app/core/bootstrap.php';
require ROOT.'/app/models/AuthModel.php';
require ROOT.'/app/models/Marketplace.php';
require ROOT.'/app/models/AdminModel.php';
require ROOT.'/app/models/ReadModel.php';
require ROOT.'/app/controllers/ActionController.php';
require ROOT.'/app/controllers/PageController.php';
require ROOT.'/app/views/helpers.php';
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: SAMEORIGIN');
header('Cache-Control: no-store');
try {
    if($_SERVER['REQUEST_METHOD']==='POST'){ActionController::run();exit;}
    if($_SERVER['REQUEST_METHOD']!=='GET')fail('Method not allowed.',405);
    PageController::run(g('page','home'));
} catch(DomainException $ex){
    $status=$ex->getCode();if($status<400||$status>499)$status=422;
    if(ajax())json_response(['ok'=>false,'message'=>$ex->getMessage()],$status);
    http_response_code($status);$message=$ex->getMessage();require ROOT.'/app/views/error.php';
} catch(Throwable $ex){
    error_log((string)$ex);
    if(ajax())json_response(['ok'=>false,'message'=>'Database or server error. Check setup.'],500);
    http_response_code(500);$message='ReSource could not connect to its database or complete this request. Start Apache and MySQL, import database/resource.sql, and check app/config/database.php.';require ROOT.'/app/views/error.php';
}
