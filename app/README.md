# UCC IT Department Portal - Phase 2: Laravel PWA

Duo #7  
Member 1: Kashaune Collins 20225138
Member 2: Hakeem Burton  20233774  

---

## Setup Instructions
1. Clone the repository.
2. Run `composer install` and `npm install`.
3. Copy `.env.example` to `.env`, configure your MySQL database credentials (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), and run `php artisan key:generate`.
4. Run `php artisan migrate --seed` to create tables and load the initial courses, staff, and admin user.
5. Run `php artisan storage:link` to link the public storage directory for staff photos.
6. Run `php artisan erag:update-manifest` if you update `config/pwa.php`.
7. Start the app with `php artisan serve` (and `npm run dev` if using Vite).

## Admin Test Login
* **Email:** admin@example.com  
* **Password:** [Your seeded admin password]  

---

## Contribution Table
 Both team member plan and provide code and idea.


---

## AI Use Statement and Prompt Log
How do I set up the "Contact the HOD / Messages" feature so form submissions are saved to the messages database table?

 Why didn't the image show up?

Why am I still not seeing the image on the web page?


Help to understand how to config Laravel?

Why isn't the background image working?

Did I implement the Courses section correctly 10 department courses (code, name, credits, prerequisites, description) read from the database with a details page using route model binding?

How do I include the UCC application page link for the Admissions section?

How do I add a link on the admissions page so users can go directly to ucc addmisson page to sign up?

How do I implement Admin area correctly becaues I am having a issue doing it right.

How do I implement Question 6 (PWA) using erag/laravel-pwa, configuring config/pwa.php ("UCC IT Portal", short name, colors, 192x192 and 512x512 icons, erag:update-manifest), adding @PwaHead and @RegisterServiceWorkerScript to the main Blade layout, creating an offline page, and testing installability on localhost in Chrome or Edge? I do not fully understand give a exmaple of what we I need to do?

---

## Academic Integrity Certification
I CERTIFY THAT I HAVE NOT GIVEN OR RECEIVED ANY UNAUTHORIZED ASSISTANCE ON THIS ASSIGNMENT.

* K.Collins: [Kashaune Collins] – November 30,2026  
* *H.Burton: Hakeem Burton – November 30,2026