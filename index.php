<?php
use CodeIgniter\Boot;
use Config\Paths;
error_reporting(E_ALL);
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
if (getcwd() . DIRECTORY_SEPARATOR !== FCPATH) chdir(FCPATH);
require FCPATH . '../app/Config/Paths.php';
$paths = new Paths();
require rtrim($paths->systemDirectory, '\\/') . DIRECTORY_SEPARATOR . 'Boot.php';
exit(Boot::bootWeb($paths));
