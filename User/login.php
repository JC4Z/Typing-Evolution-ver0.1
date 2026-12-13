<?php
session_start(); // Start the session


// to retain form details entered.
$old_email = $_SESSION['old_email'] ?? '';
$login_error = $_SESSION['login_error'] ?? '';

$reg_old_email = $_SESSION['reg_old_email'] ?? '';
$reg_login_error = $_SESSION['reg_login_error'] ?? '';

// Clear session values so they don’t persist forever
unset($_SESSION['old_email']);
unset($_SESSION['login_error']);
unset($_SESSION['reg_old_email']);
unset($_SESSION['reg_login_error']);


// Check if the user is already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true) {
    // If logged in, redirect them to the main page
    header("Location: ../User/main_page.php");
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
        

        <title>type-volution signup</title>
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




            <!-- Registration Form -->
            <div class="content-container align-center">
                <div class="align-center">
                    <form id="sign_in" action="../Database Settings/sign_in_user.php" method="post">
                        <p class="g-font"><i class="fa fa-sign-in"></i> sign in</p>
                        <div>
                            <input autofocus class="g-font g-txt-box" type="email" name="email" id="email1" value="<?php echo htmlspecialchars($old_email); ?>" placeholder="email" required pattern="^([a-z0-9_]{5,})@([a-z]{3,}\.[a-z]{2,})$" title="Please use a realistic email!">
                        </div>
                        <div>
                            <input class="g-font g-txt-box" type="password" name="pass" id="pass1" placeholder="password" required pattern="^(?=.*[a-zA-Z])(?=.*\d)(?=.*[^\da-zA-Z\s]).{8,}$" title="Atleast 8 characters, must have atleast a letter, a number & a special character!">
                        </div>
                        <div>
                            <input class="g-font g-txt-box" type="password" name="v_pass" id="v_pass1" placeholder="verify password" required pattern="^(?=.*[a-zA-Z])(?=.*\d)(?=.*[^\da-zA-Z\s]).{8,}$" title="Atleast 8 characters, must have atleast a letter, a number & a special character!">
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
                <div class="align-center">
                    
                    <form id="sign_up" action="../Database Settings/sign_up_user.php" method="post">
                        <p class="g-font"><i class="fa fa-user-plus"></i> sign up</p>
                        <div>
                            <input class="g-font g-txt-box" type="text" name="uname" id="uname2" placeholder="username" required pattern="^[A-Za-z]{4,}[0-9_]*$" title="Atleast 4 letters followed by optional numbers/underscore. No spaces allowed!">
                        </div>
                        <div>
                            <input class="g-font g-txt-box" type="email" name="email" id="email2" value="<?php echo htmlspecialchars($reg_old_email); ?>" placeholder="email" required pattern="^([a-z]{5,}[0-9_]*)@([a-z]{3,}\.[a-z]{2,})$" title="Please use a realistic email!">
                        </div>
                        <div>
                            <input class="g-font g-txt-box" type="email" name="v_email" id="v_email2" placeholder="verify email" required pattern="^([a-z]{5,}[0-9_]*)@([a-z]{3,}\.[a-z]{2,})$" title="Please use a realistic email!">
                        </div>
                        <div>
                            <input class="g-font g-txt-box" type="password" name="pass" id="pass2" placeholder="password" required pattern="^(?=.*[a-zA-Z])(?=.*\d)(?=.*[^\da-zA-Z\s]).{8,}$" title="Atleast 8 characters, must have letters, numbers & special characters!">
                        </div>
                        <div>
                            <input class="g-font g-txt-box" type="password" name="v_pass" id="v_pass2" placeholder="verify password" required pattern="^(?=.*[a-zA-Z])(?=.*\d)(?=.*[^\da-zA-Z\s]).{8,}$" title="Atleast 8 characters, must have letters, a numbers & special characters!">
                        </div>
                        <?php if (!empty($reg_login_error)): ?>
                            <div>
                                <b class="g-font align-center" style="color: var(--hypercolor);"><?php echo htmlspecialchars($reg_login_error); ?></b>
                            </div>
                        <?php endif; ?>
                        <div>
                            <button class="g-font g-btn-solid" style="width: 100%;">sign up</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Registration Form end-->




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