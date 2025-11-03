<?php
echo "<br><h1> Home.php</h1><hr>";
$data = new clientcontroller();
$clients = $data->getAllClients();
?>

<div class="container table-scroll-container">
    <div class="row">
        <div class="col-md-12 mx-auto">

            <table class="table table-bordered  table-hover">
                <thead class="text-center bg-info sticky-header">
                    <tr>
                    <th scope="col">Ref Client</th>
                    <th scope="col">Nom du Client</th>
                    <th scope="col">Tel du Client</th>
                    <th scope="col">Ville</th>
                    <th scope="col">Archive</th>
                    <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    //echo var_dump($clients);
                    foreach ($clients as $key => $client) {
                    ?>                               
                    <tr>
                    <th scope="row" class="text-center"><?php echo $client['Ref_Client'] ?></th>
                    <td><?php echo $client['Nom_Client'] ?></td>
                    <td><?php echo $client['TelClient'] ?></td>
                    <td><?php echo $client['Ville'] ?></td>
                    <td class="text-center">
                        <?php 
                             if ($client['archive']== 1){
                                echo '<span class="badge bg-success"> Actif</span>';
                             }else{
                                echo '<span class="badge bg-danger  px-1"> Archivé</span>';
                             }
                        ?>
                    </td>
                    <td class="d-flex flex-rox">
                        <form action="" method="post" class="mr-1 d-flex" action="modifclient">
                            <input type="hidden" name="id" value="<?php echo $client['Ref_Client']  //khasso Hidden  hidden?>"> 
                            <button class="btn btn-warning"> <i class="fa fa-edit"></i></button>
                        </form>
                        <form action="" method="post" class="mr-1" action="suppclient">
                            <input type="hidden" name="id" value="<?php echo $client['Ref_Client']  //khasso Hidden  hidden?>"> 
                            <button class="btn btn-danger"> <i class="fa fa-delete"></i></button>
                        </form>
                    </td>
                    </tr>
                    <?php  }
                    ?>
                </tbody>
            </table>
            <br><br><br>

        </div>
    </div>
</div>
