<?php
/**
 * Legacy connection file — kept so the older pages that include it keep working.
 *
 * It used to open its own connection to a local database ("tathastu.in.net")
 * that does not exist, which crashed every page that included it. It now simply
 * reuses the site's real connection ($con) from sys_dbconnection.php.
 */
ob_start(); // previous behaviour: some legacy pages send headers after output
require_once __DIR__ . '/sys_dbconnection.php';
