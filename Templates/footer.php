<?php

?>
<div class="content-container align-center">
    <div class="content-container align-center">
        <div class="align-left">
            <button class="g-font g-btn-link" onclick="f_item_open('contact')"><i class="fa fa-envelope"></i> contact</button>
            <button class="g-font g-btn-link" onclick="f_item_open('about')"><i class="fa fa-info-circle"></i> about us</button>

            <a href="https://www.facebook.com/typingevolution/" target="_blank"><button class="g-font g-btn-link g-f-brand"><i class="fab fa-facebook"></i></button></a>
            <a href="https://www.instagram.com/typingevolution/" target="_blank"><button class="g-font g-btn-link g-f-brand"><i class="fab fa-instagram"></i></button></a>
            <a href="https://discord.gg/JmP7Sxez" target="_blank"><button class="g-font g-btn-link g-f-brand"><i class="fab fa-discord"></i></button></a>
            <a href="https://x.com/typingevolution/" target="_blank"><button class="g-font g-btn-link g-f-brand"><i class="fab fa-x-twitter"></i></button></a>

            <!-- contact, feedback, about load -->
            <div id="contact" class="card main-game-styles"></div>
            <div id="about" class="card main-game-styles"></div>
        </div>
        <div class="align-right">
            <button id="theme" class="toggle g-font g-btn-solid" onclick="theme_menu()"><i class="fa fa-paint-brush"></i> Themes</button>
            <ul class="centered-list g-font" id="theme-list">
            
            </ul>
            <!-- theme loading script -->
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    const savedTheme = sessionStorage.getItem('selectedTheme');
                    if (savedTheme) {
                    document.getElementById('theme-stylesheet')
                            .setAttribute('href', '../Theme Settings/Theme List/' + savedTheme);
                    }
                });
            </script>
        </div>
    </div>
    <div class="content-container align-center">
        <div class="align-center g-font">
            &copy; 2025 typ-E-v0.1 All rights reserved.
        </div>
    </div>
</div>