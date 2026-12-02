# GIU Yearbook — Laravel Lab 9

Student REST API using Laravel 13, MySQL and signed Cloudinary uploads.

Endpoints: GET/POST /api/students; GET/PUT/PATCH/DELETE /api/students/{student}; POST /api/students/{student}/photo. Responses use StudentResource to convert database `class_year` to JSON `classYear`.

## Set up on Windows

Run `composer install` in backend/, start MySQL in XAMPP, create a `giu_yearbook` database, and configure local `.env` with your MySQL and Cloudinary credentials. Never commit `.env`, API secrets or vendor/. Run `php artisan migrate` then `php artisan serve`.

**Existing local installation:** If your local Laravel project already has a student migration with a different timestamp, preserve your database and migration history. Do not run two create-students migrations against one database. Resolve duplicate migration names before syncing.

Import `postman/giu-yearbook.postman_collection.json` into Postman Desktop, select the local PNG/TXT upload files, and run tests in order. Angular integration is Lab 9B; authentication is Lab 9C. No live Cloudinary or MySQL integration result is claimed by this commit.
