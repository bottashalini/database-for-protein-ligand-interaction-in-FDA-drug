<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protein-Ligand Interaction Database</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Protein-Ligand Interaction in FDA-Approved Drugs</h1>
    </header>

    <section class="intro">
        <p>
            This database provides curated information on protein-ligand interactions from FDA-approved drugs.  
            It includes binding affinity, docking scores, and molecular interactions from PDB, ChEMBL, and BindingDB.
        </p>
    </section>

    <section class="search">
        <h2>🔍 Search for a Protein-Ligand Interaction</h2>
        <form action="search.php" method="GET">
            <input type="text" name="query" placeholder="Enter PDB ID, ChEMBL ID, or Ligand Name">
            <button type="submit">Search</button>
        </form>
    </section>

    <section class="tools">
        <h2>🛠 Available Tools</h2>
        <div class="tool-container">
            <div class="tool-box"><a href="chembl.php">ChEMBL Tool</a></div>
            <div class="tool-box"><a href="pdb.php">PDB Tool</a></div>
        </div>
    </section>

    <footer>
        <p>© 2025 Protein-Ligand Interaction Database | Developed for Bioinformatics Research</p>
    </footer>
</body>
</html>

