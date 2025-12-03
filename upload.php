<?php
include 'db_connect.php';

$file = 'final_revised_protein_ligand_interactions.csv';

if (($handle = fopen($file, "r")) !== FALSE) {
    fgetcsv($handle); // Skip header row
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        $protein = $conn->real_escape_string($data[0]);
        $ligand = $conn->real_escape_string($data[1]);
        $pdb_id = $conn->real_escape_string($data[2]);
        $drugbank_id = $conn->real_escape_string($data[3]);
        $chembl_id = $conn->real_escape_string($data[4]);
        $binding_affinity = $conn->real_escape_string($data[5]);
        $docking_score = $conn->real_escape_string($data[6]);

        $sql = "INSERT INTO interactions 
                (protein_name, ligand_name, pdb_id, drugbank_id, chembl_id, binding_affinity, docking_score) 
                VALUES ('$protein', '$ligand', '$pdb_id', '$drugbank_id', '$chembl_id', '$binding_affinity', '$docking_score')";
        
        $conn->query($sql);
    }
    fclose($handle);
    echo "Data uploaded successfully!";
} else {
    echo "Error opening file.";
}

$conn->close();
?>
