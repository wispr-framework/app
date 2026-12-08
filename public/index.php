<?php

declare(strict_types=1);

use Wispr\Container;
use Wispr\Csrf\Csrf;
use Wispr\ErrorCatalogue;
use Wispr\HttpError;
use Wispr\Kernel;
use Wispr\Request;
use Wispr\Session\FileStore;
use Wispr\Session\Session;

/**
 * The reference front controller. Five things happen here, in this order, and
 * nothing else: static files, session, CSRF, boot, send.
 */
$path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$file = realpath(__DIR__ . $path);

if ($file !== false && str_starts_with($file, __DIR__ . '/') && is_file($file)) {
    return false;
}

require dirname(__DIR__) . '/autoload.php';

$root = dirname(__DIR__);
$request = Request::fromGlobals();
$secure = (($_SERVER['HTTPS'] ?? 'off') !== 'off') || getenv('APP_ENV') === 'prod';

$session = Session::load(
    isset($_COOKIE[Session::COOKIE]) && is_string($_COOKIE[Session::COOKIE]) ? $_COOKIE[Session::COOKIE] : null,
    new FileStore($root . '/var/sessions'),
    7200,
    $secure,
);

$container = new Container();
$container->set($session);
$container->set(new Csrf($session));

try {
    (new Csrf($session))->guard($request);

    if (getenv('APP_ENV') === 'dev') {
        $kernel = Kernel::discover((require $root . '/boot.php')['scan'], $container);
    } elseif (is_file($root . '/app.map.php')) {
        $kernel = Kernel::fromMap(require $root . '/app.map.php', $root, $container);
    } else {
        throw ErrorCatalogue::error('E_MAP_MISSING');
    }
} catch (HttpError $e) {
    Kernel::renderError($request, $e, getenv('APP_ENV') === 'dev')->send();

    return;
}

$response = $kernel->handle($request);
$session->save();

$cookie = $session->cookie();

if ($cookie !== null && !headers_sent()) {
    header('Set-Cookie: ' . $cookie->toHeader());
}

$response->send();
