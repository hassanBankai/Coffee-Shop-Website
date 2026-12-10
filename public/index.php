<?php
require_once dirname(__DIR__).'/core/constants/Dir.php';
require_once dirname(__DIR__) . Dir::HOME_CONTROLLER;

$controller = new HomeController();

$controller->index();
?>