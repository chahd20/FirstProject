<?php
namespace App\Controller;


use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
class HomeController{
     #[route('/show')]
     public function show(){

             return new Response(" hello chichi");
        }
    }