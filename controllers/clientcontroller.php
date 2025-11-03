<?php

class clientcontroller{

    public function getAllClients(){
        $clients = client::getAll();
        return $clients;
    }
}