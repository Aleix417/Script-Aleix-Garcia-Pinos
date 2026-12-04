<?php
session_start();
include 'dbconn.php';

// Paràmetres de cerca (vénen del formulari per GET)
$q = trim($_GET['q'] ?? '');
$categoria = (int)($_GET['categoria'] ?? 0);

// Categories per al desplegable del filtre
$categories = $conn->query("SELECT id, nom FROM categories ORDER BY nom")->fetch_all(MYSQLI_ASSOC);

// Consulta base: tots els productes amb el nom de la seva categoria
$sql = "SELECT p.id, p.nom, p.descripcio, p.preu, p.stock, c.nom AS categoria
        FROM productes p
        JOIN categories c ON c.id = p.categoria_id
        WHERE 1=1";
$types = "";
$params = [];

// Si s'ha escrit alguna cosa, s'afegeix el filtre de text
if ($q !== '') {
    $sql .= " AND (p.nom LIKE ? OR p.descripcio LIKE ?)";
    $like = '%' . $q . '%';
    $types .= "ss";
    $params[] = $like;
    $params[] = $like;
}

// Si s'ha triat una categoria, s'afegeix el filtre de categoria
if ($categoria > 0) {
    $sql .= " AND p.categoria_id = ?";
    $types .= "i";
    $params[] = $categoria;
}

$sql .= " ORDER BY p.nom";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$productes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="../css/productes.css">
    <title>Productes</title>
</head>

<body class="bg-light">

    <!-- Barra de navegació -->
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fa fa-bicycle"></i> Botiga de bicicletes</a>
            <span class="navbar-text">
                <?php if (isset($_SESSION['username'])): ?>
                    <i class="fa fa-user"></i> <?= htmlspecialchars($_SESSION['username']) ?>
                <?php else: ?>
                    <a href="login.php" class="nav-login">Inicia sessió</a>
                <?php endif; ?>
            </span>
        </div>
    </nav>

    <div class="container py-4">
        <h2 class="mb-4">Productes</h2>

        <!-- Formulari de cerca i filtre (sense JavaScript) -->
        <form action="" method="get" class="row g-2 mb-4 cerca-form">
            <div class="col-md-6">
                <input type="search" name="q" class="form-control" placeholder="Cerca bicicletes, accessoris..."
                    value="<?= htmlspecialchars($q) ?>">
            </div>
            <div class="col-md-4">
                <select name="categoria" class="form-select">
                    <option value="0">Totes les categories</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= $categoria === (int)$c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-success"><i class="fa fa-search"></i> Cerca</button>
            </div>
        </form>

        <p class="text-muted"><?= count($productes) ?> producte(s) trobat(s)</p>

        <?php if (count($productes) === 0): ?>
            <div class="alert alert-warning">No s'ha trobat cap producte amb aquests criteris.</div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach ($productes as $p): ?>
                    <div class="col">
                        <div class="card h-100 producte-card">
                            <div class="producte-img">
                                <i class="fa fa-bicycle fa-4x"></i>
                            </div>
                            <div class="card-body">
                                <span class="badge bg-secondary"><?= htmlspecialchars($p['categoria']) ?></span>
                                <h5 class="card-title mt-2"><?= htmlspecialchars($p['nom']) ?></h5>
                                <p class="card-text text-muted">
                                    <?= htmlspecialchars(mb_substr($p['descripcio'] ?? '', 0, 100)) ?>
                                </p>
                            </div>
                            <div class="card-footer d-flex justify-content-between align-items-center">
                                <span class="producte-preu"><?= number_format($p['preu'], 2, ',', '.') ?> €</span>
                                <?php if ($p['stock'] <= 0): ?>
                                    <span class="badge bg-danger">Esgotat</span>
                                <?php elseif ($p['stock'] <= 3): ?>
                                    <span class="badge bg-warning text-dark">Últimes unitats</span>
                                <?php else: ?>
                                    <span class="badge bg-success">En estoc</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>