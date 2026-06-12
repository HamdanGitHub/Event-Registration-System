<!DOCTYPE html>
<html>
<head>
    <title>Event Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>🎉 Event Registration</h1>

    <form action="submit.php" method="POST">

        <input type="text" name="full_name"
               placeholder="Full Name" required>

        <input type="email" name="email"
               placeholder="Email Address" required>

        <input type="tel" name="phone"
               placeholder="Phone Number" required>

        <h3>Select Event</h3>

<div class="event-cards">
    <label class="card">
        <input type="radio" name="event_type" value="Tech Talk" required>
        💻
        <h4>Tech Talk</h4>
        <p>Learn from industry experts.</p>
    </label>

    <label class="card">
        <input type="radio" name="event_type" value="Workshop">
        🛠️
        <h4>Workshop</h4>
        <p>Hands-on activities.</p>
    </label>

    <label class="card">
        <input type="radio" name="event_type" value="Hackathon">
        🏆
        <h4>Hackathon</h4>
        <p>Compete and innovate.</p>
    </label>

    <label class="card">
        <input type="radio" name="event_type" value="Networking Night">
        🤝
        <h4>Networking</h4>
        <p>Meet new people.</p>
    </label>
</div>

        <input type="number" name="attendees"
               min="1" max="10"
               placeholder="Number of Attendees"
               required>

        <button type="submit">
            Register Now
        </button>

    </form>

    <a href="view.php" class="link">
        View Registrations
    </a>

</div>

</body>
</html>