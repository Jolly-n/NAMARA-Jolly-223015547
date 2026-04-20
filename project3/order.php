<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Website - Order</title>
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
            <h2>Order Food Online</h2>
            <form action="process_order.php" method="post">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" required><br>
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required><br>
                
                <label for="phone">Phone:</label>
                <input type="text" id="phone" name="phone" required><br>
                
                <label for="menu">Select Menu:</label>
                <select id="menu" name="menu" required>
                    <option value="Fish">Fish</option>
                    <option value="Drink">Drink</option>
                    <option value="Fresh Juice">Fresh Juice</option>
                    <option value="Salad">Salad</option>
                    <option value="Dessert">Dessert</option>
                </select><br>
                
                <label for="address">Address:</label>
                <textarea id="address" name="address" required></textarea><br>
                
                <label for="date">Date:</label>
                <input type="date" id="date" name="date" required><br>
                
                <input type="submit" value="Place Order">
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