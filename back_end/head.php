<?php
// head.php, include in html head
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Hugues Dreyfus' <?=$description?>">    
<meta name="keywords" content="Hugues Dreyfus, personal website, CV, portfolio">
<meta name="author" content="Hugues Dreyfus">

<title>Hugues Dreyfus' site</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
<link rel="stylesheet" href="back_end/styles.css">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://kit.fontawesome.com/ec0d48779e.js" crossorigin="anonymous"></script>
<script src="back_end/js_functions.js" defer></script>

<script>
    if (localStorage.getItem("dark_theme") === 1) {
        $(":root").addClass("dark_mode");
    }
</script>