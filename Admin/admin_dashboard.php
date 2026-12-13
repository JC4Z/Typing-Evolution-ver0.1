<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../Admin/admin_login.php");
    exit(); 
}

$username = $_SESSION['username']; 
$email = $_SESSION['admin_email']; 

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- Font and Icons Import -->
        <?php include "../Templates/fonts_icons.php"?>

        <title>type-volution admin dashboard</title>
        <script>
            function confirmLogout() 
            {
                var confirmation = confirm("Are you sure you want to log out?");

                if (confirmation) {
                    window.location.href = '../Database Settings/logout_admin.php';
                }
            }
        </script>
    </head>
    
    <body class="g-body">   
        <!-- Main Website -->
        <div class="main-container">




            <!--  Header -->
            <div class="content-container align-center">
                <div class="align-center">
                    <button class="g-font g-f-brand-bold" style="border: none; background: none;" disabled><i class="fa fa-keyboard-o"></i> typ-E-v0.1</button>
                    <button class="g-font g-btn-solid" onclick="confirmLogout();" title="Logout from Current Session">
                        <b class="g-font g-f-bold">
                            <?php echo $username ?>
                        </b>

                        <i class="fa fa-power-off"></i>
                    </button>
                </div>
            </div>
            <!--  Header end -->




            <!-- Admin Welcome -->
            <div class="content-container align-center">
                <div class="align-center g-font g-f-brand">
                    Welcome To Admin Dashboard
                </div>
            </div>
            <!-- Admin Welcome End -->




            <!-- Theme Uploader -->
            <div class="content-container align-center">
                <div class="admin-work-panel align-left">
                    <div class="align-center">
                        <b class="g-font">Add a New <span style="color: var(--bgcolor);">Theme:</span> </b>
                    </div>
                    <div>
                        <form action="../Theme Settings/theme_adder.php" method="post" enctype="multipart/form-data">
                            <div class="align-center">
                                <button class="g-btn-solid"><input class="g-font" type="file" name="themeFile" id="themeFile" accept=".css" required></button>
                            </div>
                            <div class="align-center">
                                <button class="g-font g-btn-solid align-center" type="submit">Update Theme Collection</button>
                            </div>
                        </form>                        
                    </div>
                </div>
            </div>
            <!-- Theme Uploader end -->

            


            <!-- Story Uploader -->
             <div class="content-container align-center">
                <div class="admin-work-panel align-left">
                    <div class="align-center">
                        <b class="g-font">Add a New <span style="color: var(--bgcolor);">Story:</span> </b>
                    </div>
                    <div>
                        <form action="../Story Settings/story_adder.php" method="post" enctype="multipart/form-data">
                            <div class="align-center">
                                <button class="g-btn-solid"><input class="g-font" type="file" name="themeFile" id="themeFile" accept=".txt" required></button>
                            </div>
                            <div class="align-center">
                                <button class="g-font g-btn-solid align-center" type="submit">Update Story Collection</button>
                            </div>
                        </form>                        
                    </div>
                </div>
            </div>
            <!-- Story Uploader End -->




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