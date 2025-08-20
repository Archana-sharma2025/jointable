<?php 
$con = mysqli_connect('localhost','root','','join');
if($con){
    echo "ok";
}

//$sql = "SELECT e.name as name,e.email as email,e.mob as mob,e.sallry as sallry,c.department as department FROM employee as e JOIN category as c on e.id = c.emp_id ";
$sql = "SELECT e.*, c.name as category,g.name as gender FROM employee as e JOIN category as c on e.category = c.id JOIN gender as g on e.gender = g.id";
$q = mysqli_query($con,$sql);
$r = mysqli_fetch_assoc($q);
//echo $r;
echo "name = ".$r['name'];
echo "category = " .$r['category'];
echo "gender =" .$r['gender'];





?>