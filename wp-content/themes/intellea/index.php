<?php
/**
 * Fallback template.
 *
 * @package Intellea
 */

if ( is_singular() ) {
	require __DIR__ . '/page.php';
} else {
	require __DIR__ . '/archive.php';
}
