<?php
include 'db_connect.php';

$search = isset($_GET['query']) ? $conn->real_escape_string($_GET['query']) : "";

$sql = "SELECT * FROM interactions WHERE 
        pdb_id LIKE '%$search%' OR 
        chembl_id LIKE '%$search%' OR 
        drugbank_id LIKE '%$search%'";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Search Results</h2>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Protein Name</th>
                <th>Ligand Name</th>
                <th>PDB ID</th>
                <th>DrugBank ID</th>
                <th>ChEMBL ID</th>
                <th>Binding Affinity</th>
                <th>Docking Score</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['protein_name']; ?></td>
                    <td><?php echo $row['ligand_name']; ?></td>
                    <td><?php echo $row['pdb_id']; ?></td>
                    <td><?php echo $row['drugbank_id']; ?></td>
                    <td><?php echo $row['chembl_id']; ?></td>
                    <td><?php echo $row['binding_affinity']; ?></td>
                    <td><?php echo $row['docking_score']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No results found for '<?php echo htmlspecialchars($search); ?>'.</p>
    <?php endif; ?>
</body>
</html>
<?php $conn->close(); ?>
