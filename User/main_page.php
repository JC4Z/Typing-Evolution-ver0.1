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
        <script>
            function confirmLogout() 
            {
                var confirmation = confirm("Are you sure you want to log out?");

                if (confirmation) {
                    window.location.href = '../Database Settings/logout_user.php';
                }
            }
        </script>
    </head>
    
    <body class="g-body">   
        <!-- Main Website -->
        <div class="main-container">



            
            <!--  Header -->
            <div class="content-container align-center">
                <div class="align-left">
                    <a href="main_page.php"><button class="g-font g-f-brand-bold g-btn-link" style="color: var(--hypercolor);"><i class="fa fa-keyboard-o"></i> typ-E-v0.1</button></a>
                    
                    <button class="g-font g-btn-solid" onclick="confirmLogout();" title="Logout from Current Session">
                        <b class="g-font g-f-bold">
                            <?php echo $username ?>
                        </b>

                        <i class="fa fa-power-off"></i>
                    </button>
                </div>
                <div id="rank" class="align-right">
                    <a href="leaderboards.php"><abbr title="Leaderboards"><button class="g-font g-btn-solid"><i class="fa fa-users"></i> Leaderboards</button></abbr></a>
                </div>
            </div>
            <!--  Header end -->




            <!-- Game Body -->
            <div id="game">
                <!-- Scenario Options -->
                <div class="content-container align-center">
                    <!-- <div class="align-center"> -->
                        <!-- Scenario Type -->
                        <abbr title="Timed"><button class="main-op  g-font g-btn-menu" value="T" onclick="time_mode(15)"><i class="fa fa-clock-o" style="font-size: medium;"></i> timed</button></abbr>
                        <abbr title="Words"><button class="main-op  g-font g-btn-menu" value="W" onclick="word_mode(10)"><i class="fa fa-bold"></i> words</button></abbr>
                        <abbr title="Story"><button class="main-op  g-font g-btn-menu" value="S" onclick="story_mode('Nature is Precious.txt'); populateStoryMenu();"><i class="fa fa-file-text"></i> story</button></abbr>
                        <!-- <abbr title="custom"><button class="main-op  g-font g-btn-menu" value="S" onclick="story_mode('Nature is Precious.txt'); populateStoryMenu();"><i class="fa fa-file-pen"></i> custom</button></abbr> -->

                        <!-- Divider -->
                        <button class="divider g-font g-btn-menu" style="color: var(--btncolor);">||</button>

                        <!-- Time Scenario Level -->
                        <button class="time-op   g-font g-btn-menu" value="15"  onclick="time_mode(this.value)">15s</button>
                        <button class="time-op   g-font g-btn-menu" value="30"  onclick="time_mode(this.value)">30s</button>
                        <button class="time-op   g-font g-btn-menu" value="60"  onclick="time_mode(this.value)">60s</button>
                        <button class="time-op   g-font g-btn-menu" value="120"  onclick="time_mode(this.value)">120s</button>
                        <button class="time-op   g-font g-btn-menu" onclick="f_item_open('custom_time_inp')"><i class="fa fa-sort"></i></button>
                        <div id="custom_time_inp" class="card main-game-styles" style="top: 196px; z-index: 2; width: 30%;"></div>

                        <!-- Word Scenario Level -->
                        <button class="word-op   g-font g-btn-menu" value="10" onclick="word_mode(this.value)">10w</button>
                        <button class="word-op   g-font g-btn-menu" value="25" onclick="word_mode(this.value)">25w</button>
                        <button class="word-op   g-font g-btn-menu" value="50" onclick="word_mode(this.value)">50w</button>
                        <button class="word-op   g-font g-btn-menu" value="100" onclick="word_mode(this.value)">100w</button>
                        <button class="word-op   g-font g-btn-menu" onclick="f_item_open('custom_word_inp')"><i class="fa fa-sort"></i></button>
                        <div id="custom_word_inp" class="card main-game-styles" style="top: 196px; z-index: 2; width: 30%;"></div>
                    <!-- </div> -->
                </div>
                <!-- Scenario Options end -->

                


                <!-- main -->
                <div class="content-container align-center">

                    <!-- main 1 -->
                    <div class="content-container align-center">


                        <!-- Story List -->
                        <div id="story-list" class="align-left">
                            <style>
                                .g-story-list
                                {
                                    outline: none;
                                    cursor: pointer;
                                    background: var(--btncolor);
                                }
                            </style>
                            <select id="story-menu" class="g-font g-story-list" onchange="story_mode(this.value)">
                            </select>
                        </div>
                        <!-- Story List end -->

                    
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
                        <div id="focus-error" class="g-font g-btn-link g-f-brand-bold">
                            <p><i class="fa fa-hand-pointer"></i> Click Here to Focus</p>
                        </div>
                        <!-- focus error end -->
                       

                        <!-- Text Show  -->
                        <div id="area-disp" class="g-font g-f-brand main-game-styles">

                            <!-- Active Line indicator -->
                            <div class="g-font" style="position: absolute; margin-top: 64px; transform: translate(-90%, 0);" >
                                <i class="fa fa-chevron-right" aria-hidden="true"></i>
                            </div>
                            <!-- Active Line indicator end -->
                            
                            <b id="para" style="position: absolute;"></b>
                        </div>
                        <!-- Text Show end -->

                        
                        <!-- Text Type -->
                        <textarea id="area-type" class="g-font g-f-brand main-game-styles" style="background-color: var(--bgcolor); caret-color: var(--btncolor);" 
                        spellcheck="false" 
                        autocorrect="off" 
                        autocomplete="off" 
                        autocapitalize="off"></textarea> 
                        <!-- text Type end -->


                        <div class="content-container align-center">
                            <div class="align-center">
                                <button id="redo" class="g-font g-btn-solid" onclick="removeBlur()" title="Reset Run"><i class="fa fa-refresh"></i></button>
                                <button id="bsp-toggle" class="g-font g-btn-solid" title="Toggle Backspace"></button>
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
            



            <!-- Statistics Body -->
            <audio id="scenario-end" src="../Scenario Settings/scenario_end.mp3" preload="auto"></audio>
            <div id="stats" class="content-container align-center" style="display: none; margin-top: 100px;">        
                <div class="main1">
                    <div class="g-font r1 neutral">
                        <h1 id="wpm" class="align-center negative" style="font-size: 4em;"></h1>
                        <h1 class="align-center">WPM</h1>
                    </div>
                    <div class="g-font r1 negative">
                        <h1 class="align-center">Accuracy:</h1>
                        <h1 id="acr" class="align-center" style="font-size: 3em;"></h1>
                    </div>

                    <div class="g-font r1 positive">
                            <h1 id="length" style="font-size: 3em;" class="neutral"></h1>
                            <b>Duration(Timer/Stopwatch)</b>
                    </div>
                    <div class="g-font r1 negative">
                        <b>RAW WPM</b>
                        <h1 id="raw" class="align-center" style="font-size: 3em;"></h1>
                    </div>
                    
                    <div class="g-font r2 positive">
                        <b>Characters</b>
                        <div class="align-center">
                            <h1 id="c-char"></h1>
                            <h1 id="in-char"></h1>
                            <h1 id="tot-char"></h1>
                        </div>
                        <I>(Correct/In-correct/Total)</I>
                    </div>
                    
                    <div class="g-font r1 positive">
                        <div class="align-center">
                            <b>Scenario</b>    
                            <h1 id="mode" style="font-size: 2.25em;"></h1> 
                        </div>
                    </div>
                    <div class="r1 g-font neutral">
                        <button id="redo2" class="g-font r3 g-f-brand g-btn-solid" onclick="removeBlur()" title="ReloadLast Mode"><i class="fa fa-refresh"></i></button>
                        <button class="g-font r3 g-f-brand g-btn-solid" onclick="location.href='leaderboards.php';" title="Leaderboards"><i class="fa fa-users"></i></button>                    
                    </div>
                </div>
            </div>
            <!-- Statistics Body end -->
    



            <!-- Miscellaneous -->
            <h2 class="g-font align-center">Tip:<b style="background-color: var(--btncolor);">Tab + Enter</b> to <i class="fa fa-refresh"></i> Last Mode</h2>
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
        <script src="../Story Settings/story_manipulator.js"></script>
        <script src="../Scenario Settings/scenario_ui.js"></script>
            <script src="../Scenario Settings/words.js"></script>
            <script src="../Scenario Settings/time_mode.js"></script>
            <script src="../Scenario Settings/word_mode.js"></script>
            <script src="../Scenario Settings/story_mode.js"></script>

        <script src="../Virtual_keyboard Settings/virtual_keyboard.js"></script>
        <script src="../Virtual_keyboard Settings/special_keys.js"></script>
        <script src="../Assets/focus-error.js"></script>
        <script src="../Assets/cards.js"></script>
        
    </body>
</html>