<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ministry of Agriculture</title>
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="DataTables/datatables.min.css">
    <link rel="stylesheet" href="DataTables/DataTables-1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="DataTables/Buttons-2.3.6/css/buttons.dataTables.min.css" />
    <link rel="stylesheet" href="DataTables/Responsive-2.3.0/css/responsive.bootstrap4.min.css">



<style>
body {
    background-color:rgb(196, 209, 228); 

}

.dt-buttons .buttons-colvis {
    background-color: #A0C4FF; 
    font-weight: bold;
    border-radius: 5px;
    padding: 8px 20px;
    color: #1E3A8A;
    transition: background-color 0.3s ease, color 0.3s ease; 
}

.dt-button-collection .dropdown-item {
    padding: 10px;
    font-size: 14px;
    color:rgb(138, 30, 30);
    transition: color 0.3s ease;
}

.dt-button-collection .dropdown-item:hover {
    color:rgb(51, 59, 136); 
    
}
.dt-buttons .buttons-colvis:hover {
    background-color:rgb(64, 108, 190);

}

.dt-button-collection .dropdown-item.active {
    color:rgb(6, 7, 12) !important; 
}

.div2{
    height: 1000;
    width: 1000;
}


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


h5 {
    font-size: 1.2rem;
    color: #333;
    margin-bottom: 10px;
    font-weight: 600;
}

label {
    font-size: 1rem;
    color: #555;
}

.heading-checkbox,
.heading-checkbox2,
.heading-checkbox3,
.heading-checkbox4 {
    margin-right: 8px;
}

input[type="checkbox"] {
    accent-color: #007bff;
}

select {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 4px;
    background-color: #fff;
    font-size: 1rem;
    color: #333;
    margin-top: 10px;
}


