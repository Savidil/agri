<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search for Files</title>
    <style>
body {
    font-family: 'Roboto', Arial, sans-serif;
    line-height: 1.6;
    background-color:rgb(255, 255, 255);
    margin: 0;
    padding: 0;
}

.container {
    background-color:rgb(240, 234, 234);
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
    </style>
</head>


<body>
<?php include "navbar.php" ?>
<div class="mt-4 container gg col-12" data-aos="flip-up">
    <h2>Search by ID</h2>
    <form action="search.php" method="get">
        <label for="id">Enter ID:</label>
        <input type="text" name="id" required><br><br>
        <button class="btn btn-primary btn-sm col-1" type="submit">Search</button>
    </form>
</div>
<?php
if (isset($_GET['id'])) {
    // Connect to the database
    include "dbase.php"; 

    $id = $_GET['id'];

    // Fetch data based on the entered ID
    $stmt = $bdd->prepare("SELECT image1_paths, pdf_path FROM uploads WHERE id = ?");
    $stmt->execute([$id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        // Decode the JSON array for image1 paths
        $image1Paths = json_decode($result['image1_paths']);
        $pdfPath = $result['pdf_path'];

        echo "<br><br><center><h3>Results for ID: $id</h3></center>";


echo "<div class='container mt-4'>
        <h4 class='mb-3'>Form PDF:</h4>
        <div class='card shadow-sm p-3 text-center'>
            <a href='$pdfPath' target='_blank' class='btn btn-primary'>Open PDF in a New Page</a>
        </div>
    </div>";




        echo "<div class='container mt-4'>
                <h4 class='mb-3'>Machine Images:</h4>
                <div class='row'>";
        
        foreach ($image1Paths as $imagePath) {
            echo "<div class='col-md-4 mb-4'>
                    <div class='card shadow-sm p-3 text-center'>
                        <img src='$imagePath' class='img-fluid rounded' alt='Uploaded Image'>
                        <div class='mt-2'>
                            <a href='$imagePath' download class='btn btn-primary btn-sm'>Download</a>
                        </div>
                    </div>
                </div>";
        }

        echo "  </div>
            </div>";

    } else {
        echo "<br><br><h4><p class='text-danger text-center'>No files found for the given ID.</p><h4>";
    }
}
?>

</body>
</html>
