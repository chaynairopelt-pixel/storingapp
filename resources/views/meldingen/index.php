<?php

session_start();
var_dump($_SESSION);
exit();

?>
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
            require_once  '../../../config/conn.php';

            $sort = "";
             $filter = "";
 
            if (isset($_GET['sort'])) {
                $sort = $_GET['sort'];
            } else {
                $sort = "";
            }
            if (isset($_GET['filter'])) {
                $filter = $_GET['filter'];
            } else {
                $filter = "";
            }

            //2. Query
            $query = "SELECT * FROM meldingen";
            //2. Query
            if (empty($sort)) 
               if (empty($filter)) { 
                var_dump($filter);
                $query = "SELECT * FROM meldingen";
            }else {
                $query = "SELECT * FROM meldingen WHERE melder like :melderfilter";
            } else {
                $query = "SELECT * FROM meldingen ORDER BY :sort :sortdir";
            }

            //3. Prepare
            $statement = $conn->prepare($query);

            //4. Execute
            if (empty($sort)) 
               if (empty($filter))  
                $statement->execute([]);
                else {
                $statement->execute([ ":melderfilter" => "%" . $filter . "%"]);
            } else {
                $statement->execute([ ":sort" => $sort, ":sortdir" => $sortdir]);
            }

            //5. Fetchall
            $meldingen = $statement->fetchAll();

            if(count($meldingen) > 0) {




            

            // // if (isset($_GET['sortdir'])) {
            // //     $sortdir = $_GET['sortdir'];
            // // } else {
            // //     $sortdir = "";
            // }





        ?>


<form action="index.php" method="GET">
    <input type="text" name="filter">
    <input type="submit" value="Filter">
</form>
<table>
    <thead>
        <tr>
            <th><a href="">Attractienaam</a></th>

            <th>Type</th>
            <th>Capaciteit</th>
            <th>Melder</th>
            <th>Gemeld op</th>
            <th>Overige info</th>
        </tr>
    </thead>
    <tbody>

     <?php

            foreach($meldingen as $melding) {

                echo "<tr>";

                echo "<td>
                        <a href='edit.php?id=" . $melding['id'] . "'>"
                        . $melding['attractie'] . "</a>
                        </td>";

                echo "<td>" .$melding['type'] . "</td>";
                echo "<td>" .$melding['capaciteit'] . "</td>";
                echo "<td>" .$melding['melder'] . "</td>";
                echo "<td>". date ("d-m-y H:i:s", strtotime($melding['gemeld_op'])) . "</td>";
                echo "<td>" .$melding['overige_info']  . "</td>";
                echo "</tr>";
            }
            ?>
              </tbody>
            </table>

            <?php
            } else {
                echo "Er zijn nog geen meldingen.";
            }
            ?>
        </div>
    </div>

</body>

</html>