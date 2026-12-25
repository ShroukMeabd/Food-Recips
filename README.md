# TasteNest — Food & Recipes Website
PHP + MySQL + Bootstrap student project, based on the Grade 3 Dynamic Website Project Guide.

## Run in XAMPP
1. Copy this folder to `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Select Import and import `database.sql`.
5. Check `config.php` (default XAMPP MySQL user is `root`, password is blank).
6. Visit `http://localhost/N_Project_Food_Recipes/`.

## Admin access
Open the administration dashboard directly at `admin/index.php`. No administrator login or logout is used in this local classroom version.

**Security note:** the admin area is intentionally open. Anyone who can access the site can add, edit or delete recipes. Use locally for demonstration only; do not publish this version on a public server.

## Required project-guide features
- Homepage displays published posts from the database.
- Individual post-details page.
- At least two categories and four sample posts (the database includes three categories and four sample recipes).
- Administration section to add and display categories.
- Form to add new posts.
- Page to display, view, edit and delete posts with confirmation.
- Admin recipe controls: Create, View, Edit, Delete, and Select Category filtering (direct access, no login).
- Category controls: Create, View, Edit, Delete (deletion is blocked while recipes are assigned).
- MySQL database with related `categories` and `posts` tables.
- Responsive Bootstrap design.

## Additional improvements
- Each homepage category card opens its own `category.php?id=...` page and lists only published recipes in that category.
- Edit existing recipes from the administration list.
- View complete recipe details in the admin area, including draft recipes.
- Filter the recipe-management list using the Select Category dropdown.
- Manage categories with full CRUD controls.
- Recipe details show ingredients and cooking instructions.
- Direct-access admin dashboard (no login/logout).

## Database
Database name: `food_recipes`
Tables: `categories`, `posts`
Relationship: `posts.category_id` references `categories.id`.

## PHP concepts from the supplied Unit 19 / Unit 20 materials
- PHP variables, functions, arrays, loops, conditions, include/require.
- HTML form handling using `$_GET` and `$_POST`, with validation.
- PDO database connection, `query()`, `prepare()`, `execute()`, and `fetch()`.
- CRUD actions and sessions for administrator login.
- Escaping displayed text with `htmlspecialchars()`.
- Image upload is not required by the guide; current recipe images can be added by URL.

## Important
Build and test locally using XAMPP. The project guide specifically says not to publish an unprotected administration section online. Capture your own screenshots in `evidence/` after running the site locally.
