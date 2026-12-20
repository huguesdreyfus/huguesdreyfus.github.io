<?php
// navbar.php, include in html body
?>

<div id="common_header">
    <img id="header_image" src="back_end/assets/image_self.jpeg" alt="A photo of me">
    <div id="header_text">
        <h1 class="page_title">
            <a class="link_inner" href="index.php">
                Hugues Dreyfus
            </a>
        </h1>
    </div>
    <button id="nav_toggle" aria-label="Toggle navigation">☰</button>
    <nav>
        <a class="link_inner" href="index.php">Home</a>
        <a class="link_inner" href="about_me.php">About Me</a>
        <a class="link_inner" href="portfolio.php">Portfolio</a>
        <a class="link_outer" href="https://www.linkedin.com/in/hugues-dreyfus/" target="_blank">LinkedIn</a>
        <a class="link_outer" href="https://github.com/huguesdreyfus" target="_blank">GitHub</a>
        <pre style="cursor:default;">    </pre>
        <span id="darklight_toggle"><i class="fa-solid fa-circle-half-stroke"></i></span>
    </nav>
</div>