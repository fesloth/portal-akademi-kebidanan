<?php

/**
 * Titik masuk serverless Vercel untuk aplikasi Laravel AKBIS.
 * Seluruh permintaan non-berkas statis diteruskan ke bootstrap Laravel.
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
