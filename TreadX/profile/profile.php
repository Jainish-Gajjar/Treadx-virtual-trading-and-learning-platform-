<?php

require_once __DIR__ . '/../config/config.php';

require_login();

$u = user();

$err = flash('error');
$msg = flash('success');

$page_title = 'Profile';

include __DIR__ . '/../config/page_top.php';

?>

<main class="container">

    <div
        class="form-card reveal"
        style="margin-top:20px"
    >

        <span class="tag">
            ACCOUNT
        </span>

        <h1>
            Profile
        </h1>

        <?php if ($err): ?>

            <div class="error">
                <?= h($err) ?>
            </div>

        <?php endif; ?>

        <?php if ($msg): ?>

            <div class="success">
                <?= h($msg) ?>
            </div>

        <?php endif; ?>

        <form
            method="post"
            action="../api/profile.php"
        >

            <div class="form-group">

                <label>
                    Name
                </label>

                <input
                    class="input"
                    name="name"
                    value="<?= h($u['name']) ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>
                    Email
                </label>

                <input
                    class="input"
                    value="<?= h($u['email']) ?>"
                    disabled
                >

            </div>

            <div class="notice">

                Account balance:

                <strong>
                    <?= money($u['balance']) ?>
                </strong>

            </div>

            <br>

            <button class="btn">
                Save Changes
            </button>

        </form>

    </div>

</main>

<?php

include __DIR__ . '/../config/footer.php';

?>