<?php
// Disable error display for production
// This prevents PHP warnings/notices from corrupting JSON responses
ini_set('display_errors', '0');
error_reporting(E_ALL);

// Start output buffering to catch any accidental output
ob_start();
