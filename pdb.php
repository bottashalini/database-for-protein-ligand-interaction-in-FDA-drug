<?php
if (isset($_GET['pdb_id'])) {
    $pdb_id = htmlspecialchars($_GET['pdb_id']);
    $api_url = "https://data.rcsb.org/rest/v1/core/entry/$pdb_id";

    $response = file_get_contents($api_url);
    $data = json_decode($response, true);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDB Search</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>PDB Structure Search</h1>
    <form method="GET" action="">
        <input type="text" name="pdb_id" placeholder="Enter PDB ID (e.g., 4HHB)" required>
        <button type="submit">Search</button>
    </form>

    <?php if (isset($data['rcsb_id'])): ?>
        <div class="result">
            <h2>Result for <?= $data['rcsb_id']; ?></h2>
            <img src="https://cdn.rcsb.org/images/structures/<?= strtolower($pdb_id) ?>.jpg" alt="PDB Structure">
            <p><strong>ID:</strong> <?= $data['rcsb_id']; ?></p>
            <p><strong>Title:</strong> <?= $data['struct']['title'] ?? "N/A"; ?></p>
            <p><strong>Experimental Method:</strong> <?= $data['rcsb_entry_info']['experimental_method'] ?? "N/A"; ?></p>
            <p><strong>Resolution:</strong> <?= $data['rcsb_entry_info']['resolution_combined'][0] ?? "N/A"; ?> Å</p>
            <p><strong>Macromolecule:</strong> <?= $data['struct_keywords']['pdbx_keywords'] ?? "N/A"; ?></p>
        </div>
    <?php elseif (isset($_GET['pdb_id'])): ?>
        <p>No data found for PDB ID <?= $pdb_id; ?>.</p>
    <?php endif; ?>
</body>
</html>
