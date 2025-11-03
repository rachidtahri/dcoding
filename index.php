<?php
require_once './views/includes/header.php';
require_once './autoload.php';

        
$home = new homecontroller();
$pages = ['ajoutclient','suppclient','afficheclient','modifclient','listeclient','home'];
if(isset($_GET['page'])){
    if(in_array($_GET['page'],$pages)){

        $home->index($_GET['page']);
    }
    else{
        include './views/includes/404.php';
    }
}else{
    $home->index('home'); 
}

require_once './views/includes/footer.php';