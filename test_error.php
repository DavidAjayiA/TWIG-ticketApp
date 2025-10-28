<?php
// Force a deliberate error to test error logging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "About to trigger an error...<br>";

// This will cause a fatal error on purpose
nonexistent_function();
