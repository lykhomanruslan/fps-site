<?php
if (!defined('IS_BFP_WC'))
{
	die ('No access =(');
}

// Global settings
define('SITE_DEBUG',			false);

define('SITE_VERTION',			'1.0.1');
define('SITE_NAME',				'KEYLON.SQUAD');
define('TIMEOUT',				5);
define('TIMEZONE',				'Europe/Kiev'); // Europe/Moscow
define('CRYPTO_KEY',			getenv('CRYPTO_KEY') ?: '');
define('AUTH_PERIOD',			2592000);
define('WEB_STEAM_API',			getenv('WEB_STEAM_API') ?: '');
define('ROOT_ACCOUNT_ID',		getenv('ROOT_ACCOUNT_ID') ?: '');
define('ROOT_IP',				getenv('ROOT_IP') ?: '');
define('SITE_TECH_WORKS',		false); // Доступ будет по указанному ИП

define('CACHE_TIME_GENERAL',	3600);
define('CACHE_PATH',			__DIR__ . '/tmp/cache/');
// define('SESSION_CACHE_PATH',	__DIR__ . '/tmp/sessions');
define('CACHE_TIME_MONOTORING',	45);

// News
define('DISCORD_BOT_TOKEN',		getenv('DISCORD_BOT_TOKEN') ?: '');
define('DISCORD_CHANNEL_ID',	'1126460154766954526');

// Chat
define('CHAT_TOKEN',			getenv('CHAT_TOKEN') ?: '');
define('CHAT_SITE_PREFIX',		'САЙТ');

// Interkassa
define('IK_KASSA_ID',			'');
define('IK_SECRET_KEY',			'');

// Qiwi (Form settings: https://qiwi.com/p2p-admin/transfers/link | Keys: https://qiwi.com/p2p-admin/transfers/api)
define('QIWI_PUBLIC_KEY',		'');
define('QIWI_SECRET_KEY',		'');
define('QIWI_THEME_CODE',		''); // Код Темы
define('QIWI_LIFETIME',			30); // Время жизни платежа в минутах.

// Enot
define('E_KASSA_ID',			'');
define('E_SECRET_KEY',			'');
define('E_SECRET_KEY2',			'');

// Freekassa
define('FK_KASSA_ID',			'37004');
define('FK_SECRET_KEY',			getenv('FK_SECRET_KEY') ?: '');
define('FK_SECRET_KEY2',		getenv('FK_SECRET_KEY2') ?: '');

// Material Admin
define('MA_SALT',				getenv('MA_SALT') ?: '');

// Faceit
define('FACEIT_API_KEY',		getenv('FACEIT_API_KEY') ?: '');

// Admin access
$adminpanel_access_groups = [
	'full'			=> [ 'CEO' ],
	'general'		=> [ 'CEO', 'HEAD ADMIN', 'MODER' ],
	'ban'			=> [ 'CEO', 'HEAD ADMIN', 'MODER' ],
	'mute'			=> [ 'CEO', 'HEAD ADMIN', 'MODER' ],
	'unban_all'		=> [ 'CEO', 'HEAD ADMIN' ],
	'unban_my'		=> [ 'CEO', 'HEAD ADMIN', 'MODER' ],
	'unmute_all'	=> [ 'CEO', 'HEAD ADMIN' ],
	'unmute_my'		=> [ 'CEO', 'HEAD ADMIN', 'MODER' ],
	'ban_delete'	=> [ 'CEO' ],
	'mute_delete'	=> [ 'CEO' ],
	'appeal'		=> [ 'CEO', 'HEAD ADMIN', 'MODER' ],
	'rcon'			=> [ 'CEO' ],
	'reboot'		=> [ 'CEO', 'HEAD ADMIN' ]
];

// Project team
$projectTeam = ['Главный админ'];

// Databese config
define('TABLE_PREFIX',			'bfpss_');
define('MA_PREFIX',				'sb_');
define('CONNECT_HISTORY',		'bfpss_');

$database = [
	'general' => [
		'host' => '57.128.199.140',
		'base' => 'keylon-web',
		'user' => 'keylon-web',
		'pass' => 'cF4sR7oR5z',
		'port' => '3306'
	],
	'connect_history' => [
		'host' => '51.68.153.22',
		'base' => '',
		'user' => '',
		'pass' => '',
		'port' => '3306'
	],
	'material_admin' => [
		'host' => '57.128.199.140',
		'base' => 'source_bans',
		'user' => 'source_bans_user',
		'pass' => 'P2e3K3v6A86K7v5W2e3J',
		'port' => '3306'
	],
	'vip_core' => [
		'host' => '57.128.199.140',
		'base' => 'vip_core',
		'user' => 'universal_user',
		'pass' => '1P2o1L5n0CR9d2P2w5L6',
		'port' => '3306'
	],
	'fire_player_stats' => [
		'host' => '57.128.199.140',
		'base' => 'fps_server',
		'user' => 'universal_user',
		'pass' => '1P2o1L5n0CR9d2P2w5L6',
		'port' => '3306'
	],
];

$dateTransition = [
	31104000 => [
		'Год', 'Года', 'Лет'
	],
	2592000 => [
		'Месяц', 'Месяца', 'Месяцев'
	],
	604800 => [
		'Неделя', 'Недели', 'Недель'
	],
	86400 => [
		'День', 'Дня', 'Дней'
	],
	3600 => [
		'Час', 'Часа', 'Часов'
	],
	60 => [
		'Минута', 'Минуты', 'Минут'
	],
	0 => [
		'Секунда', 'Секунды', 'Секунд'
	],
];
