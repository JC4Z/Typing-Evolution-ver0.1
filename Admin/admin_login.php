<?php
session_start(); // Start the session


// to retain form details entered.
$old_email = $_SESSION['admin_old_email'] ?? '';
$login_error = $_SESSION['admin_login_error'] ?? '';

// Clear session values so they don’t persist forever
unset($_SESSION['admin_old_email']);
unset($_SESSION['admin_login_error']);


// Check if the admin is already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] == true) {
    // If logged in, redirect them to the main page
    header("Location: ../Admin/admin_dashboard.php");
    exit();  // Stop further script execution
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- Font and Icons Import -->
        <?php include "../Templates/fonts_icons.php"?>
        
        <title>type-volution admin login</title>
    </head>

    <body class="g-body">
        <!-- Main Website -->
        <div class="main-container">




            <!--  Header -->
            <div class="content-container align-center">
                <div class="align-center">
                    <button class="g-font g-f-brand-bold" style="border: none; background: none;" disabled><i class="fa fa-keyboard-o"></i> typ-E-v0.1</button>
                </div>
            </div>
            <!--  Header end -->


    

            <!-- Admin Login Form -->
            <div class="content-container align-center">
                <div class="align-center">
                    <form id="sign_in" action="../Database Settings/sign_in_admin.php" method="post">
                        <p class="g-font"><i class="fa fa-sign-in"></i> Admin sign in</p>
                        <div>
                            <input class="g-font g-txt-box" type="email" id="email" name="email" value="<?php echo htmlspecialchars($old_email); ?>" placeholder="email" required pattern="^([a-z0-9_]{5,})@([a-z]{3,}\.[a-z]{2,})$" title="Please use a realistic email!">
                        </div>
                        <div>
                            <input class="g-font g-txt-box" type="password" id="pass" name="pass" placeholder="password" required pattern="^(?=.*[a-zA-Z])(?=.*\d)(?=.*[^\da-zA-Z\s]).{8,}$" title="Atleast 8 characters, must have atleast a letter, a number & a special character!">
                        </div>
                        <div>
                            <input class="g-font g-txt-box" type="password" id="v_pass" name="v_pass" placeholder="verify password" required pattern="^(?=.*[a-zA-Z])(?=.*\d)(?=.*[^\da-zA-Z\s]).{8,}$" title="Atleast 8 characters, must have atleast a letter, a number & a special character!">
                        </div>
                        <?php if (!empty($login_error)): ?>
                            <div>
                                <b class="g-font align-center" style="color: var(--hypercolor);"><?php echo htmlspecialchars($login_error); ?></b>
                            </div>
                        <?php endif; ?>
                        <div>
                            <button class="g-font g-btn-solid" style="width: 100%;">sign in</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Admin Login Form end-->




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