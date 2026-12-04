<?php
echo "<a href=http://localhost/Script%20Aleix%20Garcia%20Pinos/Projecte_Final26_Garcia%20Pinos%20Aleix/login.php>Login</a>
<br>";
echo "<a href=http://localhost/Script%20Aleix%20Garcia%20Pinos/Projecte_Final26_Garcia%20Pinos%20Aleix/logout.php>Logout</a>";
?>

<?php
include 'dbconn.php';

$q = trim($_GET['q'] ?? '');
$productes = [];

if ($q !== '') {
    $like = '%' . $q . '%';

    $stmt = $conn->prepare(
        "SELECT p.id, p.nom, p.descripcio, p.preu, c.nom AS categoria
         FROM productes p
         JOIN categories c ON c.id = p.categoria_id
         WHERE p.nom LIKE ? OR p.descripcio LIKE ?
         ORDER BY p.nom"
    );
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $productes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<form action="" method="get">
    <input type="search" name="q" placeholder="Cerca bicicletes, accessoris..."
           value="<?= htmlspecialchars($q) ?>">
    <button type="submit">Cerca</button>
</form>

<?php if ($q !== ''): ?>
    <h2>Resultats per "<?= htmlspecialchars($q) ?>" (<?= count($productes) ?>)</h2>

    <?php if (count($productes) === 0): ?>
        <p>No s'ha trobat cap producte.</p>
    <?php else: ?>
        <?php foreach ($productes as $p): ?>
            <div>
                <h4><?= htmlspecialchars($p['nom']) ?></h4>
                <p><?= htmlspecialchars($p['categoria']) ?> ·
                   <?= number_format($p['preu'], 2, ',', '.') ?> €</p>
                <p><?= htmlspecialchars(mb_substr($p['descripcio'] ?? '', 0, 100)) ?>...</p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
<?php endif; ?>