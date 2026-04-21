# SmartCart – AI-Assisted E-Commerce Platform

SmartCart is a professional, multi-page web application built as a capstone project. It features a modern UI, user authentication, a dynamic cart system, and an "AI-like" product suggestion engine.

## 🚀 Features
- **Modern UI/UX**: Fully responsive design with a premium aesthetic.
- **Smart Suggestions**: JavaScript-driven logic that recommends products based on user selection.
- **User Authentication**: Secure login and registration using PHP sessions and BCRYPT hashing.
- **Cart System**: Persistent shopping cart with real-time total calculations.
- **Admin Dashboard**: Full control over products and a bird's-eye view of all orders.
- **Database Integration**: Robust MySQL schema for users, products, and orders.

## 🛠️ Tech Stack
- **Frontend**: HTML5, CSS3 (Flexbox/Grid), JavaScript (ES6+)
- **Backend**: PHP 8.x
- **Database**: MySQL
- **Icons**: Font Awesome 6

## 📋 Setup Instructions
1. **Move Files**: Copy the `SmartCart` folder into your local server's root directory (e.g., `htdocs` for XAMPP).
2. **Database Setup**:
   - Open PHPMyAdmin.
   - Create a new database named `smartcart`.
   - Import the `db/setup.sql` file or copy-paste the queries.
3. **Configuration**:
   - Open `db/config.php` and update the database credentials (`DB_USER`, `DB_PASS`) if they differ from the defaults.
4. **Run**:
   - Navigate to `http://localhost/SmartCart/index.php` in your browser.

## 👤 Admin Access
- **Username**: `admin`
- **Password**: `admin123`

## 💡 AI Suggestion Logic
The "Smart Suggestions" feature uses a mapping engine in `js/script.js` to recommend complementary items. For example, adding a **MacBook Pro** will trigger recommendations for a **Monitor** or **Mouse**.
