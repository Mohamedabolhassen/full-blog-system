<<<<<<< HEAD
# My Blog

An Arabic educational blog built with Laravel, featuring articles about web development and technology. The interface supports right-to-left (RTL) layout and uses Bootstrap 5 and the Cairo font.

![Blog UI design](public/Arabic%20Blog%20UI%20Design%20System%20Collection.png)

## Features

- Browse posts, search by title, and explore posts by category or author.
- Create, update, and delete posts; authors can manage only their own posts.
- Featured posts, recent posts, and popular posts ranked by likes.
- Paginated comments and the ability for authenticated users to like or unlike posts.
- Dashboard statistics for posts, categories, comments, and featured posts.
- Soft deletes for posts and slug-based post URLs.
- Sample post images served from `public`, with support for uploaded images stored on the `storage` disk.

## Requirements

- PHP 8.5 or a version compatible with the project.
- Composer.
- Node.js and npm.
- MySQL.

## Local Setup

1. Install PHP and JavaScript dependencies:

   ```sh
   composer install
   npm install
   ```

2. Copy `.env.example` to `.env`, then configure your local MySQL connection. Do not share your `.env` file.

3. Prepare the application and database:

   ```sh
   php artisan key:generate
   php artisan migrate
   php artisan db:seed --class=BlogContentSeeder
   ```

   Review migrations before applying them to a database with important data. Do not use `migrate:fresh` unless you intend to delete all tables and data.

4. Link uploaded images and build the frontend assets:

   ```sh
   php artisan storage:link
   npm run build
   ```

5. Start the local server:

   ```sh
   php artisan serve
   ```

   Open the local URL shown by Artisan. During development, you can run Vite with `npm run dev`.

## Sample Blog Content

`BlogContentSeeder` adds four Arabic articles about Laravel, n8n, SDLC, and Backend, along with their images and sample comments with Faker-generated Arabic names. It uses the first existing user as the author and creates a sample user only if no users exist. The seeder can be run again safely: it does not delete existing data and avoids duplicating the posts and comments it creates.

The sample images are in `public`: `Laravel.jfif`, `n8n.png`, `sdlc.jfif`, and `back-end.png`.
=======
# full-blog-system
>>>>>>> e81970254880cec0bdbc11db193ef55628ffd1f2
