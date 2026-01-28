<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Navbar</title>
    <!-- Bootstrap CSS -->
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar {
            background: linear-gradient(20deg, #2c3e50, #3498db);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand img {
            height: 50px;
            margin-right: 10px;
            border-radius: 8px;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8);
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: white;
        }

        .lol {
            color:rgb(219, 52, 52);            
            border-radius: 40px;
            background-color: #3498db;
            padding: 12px 150px;
            transition: background-color 0.3s ease;
            
        }

        .btn-custom:hover {
            background-color: rgba(57, 150, 176, 0.4);
        }
    </style>
        <link href="aos-master/dist/aos.css" rel="stylesheet">
        <script src="aos-master/dist/aos.js"></script>
</head>
<body>
<?php
include "dbase.php";
$str2 = "SELECT * FROM pages WHERE ulevel LIKE('%1%')";
$rs2 = $bdd->query($str2) or die("Error on $str2");
?>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="img/pngwing.com.png" alt="Logo">
            <span class="text-uppercase fw-bold text-white">Ministry of Agriculture</span>
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse fw-bold lol" data-aos="fade-left" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php
                if ($rs2) {
                    while ($row2 = $rs2->fetch()) {
                        if ($row2['heading'] === 'SING OUT') {
                            echo '<li class="nav-item"><a class="btn" href="' . htmlspecialchars($row2['filename']) . '">' . htmlspecialchars($row2['heading']) . '</a></li>';
                        } else {
                            echo '<li class="nav-item"><a class="nav-link" href="' . htmlspecialchars($row2['filename']) . '">' . htmlspecialchars($row2['heading']) . '</a></li>';
                        }
                    }
                } else {
                    echo '<li class="nav-item btn-info">No data found.</li>';
                }
                ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Bootstrap JS -->
<link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
</body>
<script>
AOS.init();
</script> 
</html>
