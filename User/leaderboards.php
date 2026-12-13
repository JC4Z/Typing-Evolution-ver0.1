<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../User/login.php");
    exit(); 
}

$username = $_SESSION['username']; 
$email = $_SESSION['email']; 

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- Font and Icons Import -->
        <?php include "../Templates/fonts_icons.php"?>
        
        
        <title>type-volution</title>
        
        <style></style>
    </head>
    
    <body class="g-body">   
        <!-- Main Website -->
        <div class="main-container">



            
            <!--  Header -->
            <div class="content-container align-center">
                <div class="align-left">
                    <a href="main_page.php"><button class="g-font g-f-brand-bold g-btn-link" style="color: var(--hypercolor);"><i class="fa fa-keyboard-o"></i> typ-E-v0.1</button></a>
                </div>
                <div id="rank" class="align-right">
                    <abbr title="Leaderboards"><button class="g-font g-btn-solid" onclick="location.href='main_page.php';"><i class="fa fa-arrow-left"></i> Go Back</button></abbr>
                </div>
            </div>
            <!--  Header end -->




            <!-- Leaderboards -->
             <h2 class="g-font g-f-brand align-center">Leaderboards: Top 100</h2>
            <div id="boards">
                <style>
                    table
                    {
                        border-radius: 24px;
                        border: 4px solid var(--hypercolor);
                        margin: auto;
                    }
                    th
                    {
                        border-radius: 12px;
                        width: 196px;
                        font-size: large;
                    }
                    td
                    {
                        text-align: center; 
                        font-size: medium;  
                        font-weight: bold;  
                        border-right: 4px solid var(--hypercolor);   
                    }
                </style>
                <table cellpadding="15" cellspacing="15" class="g-font">
                    <caption class="g-f-bold">Mode: Time 15s</caption>
                    <tr class="g-btn-solid">
                        <th>
                            user
                        </th>
                        <th title="Words Per Minute">
                            W.P.M
                        </th>
                        <th>
                            accuracy
                        </th>
                        <th>
                            Achievement Moment
                        </th>
                    </tr>
                    <?php
                        include "../Database Settings/config.php";  
                        $query = "SELECT username, wpm, accuracy, score_date FROM type_evo_users WHERE wpm > 0 ORDER BY wpm DESC LIMIT 100";
                        $res = mysqli_query($db_con, $query);
                        if ($res)
                        {
                            while($row = mysqli_fetch_assoc($res))
                            {
                                echo"<tr>
                                        <td>".$row['username']."</td>
                                        <td>".$row['wpm']."</td>
                                        <td>".$row['accuracy']."%</td>
                                        <td>".$row['score_date']."</td>
                                    </tr>";
                            }
                        }
                    ?>
                </table>
            </div>
            <!-- Leaderboards End -->




            <!-- Footer -->
            <?php include "../Templates/footer.php"?>
            <!-- Footer end -->
        </div>
        <!-- Main Website end -->




        <!-- global css Import -->
        <link id="theme-stylesheet" rel="stylesheet" href="../Theme Settings/Theme List/snow_light.css">
        <link rel="stylesheet" href="../Assets/global.css">
        
        <!-- native css Import -->
        <link rel="stylesheet" href="../Scenario Settings/scenarios.css">

        <!-- javascript Import -->
        <script src="../Theme Settings/theme_manipulator.js"></script>
        <script src="../Assets/cards.js"></script>

    </body>
</html>