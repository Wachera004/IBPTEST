<?php
    $currentPage = "home";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Website</title>
    <style>
        nav ul {
            list-style: none;
            padding: 0;
            background: #333;
        }
        nav li {
            display: inline-block;
        }
        nav a {
            display: block;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <?php
                $menuItems = array(
                    "home" => "Home",
                    "about" => "About",
                    "services" => "Services",
                    "contact" => "Contact",
                );
                foreach($menuItems as $page => $label) {
                    $activeClass = ($page == $currentPage) ? 'class="active"' : '';
                    echo "<li><a href='$page.php' $activeClass> $label</a></li>";
                }
            ?>
        </ul>
    </nav>
    
    <h1>Welcome to <?php echo ucfirst($currentPage); ?></h1>
    <?php 
        $hour = date("H");
        if ($hour < 12){
            $greeting = "Good Morning";
        } else if ($hour < 18) {
            $greeting = "Good Afternoon";
        } else {
            $greeting = "Good Evening";
        }
    ?>
    <p><?php echo $greeting; ?>! Today is <?php echo date("l, F j, Y"); ?></p>
</body>
</html>