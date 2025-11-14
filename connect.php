<?php 
 
$localhost 	= ""; 
$username 	= ""; 
$password 	= ""; 
$dbname 	= "samueldb"; 
 
//$con = new mysqli($localhost, $username, $password, $dbname); 
$con = mysqli_connect($localhost, $username, $password, $dbname);

if($con)
{
    echo "Connection Succeded";
}

else 
{
    die("connection failed : " .mysqli_error($con));
}
    

 
/* end of file */