# Copilot / AI agent instructions for this project

This repository is a small PHP web app (procedural PHP) for user registration, enrollment, and a simple homepage. The guidance below highlights the concrete patterns and files an AI agent should know to be productive here.

1) Big picture
- Single-site PHP app: pages are individual PHP files (`index.php`, `register.php`, `homepage.php`) that include a shared DB connection (`connect.php`).
- Data flow: forms on `index.php` POST to `register.php` for both Sign Up (`name="signUp"`) and Sign In (`name="signIn"`). After login, `register.php` sets `$_SESSION['email']` and `$_SESSION['user_id']` and redirects to `homepage.php`.

2) Key files & roles
- `connect.php`: creates a `mysqli` connection to database `sirMau` (host `localhost`, user `root`, empty password). Edit this file to change DB config.
- `index.php`: Registration & login UI. It queries `programs` to populate the program `<select>`.
- `register.php`: Handles both sign-up and sign-in. It uses raw SQL queries, `md5()` for password hashing, and `header()` redirects on success. Also enables `error_reporting` at the top of the file.
- `homepage.php`: Reads `$_SESSION` values and runs JOIN queries across `users`, `enrollments`, and `programs` to display account details.
- `logout.php`: `session_destroy()` and redirect to `index.php`.
- `styles.css` / `script.js`: UI styles and client-side form toggle logic.

3) Data model (inferred from code)
- `users` — columns: `id`, `firstName`, `lastName`, `email`, `password`, `created_at` (used in `homepage.php`).
- `programs` — columns: `id`, `program_name`, `program_code`.
- `enrollments` — columns: `user_id`, `program_id`, `enrollment_date`, `year_level`, `status`.

4) Common code patterns agents should follow
- DB queries: ` $result = $conn->query($sql); if($result && $result->num_rows > 0) { while($row = $result->fetch_assoc()) { ... } } ` — mirror this pattern when adding reads.
- Inserts: after successful insert use `$conn->insert_id` to get the last inserted `users.id` and then insert into `enrollments` (see `register.php`).
- Session keys: agent code should use `$_SESSION['email']` and `$_SESSION['user_id']` as the canonical session identifiers.
- Redirects: use `header("Location: ..."); exit();` after authentication changes to match existing flow.

5) Environment & local run instructions (explicit)
- This app expects to run under a local PHP server (XAMPP). On macOS with XAMPP, place the project in `htdocs` (already at `/Applications/XAMPP/xamppfiles/htdocs/dbsirmau`).
- Visit `http://localhost/dbsirmau/index.php` to run. The DB name is `sirMau`. The default connection in `connect.php` uses MySQL `root` with an empty password.

6) Integration points & external deps
- Uses Font Awesome via CDN in `index.php`.
- No package manager or test harness present.

7) Security / maintenance notes (specific, not prescriptive)
- Passwords are hashed with `md5()` in `register.php` (file: `register.php`). Expect to encounter and reason about this when changing auth flows.
- SQL statements are constructed with string interpolation (e.g. `"SELECT * FROM users WHERE email='$email'"`). When modifying or adding queries, be aware that the existing codebase does not use prepared statements.

8) Example snippets (copyable patterns from this repo)
- Fetching `programs` for the `<select>` (as used in `index.php`):
```php
$programQuery = "SELECT * FROM programs";
$programResult = $conn->query($programQuery);
if($programResult && $programResult->num_rows > 0){
    while($program = $programResult->fetch_assoc()){
        echo "<option value='".$program['id']."'>".$program['program_name']."</option>";
    }
}
```

- Using `$conn->insert_id` after inserting `users` (as in `register.php`):
```php
if($conn->query($insertUser) === TRUE){
    $user_id = $conn->insert_id;
    // then insert into enrollments using $user_id
}
```

9) When updating this file (agent behavior)
- Preserve the project's procedural structure and session/redirect semantics. Prefer minimal, file-local changes unless asked to refactor.
- When adding features, update the same files (`index.php`, `register.php`, `homepage.php`) following existing patterns so behavior remains consistent.

If anything here is unclear or you want the instructions to emphasize other parts of the repo (e.g., a security hardening plan, or sample migrations/seed SQL), tell me which area to expand. 
