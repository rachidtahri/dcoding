<?php

class homecontroller{

    public function index($page){
        include('views/'.$page.'.php');
    }
}