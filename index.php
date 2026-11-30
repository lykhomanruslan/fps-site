<?php
/**
 * Psevdo Fish MVC =)
 */
header('Content-Type: text/html; charset=utf-8');

define('IS_BFP_WC', true);

// Load config
require_once (__DIR__ . '/config.php');

// Set init settings
// error_reporting(E_ALL);
ini_set('error_reporting', E_ALL);
ini_set('display_errors', SITE_DEBUG);
ini_set('display_startup_errors', SITE_DEBUG);

set_time_limit(TIMEOUT);
date_default_timezone_set(TIMEZONE);
if (defined('SESSION_CACHE_PATH'))
{
	ini_set('session.save_path', SESSION_CACHE_PATH);
}

require_once (__DIR__ . '/app/core/debug.php');
require_once (__DIR__ . '/app/core/database.php');
require_once (__DIR__ . '/app/core/view.php');
require_once (__DIR__ . '/app/core/route.php');
require_once (__DIR__ . '/app/models/model.php');
require_once (__DIR__ . '/app/controllers/controller.php');
require_once (__DIR__ . '/app/settings.php');

use App\Core\Debug;
use App\Core\Route;

if (SITE_TECH_WORKS && ROOT_IP != $_SERVER['REMOTE_ADDR']) {
    Route::error(200, 'В данный момент производятся технические работы', true, false, false);
    die();
}

// if (strpos($_SERVER['REMOTE_ADDR'], ':') !== false) {
//     Route::error(403, 'Отключите VPN, для дальнейшего использования сайта', true, false, false);
//     die();
// }

// $log = date('H:i:s') .' - '. $_SERVER['REMOTE_ADDR'] .' ('. $_SERVER['REMOTE_HOST'] .') - '. 
//     $_SERVER['HTTP_USER_AGENT'] .' | '. 
//     $_SERVER['HTTP_REFERER'] .' | '. 
//     $_SERVER['REQUEST_METHOD'] .' | '. 
//     $_SERVER['SERVER_PROTOCOL'] .' | '. 
//     $_SERVER['REQUEST_URI'];
// file_put_contents(__DIR__ . '/logs/log_'. date('Y-m-d') .'_'. $_SERVER['REMOTE_ADDR'] .'.txt', $log . PHP_EOL, FILE_APPEND);

session_start();
Debug::start(SITE_DEBUG);
Route::start();
Debug::addMessage('Routes', Route::getRoutes());
Debug::printDebugInfo();
