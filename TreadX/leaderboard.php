<?php
require_once __DIR__.'/config/config.php';

require_database();

$page_title = 'Leaderboard';

$rows = db()->query(
    'SELECT id,name,balance FROM users ORDER BY balance DESC LIMIT 50'
)->fetchAll();

foreach($rows as &$r){
    $r['portfolio'] = portfolio_value($r['id']);
    $r['total'] = (float)$r['balance'] + (float)$r['portfolio'];
}

unset($r);

usort($rows,function($a,$b){
    return $b['total'] <=> $a['total'];
});

$rows = array_slice($rows,0,10);

$uid = $_SESSION['user_id'] ?? 0;

include __DIR__.'/config/page_top.php';
?>

<main class="container">

    <div class="section-title reveal">
        <div>
            <span class="tag">PRACTICE LEADERBOARD</span>

            <h1>Virtual portfolio leaderboard</h1>

            <p class="muted">
                Based only on TreadX virtual cash + simulated holdings.
                It is not a measure of real-world investment performance.
            </p>
        </div>

        <a class="btn small" href="dashboard/dashboard.php">
            My Dashboard
        </a>
    </div>

    <section class="panel leaderboard reveal">

        <div class="table-wrap">

            <table class="table">

                <tr>
                    <th>Rank</th>
                    <th>Learner</th>
                    <th>Virtual Cash</th>
                    <th>Holdings</th>
                    <th>Total Virtual Value</th>
                </tr>

                <?php foreach($rows as $i=>$r): ?>

                    <tr class="leader-row <?= ((int)$r['id'] === $uid ? 'current' : '') ?>">

                        <td>
                            <span class="rank-number">
                                #<?= $i + 1 ?>
                            </span>
                        </td>

                        <td>
                            <div class="rank-user">

                                <span class="avatar">
                                    <?= h(strtoupper(substr($r['name'],0,1))) ?>
                                </span>

                                <strong>
                                    <?= h($r['name']) ?>
                                </strong>

                            </div>
                        </td>

                        <td>
                            <?= money($r['balance']) ?>
                        </td>

                        <td>
                            <?= money($r['portfolio']) ?>
                        </td>

                        <td>
                            <strong>
                                <?= money($r['total']) ?>
                            </strong>
                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if(!$rows): ?>

                    <tr>
                        <td colspan="5" class="empty">
                            No learners yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </table>

        </div>

    </section>

</main>

<?php include __DIR__.'/config/footer.php'; ?>