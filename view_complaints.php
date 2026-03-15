<?php
$conn = mysqli_connect("localhost","root","","cleanliness_db");

$sql = "SELECT * FROM complaints";
$result = mysqli_query($conn,$sql);
?>

<table border="1">
<tr>
<th>Ward</th>
<th>Checked Name</th>
<th>Status</th>
<th>Remarks</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['ward']; ?></td>
<td><?php echo $row['checked_name']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['remarks_observation']; ?></td>
</tr>

<?php } ?>

</table>