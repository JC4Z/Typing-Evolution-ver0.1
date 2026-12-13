<?php
session_start(); // Start the session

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

        <title>type-volution</title>
        
        <style></style>
    </head>
    
    <body class="g-body">   
        <!-- Main Website -->
        <div class="main-container">
            <!--  Header -->
            <div class="content-container align-center">
                <div class="step-one">
                    <a href="intro.html"><button class="g-font g-f-brand-bold g-btn-link" style="color: var(--hypercolor);">Welcome to <i class="fa fa-keyboard-o"></i> typ-E-v0.1</button></a>
                </div>
                <div style="position: absolute; right: 0;">
                    <button class="g-font g-btn-solid" onclick="location.href='login.php';" title="Skip Intro"><i class="fa fa-sign-in"></i></button>
                </div>     
            </div>
            <b class="step-two g-font g-f-brand align-center">Type the Following to get Started:</b>
            <!--  Header end -->




            <!-- Game Body -->
            <div id="game" class="intro-main">

                <!-- main -->
                <div class="content-container align-center">

                    <!-- main 1 -->
                    <div class="content-container align-center">


                        <!-- Timer/StopWatch -->
                        <div id="info" class="g-font g-f-brand" style="height: 36px; color: var(--hypercolor);">
                            
                        </div>
                        <!-- Timer/StopWatch end -->
                        

                    </div>
                    <!-- main 1 end -->


                    <!-- main 2 -->
                    <div id="main-stuff" class="content-container align-center">

        
                        <!-- Caps Lock Warnming -->
                        <div id="caps-info" class="g-font g-btn-solid" style="position: absolute; display: none; z-index: 1; margin-top: 48px;">
                            Caps Lock is On!
                        </div>
                        <!-- Caps Lock warming end -->


                        <!-- focus error -->
                        <div id="focus-error" class="g-font g-btn-link g-f-brand-bold" style="margin-top: -16px;">
                            <p><i class="fa fa-hand-pointer"></i> Click Here to Focus</p>
                        </div>
                        <!-- focus error end -->
                       

                        <!-- Text Show  -->
                        <div id="area-disp" class="g-font g-f-brand main-game-styles word-disp" style="width: 60%;">

                            <!-- Active Line indicator -->
                            <div class="g-font" style="position: absolute; margin-top: 64px; transform: translate(-90%, 0);" >
                                <i class="fa fa-chevron-right" aria-hidden="true"></i>
                            </div>
                            <!-- Active Line indicator end -->
                            
                            <b id="para" style="position: absolute;"></b>
                        </div>
                        <!-- Text Show end -->

                        
                        <!-- Text Type -->
                        <textarea id="area-type" class="g-font g-f-brand main-game-styles word-type" style="background-color: var(--bgcolor); caret-color: var(--btncolor); opacity: 0; height: 0px;" 
                        spellcheck="false" 
                        autocorrect="off" 
                        autocomplete="off" 
                        autocapitalize="off"></textarea> 
                        <!-- text Type end -->


                        <div class="content-container align-center">
                            <div class="align-center">
                                <button id="redo" class="g-font g-btn-solid" onclick="removeBlur();"><i class="fa fa-refresh"></i></button>
                                <button style="display: none;" id="redo2" class="g-font g-btn-solid" onclick="removeBlur();"><i class="fa fa-refresh"></i></button>
                                <button  style="display: none;" id="bsp-toggle" class="g-font g-btn-solid"></button>
                            </div>
                        </div>
                    

                        <!-- Virtual Keyboard -->
                        <div id="virtual-keyboard" class="align-center">
                            
                        </div>
                        <!-- Virtual Keyboard end-->


                    </div>
                    <!-- main 2 end -->
    

                </div> 
                <!-- main end -->
            </div>
            <!-- Game Body end -->
            

            <!-- Miscellaneous -->
            <h2 class="g-font align-center">Tip:<b style="background-color: var(--btncolor);">Tab + Enter</b> to <i class="fa fa-refresh"></i> Retry</h2>
            <!-- Miscellaneous end -->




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
        <script src="../Scenario Settings/intro_mode.js"></script>
        <script src="../Virtual_keyboard Settings/virtual_keyboard.js"></script>
        <script src="../Virtual_keyboard Settings/special_keys.js"></script>
        <script src="../Assets/focus-error.js"></script>
        <script src="../Assets/cards.js"></script>
         
    </body>
</html>