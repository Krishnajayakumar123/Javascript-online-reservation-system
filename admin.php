<?php
$conn=new mysqli("localhost","root","","register");
if($conn->connect_error)
{echo "connection Error".$conn->connect_error;}
$sql="SELECT * FROM userdetails";
$result=$conn->query($sql);
echo "<html><head><title>RESERVATION PASSENGER DETAILS</title></head></html>";
echo "<center><table border='1'>";
echo "<tr><center><h2>PASSENGER DETAILS</h2></center><th>Namee</th><th>Age</th><th>Gender</th>
<th>datee</th><th>Boarding</th><th>Destination</th><th>Addresss</th><th>Pincode</th><th>AlternateNo</th>";
while($row =$result->fetch_assoc()){
echo "<tr><td>".$row["id"]."</td><td>".$row["Namee"]."</td><td>".$row["Age"]
."</td><td>".$row["Gender"]."</td><td>".$row["datee"]."</td><td>".$row["Boarding"]."</td><td>"
.$row["Destination"]."</td><td>".$row["Addresss"]."</td><td>".$row["Pincode"]."</td><td>".$row["AlternateNo"]
."</td><td>";}
echo "</table></center><br/>";
echo "</body></html>";
$conn->close();
?>