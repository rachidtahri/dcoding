<?php
require_once './views/includes/header.php';
require_once './database/db.php';
require_once './controllers/homecontroller.php';
        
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


$db = new db();
echo "<pre> <hr>";
    var_dump($db);
echo "</pre><hr>";


require_once './views/includes/footer.php';