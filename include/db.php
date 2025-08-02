<?php
try{

    $con = mysqli_connect("localhost", "keytaxco_keytaxuser", "software_creater", "keytaxco_keytax");
    
}catch(Exception $e){
    
    print $e->getMessage();
    die();
    
}


?>