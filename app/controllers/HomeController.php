<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';

class HomeController 
{
 public function index(){
 $content= require_once dirname(__DIR__,2).Dir::HOME;
 require_once dirname(__DIR__, 2) . Dir::MAIN_LAYOUT;
 }
}
