<?php
$conn = mysqli_connect("localhost","root","","cleanliness_db");

$sql = "SELECT * FROM complaints";
$result = mysqli_query($conn,$sql);
?>

<table border="1">
<tr>
<th>Ward</th>
<th>Complaint</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['ward_id']; ?></td>
<td><?php echo $row['complaint']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['date']; ?></td>
</tr>

<?php } ?>

</table>