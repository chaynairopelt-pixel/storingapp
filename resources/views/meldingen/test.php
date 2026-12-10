<?php require_once __DIR__.'/../../../config/config.php'; ?>
<!doctype html>
<html lang="nl">

<head>
    <title>StoringApp / Meldingen</title>
    <?php require_once __DIR__.'/../components/head.php'; ?>
</head>

<body>

    <?php require_once __DIR__.'/../components/header.php'; ?>

    <div class="container">
        <h1>Meldingen</h1>
        <a href="create.php">Nieuwe melding &gt;</a>

        <?php if(isset($_GET['msg']))
        {
            echo "<div class='msg'>" . htmlspecialchars($_GET['msg']) . "</div>";
        } ?>

        <div style="height: 300px; background: #ededed; display: flex; justify-content: center; align-items: center; color: #666666;">
            <?php
            //1. Verbinding
            require_once __DIR__.'/../../../config/conn.php';

            //2. Query
            $query = "SELECT * FROM meldingen";

            //3. Prepare
            $statement = $conn->prepare($query);

            //4. Execute
            $statement->execute([]);

            //5. Fetchall
            $meldingen = $statement->fetchAll();

            echo "Aantal meldingen: " . count($meldingen);

            foreach ($meldingen as $melding) {
                echo "<div>" . ucfirst(strtolower($melding['type'])) . "</div>";
            }
//gemeld op omzet naar nederlands datum formaat
            foreach ($meldingen as $melding) {
                $date = new DateTime($melding['gemeld_op']);
                echo "<div>" . $date->format('d-m-Y ') . "</div>";
            }

            // getal afronden naar 1 decimaal
            // foreach ($meldingen as $melding) {
            // $getal = $melding['capaciteit'];
            // echo "<div>" . round($getal, 1) . "</div>";
// OF DEZE 
            foreach ($meldingen as $melding) {
    echo "<div>" . round($melding['capaciteit'], 1) . "</div>";
}






            ?>
        </div>
    </div>






        </div>
    </div>
</body>
</html>
           