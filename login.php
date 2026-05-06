<div class="card shadow-sm">
    <div class="card-body p-4">
        <h3 class="mb-3">Login</h3>

        <?php if (!empty($_SESSION['LOGIN_ERROR'])): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($_SESSION['LOGIN_ERROR']) ?>
            </div>
            <?php unset($_SESSION['LOGIN_ERROR']); ?>
        <?php endif; ?>

        <form method="POST" action="users_controller.php">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required />
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
            <button type="reset" class="btn btn-outline-secondary">Reset</button>
        </form>
    </div>
</div>