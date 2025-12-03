<?php
if (isset($_GET['chembl_id'])) {
    $chembl_id = htmlspecialchars($_GET['chembl_id']);
    $api_url = "https://www.ebi.ac.uk/chembl/api/data/molecule/$chembl_id.json";

    $response = file_get_contents($api_url);
    $data = json_decode($response, true);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChEMBL Search</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>ChEMBL Molecule Search</h1>
    <form method="GET" action="">
        <input type="text" name="chembl_id" placeholder="Enter ChEMBL ID (e.g., CHEMBL39646)" required>
        <button type="submit">Search</button>
    </form>

    <?php if (isset($data['molecule_chembl_id'])): ?>
        <div class="result">
            <h2>Result for <?= $data['molecule_chembl_id']; ?></h2>
            <img src="https://www.ebi.ac.uk/chembl/api/data/image/<?= $chembl_id; ?>" alt="Molecular Structure">
            <p><strong>ID:</strong> <?= $data['molecule_chembl_id']; ?></p>
            <p><strong>Name:</strong> <?= $data['pref_name'] ?? "Undefined"; ?></p>
            <p><strong>Max Phase:</strong> <?= $data['max_phase'] ?? "Unknown"; ?></p>
            <p><strong>Molecular Formula:</strong> <?= $data['molecular_formula'] ?? "N/A"; ?></p>
            <p><strong>Molecular Weight:</strong> <?= $data['molecular_weight'] ?? "N/A"; ?></p>
            <p><strong>Molecule Type:</strong> <?= $data['molecule_type'] ?? "N/A"; ?></p>
        </div>
    <?php elseif (isset($_GET['chembl_id'])): ?>
        <p>No data found for ChEMBL ID <?= $chembl_id; ?>.</p>
    <?php endif; ?>
</body>
</html>
