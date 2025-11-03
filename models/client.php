<?php

class client{

    static public function getAll(){
        $stmt = db::getConnection()->prepare('SELECT * FROM t_clients');
        $stmt->execute();
        return $stmt->fetchAll();
        $stmt->close();
        $stmt=null;
    }
}