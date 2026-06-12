<?php

$conn = new mysqli("localhost","root","","event_registration");

if($conn->connect_error){
    die("Connection failed");
}

$name = $_POST['full_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$event = $_POST['event_type'];
$attendees = $_POST['attendees'];
$registration_id = "EVT-" . rand(1000,9999);

$stmt = $conn->prepare(
    "INSERT INTO registrations
    (registration_id, full_name,email,phone,event_type,attendees)
    VALUES (?,?,?,?,?,?)"
);

$stmt->bind_param(
    "sssssi",
    $registration_id,
    $name,
    $email,
    $phone,
    $event,
    $attendees
);

$stmt->execute();

echo "
<div style='font-family:Arial; text-align:center;'>

    <h2>🎉 Registration Successful!</h2>

    <div style='
        border:2px solid #4facfe;
        border-radius:20px;
        padding:20px;
        display:inline-block;
        margin-top:20px;
    '>

        <h3>EVENT PASS</h3>

        <p><strong>ID:</strong> $registration_id</p>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Event:</strong> $event</p>
        <p><strong>Attendees:</strong> $attendees</p>

        <h3>✓ Confirmed</h3>

    </div>

    <br><br>

    <button onclick='window.print()'>
        Print Pass
    </button>

    <br><br>

    <a href='index.php'>Register Another</a>

</div>
";

$stmt->close();
$conn->close();

?>