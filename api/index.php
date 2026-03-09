<?php
// Fix SCRIPT_NAME to prevent path issues when included
$_SERVER['SCRIPT_NAME'] = '/index.php';

// Include the main root index.php
require __DIR__ . '/../index.php';
