<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anthill Silverfields</title>
<link rel="stylesheet"
      href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
    </head>

<body>
    <header class="header">
        <a class="logo" href="#home">
            <?php asset('logo.png', 'Anthill'); ?>
         <span class="logo-text">anthill</span>
        </a>
        <button class="menu"
        aria-controls="nav"
        aria-expanded="false"
        type="button">

    <span class="hamburger-icon" aria-hidden="true">
        <span></span>
        <span></span>
        <span></span>
    </span>


</button>
        <nav id="nav">
            <a href="#home">Home</a>
            <a href="#about">About Us</a>
            <a href="#story">Our Story</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
            <a class="btn" href="#enquiry">Get Cost Sheet</a></nav>
    </header>