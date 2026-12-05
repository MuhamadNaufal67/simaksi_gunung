<?php

/**
 * Here is the serverless function entry
 * for deployment with Vercel.
 */

// This file lives in /api, so PHP reports SCRIPT_NAME as /api/index.php and
// Symfony takes "/api" as the base URL of the app. Every request path that
// starts with /api then loses that prefix before routing (for example
// /api/rute-by-gunung/1 is routed as /rute-by-gunung/1 and returns the HTML
// page instead of JSON). Present the script as public/index.php instead.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__).'/public/index.php';

require __DIR__.'/../public/index.php';
