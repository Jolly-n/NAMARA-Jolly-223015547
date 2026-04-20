<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Website - Contact Us</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Dignity Hotel</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="menu.php">Menu</a></li>
                    <li><a href="order.php">Order</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <div class="container">
            <h2>Contact Us</h2>
            <form action="process_contact.php" method="post">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" required><br>
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required><br>
                
                <label for="phone">Phone:</label>
                <input type="text" id="phone" name="phone" required><br>
                
                <label for="location">Location:</label>
                <input type="text" id="location" name="location" required><br>
                
                <label for="message">Message:</label>
                <textarea id="message" name="message" required></textarea><br>
                
                <input type="submit" value="Send Message">
            </form>
        </div>
    </main>
    <footer>
        <div class="container">
            <p>&copy; 2023 Dignity Hotel</p>
        </div>
    </footer>
    <script src="script.js"></script>
</body>
</html>