.row {
    display: flex;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.col-md-4,
.col-md-5,
.col-md-6 {
    flex: 1;
    padding: 10px;
}

.col-md-5 {
    flex-basis: 40%;
}

.col-md-6 {
    flex-basis: 50%;
}

.col-md-4 {
    flex-basis: 30%;
}


button {
    background-color: #007bff;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1rem;
    margin-top: 15px;
}

button:hover {
    background-color: #0056b3;
}

label:hover {
    color: #007bff;
    cursor: pointer;
}


@media (max-width: 768px) {
    .row {
        flex-direction: column;
    }
}

</style>
</head>
<body>
<?php


if (!isset($_COOKIE['loging'])) {
    header("Location: login.php");
    exit;
}

?>
<?php include "navbar.php" ?>

<div class="mt-4 container gg" data-aos="flip-up">
        <div class="row">
        <div class="col-md-6">
            <div><label><h5 class="fw-bold">නිෂ්පාදන කර්මාන්තය</h5></label><br><br>
                <label><input type="checkbox" class="heading-checkbox" value="බිම්මල් ආශ්‍රිත නිෂ්පාදන"> බිම්මල් ආශ්‍රිත නිෂ්පාදන</label><br>
                <label><input type="checkbox" class="heading-checkbox" value="කෙටි ආහාර නිෂ්පාදන">කෙටි ආහාර නිෂ්පාදන</label><br>
                <label><input type="checkbox" class="heading-checkbox" value="කිරි ආශ්‍රිත නිෂ්පාදන">කිරි ආශ්‍රිත නිෂ්පාදන</label><br>
                <label><input type="checkbox" class="heading-checkbox" value="තුනපහ ආශ්‍රිත නිෂ්පාදන">තුනපහ ආශ්‍රිත නිෂ්පාදන</label><br>
                <label><input type="checkbox" class="heading-checkbox" value="පළතුරු ආශ්‍රිත නිෂ්පාදන">පළතුරු ආශ්‍රිත නිෂ්පාදන</label><br>
                <label><input type="checkbox" class="heading-checkbox" value="පොල් ආශ්‍රිත නිෂ්පාදන">පොල් ආශ්‍රිත නිෂ්පාදන</label><br>
                <label><input type="checkbox" class="heading-checkbox" value="රසකැවිලි ආශ්‍රිත නිෂ්පාදන">රසකැවිලි ආශ්‍රිත නිෂ්පාදන</label><br>
                <label><input type="checkbox" class="heading-checkbox" value="බේකරි නිෂ්පාදන">බේකරි නිෂ්පාදන</label><br>
                <label><input type="checkbox" class="heading-checkbox" value="ධාන්‍ය ආශ්‍රිත නිෂ්පාදන">ධාන්‍ය ආශ්‍රිත නිෂ්පාදන</label><br>
                <label><input type="checkbox" class="heading-checkbox" value="විජලිත ආහාර නිෂ්පාදන">විජලිත ආහාර නිෂ්පාදන</label><br>
                <label><input type="checkbox" class="heading-checkbox" value="කුරුඳු,ගම්මිරිස්,ඉඟුරු සහ කහ ආශ්‍රිත නිෂ්පාදන">කුරුඳු,ගම්මිරිස්,ඉඟුරු සහ කහ ආශ්‍රිත නිෂ්පාදන</label>
            </div>
        </div>
        <div class="col-md-5"><label><h5 class="fw-bold">දිස්ත්‍රික්කය</h5></label><br><br>
                <label><input type="checkbox" class="heading-checkbox2" value="ගාල්ල"> ගාල්ල</label><br>
                <label><input type="checkbox" class="heading-checkbox2" value="මාතර">මාතර</label><br>
                <label><input type="checkbox" class="heading-checkbox2" value="හම්බන්තොට">හම්බන්තොට</label><br>
            </div>

        </div>
        <br><br>

        <label for="sub-select"><h5 class="fw-bold">ප්‍රාදේශීය ලේඛම් කොට්ඨාසය:</h5></label>
        <div class="row"><div class="col-2">
                    <!-- <label for="main-select">දිස්ත්‍රික්කය:</label> -->
                        <select id="main-select">
                            <option value="">- Select District -</option>
                            <option value="group1">ගාල්ල</option>
                            <option value="group2">මාතර</option>
                            <option value="group3">හම්බන්තොට</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <select id="sub-select">
                        <option value="">Select Option</option>
                        </select>
                    </div>
        </div><br><br>

        <div class="">
        <div class="row">
        <label><h5 class="fw-bold">පුහුණු අවශ්‍යතාවයන් පිළිබඳ තොරතුරු</h5></label><br><br>
            <div class="col-6">
                <label><input type="checkbox" class="heading-checkbox3" value="කිරි ආශ්‍රිත නිෂ්පාදන පුහුණු">කිරි ආශ්‍රිත නිෂ්පාදන පුහුණු</label><br>
                <label><input type="checkbox" class="heading-checkbox3" value="ඇසුරුම්කරණය හා ලේබල්කරණය සම්බන්ධ පුහුණු">ඇසුරුම්කරණය හා ලේබල්කරණය සම්බන්ධ පුහුණු</label><br>
                <label><input type="checkbox" class="heading-checkbox3" value="කිරි ආශ්‍රිත නිෂ්පාදන">කිරි ආශ්‍රිත නිෂ්පාදන</label><br>
                <label><input type="checkbox" class="heading-checkbox3" value="විජලන පුහුණු">විජලන පුහුණු</label><br>
                <label><input type="checkbox" class="heading-checkbox3" value="බෝතල් කරන ලඳ නිෂ්පාදන පුහුණු">බෝතල් කරන ලඳ නිෂ්පාදන පුහුණු</label><br>
                <label><input type="checkbox" class="heading-checkbox3" value="කෙසෙල්,දිවුල් පිටි ...නිෂ්පාදන පුහුණු">කෙසෙල්,දිවුල් පිටි ...නිෂ්පාදන පුහුණු</label><br>
                <label><input type="checkbox" class="heading-checkbox3" value="ආහාර අණපනත්, තීතිරෙගුලාසි පිළිබඳ පුහුණු">ආහාර අණපනත්, තීතිරෙගුලාසි පිළිබඳ පුහුණු</label><br>
                </div>
                <div class="col-6">
                <label><input type="checkbox" class="heading-checkbox3" value="කුළුබඩු ආශ්‍රිත නිෂ්පාදන පුහුණු">කුළුබඩු ආශ්‍රිත නිෂ්පාදන පුහුණු</label><br>
                <label><input type="checkbox" class="heading-checkbox3" value="පළතුරු ආශ්‍රිත නිෂ්පාදන පුහුණු">පළතුරු ආශ්‍රිත නිෂ්පාදන පුහුණු</label><br>
                <label><input type="checkbox" class="heading-checkbox3" value="තත්වකරණ පුහුණු">තත්වකරණ පුහුණු</label><br>
                <label><input type="checkbox" class="heading-checkbox3" value="කෙසෙල්,මයියොක්කා සහ සහල් පිටි ආශ්‍රිත ආහාර වර්ග නිෂ්පාදන පුහුණු">කෙසෙල්,මයියොක්කා සහ සහල් පිටි ආශ්‍රිත ආහාර වර්ග නිෂ්පාදන පුහුණු</label><br>
                <label><input type="checkbox" class="heading-checkbox3" value="බිම්මල් ආහ්‍රිත නිෂ්පාදන පුහුණු">බිම්මල් ආහ්‍රිත නිෂ්පාදන පුහුණු</label>
            </div>       
        </div>
        </div>
        <br><br>
        <div class="row">
        <div class="col">
            <div class="row"><label><h5 class="fw-bold">ආහාර නිශ්පාදන කර්මාන්තය සඳහා උපකරණ අවශ්‍යතා</h5></label><br><br>
            <div class="col-6">
                <label><input type="checkbox" class="heading-checkbox4" value="සියලුම ධාන්‍ය සුද්ධ කරන යන්ත්‍ර">සියලුම ධාන්‍ය සුද්ධ කරන යන්ත්‍ර</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="ධාන්‍ය ඇඹරුම් යන්ත්‍ර">ධාන්‍ය ඇඹරුම් යන්ත්‍ර</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="තුනපහ ඇඹරුම් යන්ත්‍ර">තුනපහ ඇඹරුම් යන්ත්‍ර</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="බහු කාර්ය ඇඹරුම් යන්ත්‍ර(තුනපහ,තෙත සහල් සහ වියලි ධාන්‍ය ඇඹරුම් යන්ත්‍ර)">බහු කාර්ය ඇඹරුම් යන්ත්‍ර(තුනපහ,තෙත සහල් සහ වියලි ධාන්‍ය ඇඹරුම් යන්ත්‍ර)</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="පරිප්පු අඹරන යන්ත්‍රය">පරිප්පු අඹරන යන්ත්‍රය</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="උඳු ඇඹරුම් යන්ත්‍රය">උඳු ඇඹරුම් යන්ත්‍රය</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="පිටි අනන යන්ත්‍ර">පිටි අනන යන්ත්‍ර</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="කේක් මික්ස්චර්">කේක් මික්ස්චර්</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="බයිට් නිෂ්පාදන යන්ත්‍රය">බයිට් නිෂ්පාදන යන්ත්‍රය</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="ඉඳි ආප්ප නිෂ්පාදන යන්ත්‍රය">ඉඳි ආප්ප නිෂ්පාදන යන්ත්‍රය</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="lncubators (යෝගට් මුදවන යන්ත්‍ර)">lncubators (යෝගට් මුදවන යන්ත්‍ර)</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="බිම්මල් මළු පුරවන යන්ත්‍රය">බිම්මල් මළු පුරවන යන්ත්‍රය</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="ගොරකා ඇඹරුම් යන්ත්‍රය">ගොරකා ඇඹරුම් යන්ත්‍රය</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="Pasta /Noodles නිෂ්පාදන යන්ත්‍ර">Pasta /Noodles නිෂ්පාදන යන්ත්‍ර</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="කිරි උණු කරන බොයිලේරු">කිරි උණු කරන බොයිලේරු</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="පොල්තෙල් නිෂ්පාදන යන්ත්‍රය">පොල්තෙල් නිෂ්පාදන යන්ත්‍රය</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="තල කැරලි නිෂ්පාදන යන්ත්‍රය">තල කැරලි නිෂ්පාදන යන්ත්‍රය</label><br>
                </div>
                <div class="col-6">
                <label><input type="checkbox" class="heading-checkbox4" value="වාණිජ පරිමාණ පෝරණූ">වාණිජ පරිමාණ පෝරණූ</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="බිම්මල් බොයිලේරුව">බිම්මල් බොයිලේරුව</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="කොප්පරා කැබලි කිරීමේ යන්ත්‍රය">කොප්පරා කැබලි කිරීමේ යන්ත්‍රය</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="තල සුද්ධ කිරීමේ යන්ත්‍රය">තල සුද්ධ කිරීමේ යන්ත්‍රය</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="කිරි දොවන යන්ත්‍රය">කිරි දොවන යන්ත්‍රය</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="හෑන්ඩ් සීලර්">හෑන්ඩ් සීලර්</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="බෑන්ඩ් සීලර් (N2)">බෑන්ඩ් සීලර් (N2)</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="බෑන්ඩ් සීලර්">බෑන්ඩ් සීලර්</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="යෝගට් කප් සීලර්">යෝගට් කප් සීලර්</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="Cream Separator">Cream Separator</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="ෆුට් සීලර්">ෆුට් සීලර්</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="වැකුම් සීලර්">වැකුම් සීලර්</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="බෝතල් මූඩි සීලර්">බෝතල් මූඩි සීලර්</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="Date cording machine">Date cording machine</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="Auto Clave">Auto Clave</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="Filling Machine">Filling Machine</label><br>
                <label><input type="checkbox" class="heading-checkbox4" value="පළතුරු පල්ප මැෂින්">පළතුරු පල්ප මැෂින්</label><br>


            </div>       
        </div>
        </div>
</div>
</div>

<div class="mt-4 container gg col-12"> 
    <h2></h2>
    <form action="upload.php" method="post" enctype="multipart/form-data">
        
        <label for="id">ID:</label>
        <input type="text" name="id" required><br><br>

        <label for="image1">Machine Image:</label>
        <input type="file" name="image1[]" multiple accept="image/*"><br><br>

        
        <label for="image2">Form PDF:</label>
        <input type="file" name="image2" accept="application/pdf"><br><br>

        <button type="submit" name="submit">Upload</button>
    </form>
</div>

<?php
include "head.php";
include "dbase.php";

$strl = "SELECT * FROM formdata ORDER BY ID";
$rsl = $bdd->query($strl) or die('Error');
?>
<div class=" py-5">
    <table class="table table-striped table-bordered text-center text-aline-top"  id="ex3">
        <thead class="table-warning align-top">
            <tr>
                <th scope="col">ACTION</th>
                <th scope="col">ID</th>
                <th scope="col">නිෂ්පාදන කර්මාන්තය</th>
                <th scope="col">දැනට පවතින කර්මාන්තයක්ද යන වග</th>
                <th scope="col">අයදුම්කරුගේ සම්පූර්ණ නම </th>
                <th scope="col">ලිපිනය</th>
                <th scope="col">ජාතික හැදුනුම්පත් අංකය</th>
                <th scope="col">දුරකතන අංකය </th>
                <th scope="col">whatsapp අංකය</th>
                <th scope="col">දිස්ත්‍රික්කය</th>
                <th scope="col">ප්‍රාදේශීය ලේකම් කොට්ඨාසය</th>
                <th scope="col">ග්‍රාම නිලධාරී කොට්ඨාසය</th>
                <th scope="col">දැනට සිදුකරන නිශ්පාදන වර්ගය</th>
                <th scope="col">කර්මාන්තය/ ව්‍යාපාරය ආරම්භ කළ දිනය</th>
                <th scope="col">ව්‍යාපාර නාම ලියාපදිංචි අංකය</th>
                <th scope="col">ව්‍යාපාර නාම ලියාපදිංචි ප්‍රා.ලේ කොට්ඨාසය</th>
                <th scope="col">වෙනත් පිළිගත් ආයතනයක ලියාපදිංචි නම් එම ආයතනය හා ලි.ප. අංකය</th>
                <th scope="col">ව්‍යාපාරයේ මාසික ආදායම</th>
                <th scope="col">ලබා ඇති පුහුණුව</th>
                <th scope="col">සේවකයින් ගණන</th>
                <th scope="col">ඔබට සේවය අවශ්‍ය අංශය/ ක්ෂේත්‍රය</th>
                <th scope="col">ආවශ්‍ය සේවාවේ ස්වභාවය</th>
                <th scope="col">ඔබ මින් පෙර දකුණු පළාත් සභාවේ/ රජය මඟින් යම් ආධර මුදලක් / පුහුණුවක් හෝ සේවාවක් ලබා ගෙන තිබේද ?</th>
                <th scope="col">පුහුණු අවශ්‍යතාවයන් පිළිබඳ තොරතුරු</th>
                <th scope="col">ආහාර නිෂ්පාදන කර්මාන්තය සඳහා උපකරණ අවශ්‍යතා (50% ප්‍රතිලාභීදායකත්වය මත)</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row1 = $rsl->fetch()) { ?>
                <tr>
                    <td>
                        
                        <button class="btn btn-danger btn-sm col-12" id=<?php echo $row1[0] ?> onclick="deletest(this.id)">DELETE</button>
                    </td>
                    <td><?php echo $row1[0] ?></td>
                    <td><?php echo $row1[1] ?></td>
                    <td><?php echo $row1[2] ?></td>
                    <td><?php echo $row1[3] ?></td>
                    <td><?php echo $row1[4] ?></td>
                    <td><?php echo $row1[5] ?></td>
                    <td><?php echo $row1[6] ?></td>
                    <td><?php echo $row1[7] ?></td>
                    <td><?php echo $row1[8] ?></td>
                    <td><?php echo $row1[9] ?></td>
                    <td><?php echo $row1[10] ?></td>
                    <td><?php echo $row1[11] ?></td>
                    <td><?php echo $row1[12] ?></td>
                    <td><?php echo $row1[13] ?></td>
                    <td><?php echo $row1[14] ?></td>
                    <td><?php echo $row1[15] ?></td>
                    <td><?php echo $row1[16] ?></td>
                    <td><?php echo $row1[17] ?></td>
                    <td><?php echo $row1[18] ?></td>
                    <td><?php echo $row1[19] ?></td>
                    <td><?php echo $row1[20] ?></td>
                    <td><?php echo $row1[21] ?></td>
                    <td><?php echo $row1[22] ?></td>
                    <td><?php echo $row1[23] ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <div id="data"></div>
</div>

<script type='text/javascript' src='jquery.min.js'></script>
<script type='text/javascript'>
$(document).ready(function () {
    var table = $('#ex3').DataTable({
        dom: 'Bfrtip',
        order: [],
        pageLength: 100,
        buttons: [
            {
                extend: 'print',
                text: 'Print',
                exportOptions: {
                    columns: ':not(:first-child)' // Excludes the first column
                }
            },
            {
                extend: 'excel',
                text: 'Excel',
                exportOptions: {
                    columns: ':not(:first-child)' // Excludes the first column
                }
            },
            {
                extend: 'colvis',
                text: 'Columns Visibility',
            }
        ],
        responsive: true,
});



        
    $('#search-2').on('keyup', function () {
        table.column(9).search(this.value).draw();
    });

    // $('#search-description').on('keyup', function () {
    //     table.column(2).search(this.value).draw();
    // });

    
    $('.heading-checkbox').on('change', function () {
    var selectedHeadings = [];
    
    $('.heading-checkbox:checked').each(function () {
        selectedHeadings.push($(this).val());
    });
    var headingSearch = selectedHeadings.join('|');
    table.column(2).search(headingSearch, true, false).draw();
});

$('.heading-checkbox3').on('change', function () {
    var selectedHeadings = [];
    
    $('.heading-checkbox3:checked').each(function () {
        selectedHeadings.push($(this).val());
    });
    var headingSearch = selectedHeadings.join('|');
    table.column(23).search(headingSearch, true, false).draw();
});

$('.heading-checkbox4').on('change', function () {
    var selectedHeadings = [];
    
    $('.heading-checkbox4:checked').each(function () {
        selectedHeadings.push($(this).val());
    });
    var headingSearch = selectedHeadings.join('|');
    table.column(24).search(headingSearch, true, false).draw();
});


    $('.heading-checkbox2').on('change', function () {
    var selectedHeadings = [];
    $('.heading-checkbox2:checked').each(function () {
        selectedHeadings.push($(this).val());
    });
    var headingSearch = selectedHeadings.join('|');
    table.column(9).search(headingSearch, true, false).draw();
});
});
</script>



<script>

    const cascadingOptions = {
        group1: ["ප්‍රාදේශීය ලේකම් කොට්ඨාසය ගාල්ල කඩවත්සතර", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය බෝපෙ පෝද්දල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය අක්මීමන","ප්‍රාදේශීය ලේකම් කොට්ඨාසය හබරාදූව","ප්‍රාදේශීය ලේකම් කොට්ඨාසය හික්කඩුව","ප්‍රාදේශීය ලේකම් කොට්ඨාසය බද්දේගම","ප්‍රාදේශීය ලේකම් කොට්ඨාසය බලපිටිය","ප්‍රාදේශීය ලේකම් කොට්ඨාසය බෙන්තොට","ප්‍රාදේශීය ලේකම් කොට්ඨාසය ඉමදූව","ප්‍රාදේශීය ලේකම් කොට්ඨාසය ඇල්පිටිය","ප්‍රාදේශීය ලේකම් කොට්ඨාසය කරන්දෙණිය","ප්‍රාදේශීය ලේකම් කොට්ඨාසය අම්බලන්ගොඩ","ප්‍රාදේශීය ලේකම් කොට්ඨාසය නාගොඩ","ප්‍රාදේශීය ලේකම් කොට්ඨාසය නියාගම","ප්‍රාදේශීය ලේකම් කොට්ඨාසය නෙළුව","ප්‍රාදේශීය ලේකම් කොට්ඨාසය ගෝනපිනුවල","ප්‍රාදේශීය ලේකම් කොට්ඨාසය තවලම","ප්‍රාදේශීය ලේකම් කොට්ඨාසය යක්කලමුල්ල","ප්‍රාදේශීය ලේකම් කොට්ඨාසය වැලිවිටිය-දිවිතුර","ප්‍රාදේශීය ලේකම් කොට්ඨාසය වඳුරඹ","ප්‍රාදේශීය ලේකම් කොට්ඨාසය මාදම්පාගම","ප්‍රාදේශීය ලේකම් කොට්ඨාසය රත්ගම"],
        group2: ["ප්‍රාදේශීය ලේකම් කොට්ඨාසය මාතර", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය තිහගොඩ", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය මාලිම්බඩ", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය මුලටියන", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය හක්මණ", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය කඹුරුපිටිය", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය කිරින්ද පුහුල්වැල්ල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය වැලිපිටිය", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය වැලිගම", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය අකුරැස්ස", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය පිටබැද්දර", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය කොටපොල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය දෙවිනුවර", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය දික්වැල්ල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය අතුරලිය", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය පස්ගොඩ"],
        group3: ["ප්‍රාදේශීය ලේකම් කොට්ඨාසය අගුණුකොලපැලැස්ස", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය ඕකෙවෙල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය අම්බලන්තොට", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය වලස්මුල්ල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය තංගල්ල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය බෙලිඅත්ත", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය තිස්සමහාරාමය", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය හම්බන්තොට", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය සූරියවැව", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය වීරකැටිය","ප්‍රාදේශීය ලේකම් කොට්ඨාසය ලුණුගම්වෙහෙර","ප්‍රාදේශීය ලේකම් කොට්ඨාසය කටුවන"],
    };

    const mainSelect = document.getElementById("main-select");
    const subSelect = document.getElementById("sub-select");


    mainSelect.addEventListener("change", () => {
        const selectedGroup = mainSelect.value;


        subSelect.innerHTML = '<option value="">Select Option  </option>';


        if (selectedGroup && cascadingOptions[selectedGroup]) {
            cascadingOptions[selectedGroup].forEach((option) => {
                const optElement = document.createElement("option");
                optElement.value = option;
                optElement.textContent = option;
                subSelect.appendChild(optElement);
            });
        }
    });


    subSelect.addEventListener("change", () => {
        const selectedOption = subSelect.value;
        if ($.fn.DataTable.isDataTable("#ex3")) {
            const table = $("#ex3").DataTable();
            table.column(10).search(selectedOption).draw(); 
        }
    });
</script>


<script type='text/javascript'>
function deletest(ID) {
    if (confirm("Are you sure you want to delete this record?")) {
        $.ajax({
            type: 'POST',
            url: 'deletest.php',
            data: { pvals: ID },
            success: function (response) {
                alert(response.trim());
                location.reload();
            },
            error: function (xhr, status, error) {
                console.error("Error: " + error);
                alert("An error occurred while deleting the record.");
            }
        });
    }
}
</script>


</body>
<?php include "foot.php"; ?>
</html>
