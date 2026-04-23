<?php
session_start();

if (!isset($_SESSION['username'])) { //stoping to direct navigating this page if the session is not set already.
    header('Location: login.php');
    exit();
}

$profileId = $_SESSION['profileId'];









?>
<!DOCTYPE html>
<html lang="en">
    <head>
    
        <title>Home</title>
        <?php include '../components/header.php';  ?>
    </head>
    <body>
        
        <?php 
        

            

            if($profileId == "2"){
                
               
             include '../components/navbar_guardian.php';

                   header('Location: index.php');
                
            }else if($profileId == "3"){
                   include '../components/navbar_center.php';   
   

                    header('Location: index.php');
            }
        ?>
         
   
    </body>
</html>