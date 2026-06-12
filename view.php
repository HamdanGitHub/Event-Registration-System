<?php

$conn = new mysqli("localhost","root","","event_registration");

$result = $conn->query("SELECT * FROM registrations");

echo "<h2>Event Registrations</h2>";

echo "<table border='1' cellpadding='10'>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Event</th>
<th>Attendees</th>
<th>Date</th>
</tr>";

while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['full_name']}</td>
    <td>{$row['email']}</td>
    <td>{$row['phone']}</td>
    <td>{$row['event_type']}</td>
    <td>{$row['attendees']}</td>
    <td>{$row['created_at']}</td>
    </tr>";
}

echo "</table>";

$conn->close();

?>