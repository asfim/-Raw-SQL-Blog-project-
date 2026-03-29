# Blog Management System Walkthrough

This system is built using **Raw PHP** and **MySQL**, featuring a premium design with smooth transitions and a responsive layout.

## 1. Database Setup
To get started, you need to set up the database:
1.  Open **phpMyAdmin** or your MySQL client.
2.  Create a database named `blog_system`.
3.  Import the schema from [schema.sql](file:///c:/xampp/htdocs/RAW/db/schema.sql).
4.  Run the [seed script](file:///c:/xampp/htdocs/RAW/db/seed.php) to create test users:
    - **Admin**: `admin@example.com` / `admin123`
    - **User**: `user@example.com` / `user123`

## 2. User Roles
- **Admin**: Has access to the **Admin Panel** where they can see all users, all blogs, and delete any blog.
- **User**: Can register, login, create, edit, and publish their own blogs. They can also comment on blogs from other users.

## 3. Key Features
### Registration & Login
Users can sign up with their **Name, Email, Phone, and Password**. Password security is handled using `password_hash()`.

### User Dashboard
Located at `/user/dashboard.php`, this is where users manage their content:
- **View Blogs**: A clean table showing all your creations.
- **Publish/Unpublish**: Toggle the visibility of your blogs with a single click.
- **Edit/Delete**: Update your content or remove it permanently.

### Blog Management
- **Create**: Add a title, short and long descriptions, and a featured image.
- **Update**: Fully edit all aspects of your blog at any time.
- **View Details**: Read the full content on a beautifully designed article page.

### Interactive Comments
- Users can leave comments on any published blog.
- The comment section tracks authors and timestamps for a real community feel.

## 4. Design Aesthetics
The application uses **Google Fonts (Outfit)** and custom CSS to achieve a modern, premium look:
- **Glassmorphism**: Translucent navbar with blur effect.
- **Micro-interactions**: Hover effects on cards and buttons.
- **Responsive Design**: Works perfectly on mobile and desktop.

---
**Enjoy building and sharing!**
