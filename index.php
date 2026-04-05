<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/layout.php';

if (isset($_SESSION['user_id'])) {
    redirectTo('/dashboard.php');
}

renderHeader('Login | ShelfTrack Library Portal');
?>
<div class="login-layout">
    <section class="card hero">
        <h1>Welcome to ShelfTrack Library Portal</h1>
        <p>A simple catalog management app for librarians and staff teams who need fast access to books, search, and update tools.</p>
        <ul>
            <li>Secure login</li>
            <li>Catalog overview</li>
            <li>Book registration</li>
            <li>Search and editing workflows</li>
        </ul>
    </section>

    <section class="card">
        <h2>Sign in</h2>
        <p>Use one of the demo accounts from the README or your own seeded credentials.</p>
        <form class="form-grid" method="post" action="<?= assetUrl('authenticate.php') ?>">
            <div>
                <label for="username">Username</label>
                <input id="username" name="username" type="text" maxlength="100" required>
            </div>
            <div>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" maxlength="100" required>
            </div>
            <button class="button button-primary" type="submit">Login</button>
        </form>
    </section>
</div>
<?php renderFooter(); ?>
