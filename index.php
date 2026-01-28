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
</head>
<style>

fieldset {
    border: 1px solid #ccc;
    padding: 20px;
    border-radius: 8px; 
    background-color:rgb(240, 234, 234);
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.form1 {
    border: 1px solid #ccc;
    padding: 20px;
    border-radius: 8px;
    background-color:rgb(240, 234, 234);
}
.form {
    border: 1px solid #ccc;
    padding: 20px;
    border-radius: 8px;
    background-color:rgb(234, 237, 240);
}
.head {
    border: 4px solid rgb(153, 151, 196);
    padding: 20px;
    border-radius: 8px;
    background-color:rgb(184, 182, 212);
}

.form-check {
    display: flex;
    align-items: center;
}


.form-check-label {
    font-size: 14px;
    color: #333;
}


.form-group {
    margin-top: 20px;
    grid-column: span 3;
}

#other {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
}


.form-check-input {
    margin-right: 10px;
    transform: scale(1.2);
}
.animated-header {
    font-size: 1.5em;
    font-weight: bold;
    animation: colorChange 5s linear infinite;
}


@keyframes colorChange {
    0% {
        color: #1E90FF; 
    }
    25% {
        color: #00BFFF; 
    }
    50% {
        color: #4682B4; 
    }
    75% {
        color: #5F9EA0; 
    }
    100% {
        color: #1E90FF;
    }
}

</style>

<body class="">
<?php
if (!isset($_COOKIE['loging'])) {
    header("Location: login.php");
    exit;
}
?>




<?php include "navbar.php" ?>
<div class="container py-5">
<div class="">
    <center>
        <h4 class="animated-header">
            දකුණු පළාතේ ආහාර නිෂ්පාදන කර්මාන්තයෙහි /ව්‍යාපරයන්හි නියත ව්‍යාවසායකයන්ගේ යන්ත්‍රෝපකරණ / පුහුණු අවශ්‍යතාවයන් ලාබා ගැනීම සඳහා ඉල්ලුම් කිරීමේ ආකෘති පත්‍රය
        </h4>
    </center>
</div>
<br><br>

        <form method="POST" id="formid">
        <label for=""><h5 class="fw-bold">නිෂ්පාදන කර්මාන්තය</h5></label><br>
        <fieldset class="form1" data-aos="flip-up">
        
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="industry[]" value="බිම්මල් ආශ්‍රිත නිෂ්පාදන" id="industry1">
        <label class="form-check-label" for="industry1">බිම්මල් ආශ්‍රිත නිෂ්පාදන</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="industry[]" value="කෙටි ආහාර නිෂ්පාදන" id="industry2">
        <label class="form-check-label" for="industry2">කෙටි ආහාර නිෂ්පාදන</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="industry[]" value="කිරි ආශ්‍රිත නිෂ්පාදන" id="industry3">
        <label class="form-check-label" for="industry3">කිරි ආශ්‍රිත නිෂ්පාදන</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="industry[]" value="තුනපහ ආශ්‍රිත නිෂ්පාදන" id="industry4">
        <label class="form-check-label" for="industry4">තුනපහ ආශ්‍රිත නිෂ්පාදන</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="industry[]" value="පළතුරු ආශ්‍රිත නිෂ්පාදන" id="industry5">
        <label class="form-check-label" for="industry5">පළතුරු ආශ්‍රිත නිෂ්පාදන</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="industry[]" value="පොල් ආශ්‍රිත නිෂ්පාදන" id="industry6">
        <label class="form-check-label" for="industry6">පොල් ආශ්‍රිත නිෂ්පාදන</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="industry[]" value="රසකැවිලි ආශ්‍රිත නිෂ්පාදන" id="industry7">
        <label class="form-check-label" for="industry7">රසකැවිලි ආශ්‍රිත නිෂ්පාදන</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="industry[]" value="බේකරි නිෂ්පාදන" id="industry8">
        <label class="form-check-label" for="industry8">බේකරි නිෂ්පාදන</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="industry[]" value="ධාන්‍ය ආශ්‍රිත නිෂ්පාදන" id="industry9">
        <label class="form-check-label" for="industry9">ධාන්‍ය ආශ්‍රිත නිෂ්පාදන</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="industry[]" value="විජලිත ආහාර නිෂ්පාදන" id="industry10">
        <label class="form-check-label" for="industry10">විජලිත ආහාර නිෂ්පාදන</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="industry[]" value="කුරුඳු,ගම්මිරිස්,ඉඟුරු සහ කහ ආශ්‍රිත නිෂ්පාදන" id="industry11">
        <label class="form-check-label" for="industry11">කුරුඳු,ගම්මිරිස්,ඉඟුරු සහ කහ ආශ්‍රිත නිෂ්පාදන</label>
    </div>
    <div class="form-group">
        <label for="other">වෙනත්</label>
        <input type="text" name="industry[]" class="form-control" id="other" placeholder="Enter other industry">
    </div>
</fieldset><br>
<label for=""><h5 class="fw-bold">දැනට පවතින කර්මාන්තයක්ද නව කර්මාන්තයක්ද යන වග</h5></label>
<fieldset class="form1" data-aos="fade-right">
<div class="form-group">
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="radio1" value="දැනට පවතින" id="currentIndustry"required >
        <label class="form-check-label" for="currentIndustry">දැනට පවතින</label>
    </div>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="radio1" value="නව" id="newIndustry" >
        <label class="form-check-label" for="newIndustry">නව</label>
    </div>
</div>
</fieldset><br>
<div class="form" data-aos="fade-left">
<div class="form-group" >
    <label for="name">අයදුම්කරුගේ සම්පූර්ණ නම</label>
    <input type="text" class="form-control" id="name" name="name" required>
</div>

<div class="form-group">
    <label for="address">ලිපිනය</label>
    <input type="text" class="form-control" id="address" name="address" required>
</div>

<div class="row">

    <div class="col-md-4">
    <div class="form-group">
        <label for="nic">ජාතික හැදුනුම්පත් අංකය</label>
        <input type="text" class="form-control" id="nic" name="nic" required>
    </div>
    </div>
    <div class="col-md-4">
    <div class="form-group">
        <label for="tell">දුරකතන අංකය</label>
        <input type="text" class="form-control" id="tell" name="tell" required>
    </div>
    </div>
    <div class="col-md-4">
    <div class="form-group">
        <label for="whatsapp">WHATSAPP අංකය</label>
        <input type="text" class="form-control" id="whatsapp" name="whatsapp" required>
    </div>
    </div>
</div>
<div class="row">
<div class="col-md-4">
<div class="form-group">
    <label for="district">දිස්ත්‍රික්කය</label>
    <select class="form-control" id="district" name="district" required>
                            <option value="">- Select District -</option>
                            <option value="ගාල්ල">ගාල්ල</option>
                            <option value="මාතර">මාතර</option>
                            <option value="හම්බන්තොට">හම්බන්තොට</option>
                        </select>
    <!-- <input type="text" class="form-control" id="district" name="district" > -->
</div>
</div>
</div></br>



<div class="row">
<label for="dsd">ප්‍රාදේශීය ලේකම් කොට්ඨාසය</label>
    <div class="form-group col-md-4 test-center">
    <select id="firstSelect" class="form-control" onchange="updateSecondSelect()" required>
        <option value="">Select</option>
        <option value="group1">ගාල්ල</option>
        <option value="group2">මාතර</option>
        <option value="group3">හම්බන්තොට</option>
    </select>
</div>
<div class="form-group col-md-6">
    <select id="dsd" class="form-control" name="dsd">
        <option value="">Select Option</option>
    </select>
</div>
<br><br>

<div class="form-group col-md-6">
    <label for="vod">ග්‍රාම නිලධාරී කොට්ඨාසය</label>
    <input type="text" class="form-control" id="vod" name="vod" required>
</div><br>
</div>
<div class="form-group">
    <label for="item">දැනට සිදුකරන නිෂ්පාදන වර්ගය</label>
    <input type="text" class="form-control" id="item" name="item" >
</div>
<div class="row">
<div class="col-md-4">
    <div class="form-group">
        <label for="doi">කර්මාන්තය/ ව්‍යාපාරය ආරම්භ කළ දිනය</label>
        <input type="date" class="form-control" id="doi" name="doi" required>
    </div>
    </div>
    <div class="col-md-4">
    <div class="form-group">
        <label for="regno">ව්‍යාපාර නාම ලියාපදිංචි අංකය</label>
        <input type="text" class="form-control" id="regno" name="regno" >
    </div>
    </div>
</div><br>
<label for="prale">ව්‍යාපාර නාම ලියාපදිංචි ප්‍රා.ලේ කොට්ඨාසය</label>
<div class="form-group row">
    
    <!-- <input type="text" class="form-control" id="prale" name="prale" > -->
    <div class="form-group col-4 test-center">
    <select id="firstSelect1" class="form-control" onchange="updateSecondSelect1()" required>
        <option value="">Select</option>
        <option value="group1">ගාල්ල</option>
        <option value="group2">මාතර</option>
        <option value="group3">හම්බන්තොට</option>
    </select>
</div>
<div class="form-group col-6">
    <select id="prale" class="form-control" name="prale">
        <option value="">Select Option</option>
    </select>
</div>
</div>

<div class="form-group">
    <label for="lipa">වෙනත් පිළිගත් ආයතනයක ලියාපදිංචි නම් එම ආයතනය හා ලි.ප අංකය</label>
    <input type="text" class="form-control" id="lipa" name="lipa" >
</div>

<div class="form-group col-md-4">
    <label for="income">ව්‍යාපාරයේ මාසික ආදායම</label>
    <input type="number" step="5000" class="form-control" id="income" name="income" required>
</div>

<div class="form-group">
    <label for="comments">ලබා ඇති පුහුණුව</label>
    <input type="text" class="form-control" id="comments" name="comments" placeholder="Write something here..." >
</div>

<div class="row">

    <div class="col-md-4">
    <div class="form-group">
        <label for="employees">සේවකයින් ගණන</label>
        <input type="number" class="form-control" id="employees" name="employees" >
    </div>
    </div>
    <div class="col-md-8">
    <div class="form-group">
        <label for="unit">ඔබට සේවය අවශ්‍ය අංශය/ ක්ෂේත්‍රය</label>
        <input type="text" class="form-control" id="unit" name="unit" placeholder="උදා - කෘෂිකර්ම/වෙළෙඳ/කර්මාන්ත/ආහාර සැපයුම්" >
    </div>
    </div>
</div>
</div>

<br><br>

<label for=""><h5 class="fw-bold">අවශ්‍ය සේවාවේ ස්වභාවය</h5></label><br>
<fieldset class="form1" data-aos="fade-right">

    <div class="form-check">
        <label class="form-check-label">50% මූල්‍ය සහනාධාර
            <input type="checkbox" class="form-check-input" name="Service[]" value="50% මූල්‍ය සහනාධාර">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">පුහුණු / වැඩසටහන්
            <input type="checkbox" class="form-check-input" name="Service[]" value="පුහුණු/වැඩසටහන්">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">උපකරණාධාර
            <input type="checkbox" class="form-check-input" name="Service[]" value="උපකරණාධාර">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">තාක්ෂණික සහාය
            <input type="checkbox" class="form-check-input" name="Service[]" value="තාක්ෂණික සහාය">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">ණය පහසුකම්
            <input type="checkbox" class="form-check-input" name="Service[]" value="ණය පහසුකම්">
        </label>
    </div>

    <div class="form-group">
        <label for="other">වෙනත්</label>
        <input type="text" class="form-control" name="Service[]" id="other">
    </div>
</fieldset>
<br>

<div class="form" data-aos="fade-left">
<div class="form-group">
    <label for="donation">ඔබ මින් පෙර දකුණු පළාත් සභාවේ/ රජය මඟින් යම් ආධර මුදලක් / පුහුණුවක් හෝ සේවාවක් ලබා ගෙන තිබේද ?</label>
    <input type="text" class="form-control" id="donation" name="donation" placeholder="අනිවාර්යයෙන්ම සඳහන් කරන්න" >
</div></div><br><br>

<label for=""><h5 class="fw-bold">පුහුණු අවශ්‍යතාවයන් පිළිබඳ තොරතුරු</h5></label><br>
<fieldset class="form1" data-aos="fade-right">

    <div class="form-check">
        <label class="form-check-label">කිරි ආශ්‍රිත නිෂ්පාදන පුහුණු
            <input type="checkbox" class="form-check-input" name="details[]" value="කිරි ආශ්‍රිත නිෂ්පාදන පුහුණු">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">ඇසුරුම්කරණය හා ලේබල්කරණය සම්බන්ධ පුහුණු
            <input type="checkbox" class="form-check-input" name="details[]" value="ඇසුරුම්කරණය හා ලේබල්කරණය සම්බන්ධ පුහුණු">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">විජලන පුහුණු
            <input type="checkbox" class="form-check-input" name="details[]" value="විජලන පුහුණු">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">බෝතල් කරන ලඳ නිෂ්පාදන පුහුණු
            <input type="checkbox" class="form-check-input" name="details[]" value="බෝතල් කරන ලඳ නිෂ්පාදන පුහුණු">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">කෙසෙල්,දිවුල් පිටි ...නිෂ්පාදන පුහුණු
            <input type="checkbox" class="form-check-input" name="details[]" value="කෙසෙල්,දිවුල් පිටි ...නිෂ්පාදන පුහුණු">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">ආහාර අණපනත්, තීතිරෙගුලාසි පිළිබඳ පුහුණු
            <input type="checkbox" class="form-check-input" name="details[]" value="ආහාර අණපනත්, තීතිරෙගුලාසි පිළිබඳ පුහුණු">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">කුළුබඩු ආශ්‍රිත නිෂ්පාදන පුහුණු
            <input type="checkbox" class="form-check-input" name="details[]" value="කුළුබඩු ආශ්‍රිත නිෂ්පාදන පුහුණු">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">පළතුරු ආශ්‍රිත නිෂ්පාදන පුහුණු
            <input type="checkbox" class="form-check-input" name="details[]" value="පළතුරු ආශ්‍රිත නිෂ්පාදන පුහුණු">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">තත්වකරණ පුහුණු
            <input type="checkbox" class="form-check-input" name="details[]" value="තත්වකරණ පුහුණු">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">කෙසෙල්,මයියොක්කා සහ සහල් පිටි ආශ්‍රිත ආහාර වර්ග නිෂ්පාදන පුහුණු
            <input type="checkbox" class="form-check-input" name="details[]" value="කෙසෙල්,මයියොක්කා සහ සහල් පිටි ආශ්‍රිත ආහාර වර්ග නිෂ්පාදන පුහුණු">
        </label>
    </div>
    <div class="form-check">
        <label class="form-check-label">බිම්මල් ආහ්‍රිත නිෂ්පාදන පුහුණු
            <input type="checkbox" class="form-check-input" name="details[]" value="බිම්මල් ආහ්‍රිත නිෂ්පාදන පුහුණු">
        </label>
    </div>

    <div class="form-group">
        <label for="other">වෙනත්</label>
        <input type="text" class="form-control" name="details[]" placeholder="වෙනත් පුහුණු අවශ්‍යතා සඳහන් කරන්න">
    </div>
</fieldset>
<br>
<label for=""><h5 class="fw-bold">ආහාර නිෂ්පාදන කර්මාන්තය සඳහා උපකරණ අවශ්‍යතා (50% ප්‍රතිලාභීදායකත්වය මත)</h5></label><br>
<fieldset class="form1" data-aos="fade-left" >
<div class="form-group">
<div class="row">
    <div class="col-4 py-2">
        <label><input type="radio" name="group" value="සියලුම ධාන්‍ය සුද්ධ කරන යන්ත්‍ර" class="radio-input form-check-input">සියලුම ධාන්‍ය සුද්ධ කරන යන්ත්‍ර</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="ධාන්‍ය ඇඹරුම් යන්ත්‍ර" class="radio-input form-check-input">ධාන්‍ය ඇඹරුම් යන්ත්‍ර</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="තුනපහ ඇඹරුම් යන්ත්‍ර" class="radio-input form-check-input">තුනපහ ඇඹරුම් යන්ත්‍ර</label>
    </div>
</div>

<div class="row">
    <div class="col-4 py-2">
        <label><input type="radio" name="group" value="බහු කාර්ය ඇඹරුම් යන්ත්‍ර(තුනපහ,තෙත සහල් සහ වියලි ධාන්‍ය ඇඹරුම් යන්ත්‍ර)" class="radio-input form-check-input"> බහු කාර්ය ඇඹරුම් යන්ත්‍ර(තුනපහ,තෙත සහල් සහ වියලි ධාන්‍ය ඇඹරුම් යන්ත්‍ර)</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="පරිප්පු අඹරන යන්ත්‍රය" class="radio-input form-check-input">පරිප්පු අඹරන යන්ත්‍රය</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="උඳු ඇඹරුම් යන්ත්‍රය" class="radio-input form-check-input">උඳු ඇඹරුම් යන්ත්‍රය</label>
    </div>
</div>

<div class="row">
    <div class="col-4 py-2">
        <label><input type="radio" name="group" value="පිටි අනන යන්ත්‍ර" class="radio-input form-check-input">පිටි අනන යන්ත්‍ර</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="කේක් මික්ස්චර්" class="radio-input form-check-input">කේක් මික්ස්චර්</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="බයිට් නිෂ්පාදන යන්ත්‍රය" class="radio-input form-check-input">බයිට් නිෂ්පාදන යන්ත්‍රය</label>
    </div>
</div>

<div class="row">
    <div class="col-4 py-2">
        <label><input type="radio" name="group" value="ඉඳි ආප්ප නිෂ්පාදන යන්ත්‍රය" class="radio-input form-check-input">ඉඳි ආප්ප නිෂ්පාදන යන්ත්‍රය්‍</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="lncubators (යෝගට් මුදවන යන්ත්‍ර)" class="radio-input form-check-input">lncubators (යෝගට් මුදවන යන්ත්‍ර)</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="බිම්මල් මළු පුරවන යන්ත්‍රය" class="radio-input form-check-input">බිම්මල් මළු පුරවන යන්ත්‍රය</label>
    </div>
</div>

<div class="row">
    <div class="col-4 py-2">
        <label><input type="radio" name="group" value="ගොරකා ඇඹරුම් යන්ත්‍රය" class="radio-input form-check-input">ගොරකා ඇඹරුම් යන්ත්‍රය</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="Pasta /Noodles නිෂ්පාදන යන්ත්‍ර" class="radio-input form-check-input">Pasta /Noodles නිෂ්පාදන යන්ත්‍ර </label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="කිරි උණු කරන බොයිලේරු" class="radio-input form-check-input">කිරි උණු කරන බොයිලේරු</label>
    </div>
</div>

<div class="row">
    <div class="col-4 py-2">
        <label><input type="radio" name="group" value="පොල්තෙල් නිෂ්පාදන යන්ත්‍රය" class="radio-input form-check-input">පොල්තෙල් නිෂ්පාදන යන්ත්‍රය</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="තල කැරලි නිෂ්පාදන යන්ත්‍රය" class="radio-input form-check-input">තල කැරලි නිෂ්පාදන යන්ත්‍රය</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="වාණිජ පරිමාණ පෝරණූ" class="radio-input form-check-input">වාණිජ පරිමාණ පෝරණූ</label>
    </div>
</div>

<div class="row">
    <div class="col-4 py-2">
        <label><input type="radio" name="group" value="බිම්මල් බොයිලේරුව" class="radio-input form-check-input">බිම්මල් බොයිලේරුව</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="කොප්පරා කැබලි කිරීමේ යන්ත්‍රය" class="radio-input form-check-input">කොප්පරා කැබලි කිරීමේ යන්ත්‍රය</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="තල සුද්ධ කිරීමේ යන්ත්‍රය" class="radio-input form-check-input">තල සුද්ධ කිරීමේ යන්ත්‍රය</label>
    </div>
</div>

<div class="row">
    <div class="col-4 py-2">
        <label><input type="radio" name="group" value="කිරි දොවන යන්ත්‍රය" class="radio-input form-check-input">කිරි දොවන යන්ත්‍රය</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="හෑන්ඩ් සීලර්" class="radio-input form-check-input">හෑන්ඩ් සීලර්</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="බෑන්ඩ් සීලර් (N2)" class="radio-input form-check-input">බෑන්ඩ් සීලර් (N2)</label>
    </div>
</div>

<div class="row">

<div class="col-4 py-2">
<label><input type="radio" name="group" value="බෑන්ඩ් සීලර්" class="radio-input form-check-input">බෑන්ඩ් සීලර්</label>
    </div>
    <div class="col-4 py-2">
        <label><input type="radio" name="group" value="යෝගට් කප් සීලර්" class="radio-input form-check-input">යෝගට් කප් සීලර්</label>
    </div>

    <div class="col-4 py-2">
<label><input type="radio" name="group" value="Cream Separator" class="radio-input form-check-input">Cream Separator</label>
    </div>
</div>

<div class="row">
    <div class="col-4 py-2">
        <label><input type="radio" name="group" value="ෆුට් සීලර්" class="radio-input form-check-input">ෆුට් සීලර්</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="වැකුම් සීලර්" class="radio-input form-check-input">වැකුම් සීලර්</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="බෝතල් මූඩි සීලර්" class="radio-input form-check-input">බෝතල් මූඩි සීලර්</label>
    </div>
</div>

<div class="row">
    <div class="col-4 py-2">
        <label><input type="radio" name="group" value="Date cording machine" class="radio-input form-check-input">Date cording machine</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="Auto Clave" class="radio-input form-check-input">Auto Clave</label>
    </div>
    <div class="col-4 py-2">
<label><input type="radio" name="group" value="Filling Machine" class="radio-input form-check-input">Filling Machine</label>
    </div>
</div>

<div class="row">
    <div class="col-4 py-2">
        <label><input type="radio" name="group" value="පළතුරු පල්ප මැෂින්" class="radio-input form-check-input">පළතුරු පල්ප මැෂින්</label>
    </div>

</div>
<div class="row">
<div class="col-4 py-5">
<label><input type="radio" name="group" value="වෙනත්" class="radio-input form-check-input"> වෙනත්</label><br><br>
</div>
</div>
</div>



<div class="mb-3">
    <input type="text" id="input1" class="form-control input-text" placeholder="යන්ත්‍රය">
</div>

<div class="mb-3">
    <input type="text" id="input2" class="form-control input-text "placeholder="අවශ්‍ය යන්ත්‍රයේ වර්ගය">
</div>
<div class="mb-3">
    <input type="text" id="input3" class="form-control input-text" placeholder="මාදිලිය">
</div>
<div class="mb-3">
    <input type="text" id="input4" class="form-control input-text" placeholder="ධාරිතාවය">
</div>
<div class="mb-3 ">
    <input type="text" id="input5" class="form-control input-text" placeholder="මිලදී ගතයුතු ආයතනය">
</div>
</fieldset></br>


            <button type="submit" class="btn btn-primary col-3 py-3" id="submit-btn">submit</button>
        </form>
        <div id="data"></div>
    </div>

<?php include "foot.php"; ?>
</body>

<script type='text/javascript' src='jquery.min.js'></script>
<script type='text/javascript'>
$(document).ready(function () {
    
    $('.radio-input').on('change', function () {
        var selectedValue = $('input[name="group"]:checked').val();
        $('#input1').val(selectedValue + ': ');
    });

    
    $('#input1').on('input', function () {
        var text = $(this).val();
        var updatedText = text.trim();  
        if (updatedText.includes(':')) {
            
            var parts = updatedText.split(':');
            $('#input1').val(parts[0] + ': ' + parts[1].trim());
        } else {
            $('#input1').val(updatedText + ': ');
        }
    });


    $("#formid").submit(function (event) {
        event.preventDefault(); 
        submitFormData();
        location.reload();
        alert ("Data submitted successfully!")
    });

    function submitFormData() {
        var selectedGroups = [];
        var selectedGroups1 = [];
        var selectedGroups2 = [];
        var combinedData = [];


        $("input[name='industry[]']:checked").each(function () {
            selectedGroups.push($(this).val());
        });

        $("input[name='Service[]']:checked").each(function () {
            selectedGroups1.push($(this).val());
        });

        $("input[name='details[]']:checked").each(function () {
            selectedGroups2.push($(this).val());
        });


        var otherInputIndustry = $("input[name='industry[]'][type='text']").val().trim();
        if (otherInputIndustry !== "") {
            selectedGroups.push(otherInputIndustry);
        }

        var otherInputService = $("input[name='Service[]'][type='text']").val().trim();
        if (otherInputService !== "") {
            selectedGroups1.push(otherInputService);
        }

        var otherInputDetails = $("input[name='details[]'][type='text']").val().trim();
        if (otherInputDetails !== "") {
            selectedGroups2.push(otherInputDetails);
        }


        $('.input-text').each(function () {
            combinedData.push($(this).val());
        });

        var combinedString = combinedData.join(', ');

        var radio1 = $("input[name='radio1']:checked").val();

        $.ajax({
            type: 'POST',
            url: 'savest.php',
            data: { 
                industry: selectedGroups,
                radio1: radio1,
                name: $("#name").val(),
                address: $("#address").val(),
                nic: $("#nic").val(),
                tell: $("#tell").val(),
                whatsapp: $("#whatsapp").val(),
                district: $("#district").val(),
                dsd: $("#dsd").val(),
                vod: $("#vod").val(),
                item: $("#item").val(),
                doi: $("#doi").val(),
                regno: $("#regno").val(),
                prale: $("#prale").val(),
                lipa: $("#lipa").val(),
                income: $("#income").val(),
                comments: $("#comments").val(),
                employees: $("#employees").val(),
                unit: $("#unit").val(),
                Service: selectedGroups1,
                donation: $("#donation").val(),
                details: selectedGroups2,
                combinedString: combinedString,
            },
            success: function (response) {
                $("#data").html(response);
            }
        });
    }
});

</script>
<script>
        function updateSecondSelect() {
            const firstSelect = document.getElementById("firstSelect");
            const secondSelect = document.getElementById("dsd");


            secondSelect.innerHTML = '<option value="">Select Option</option>';


            const options = {
                group1: ["ප්‍රාදේශීය ලේකම් කොට්ඨාසය ගාල්ල කඩවත්සතර", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය බෝපෙ පෝද්දල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය අක්මීමන","ප්‍රාදේශීය ලේකම් කොට්ඨාසය හබරාදූව","ප්‍රාදේශීය ලේකම් කොට්ඨාසය හික්කඩුව","ප්‍රාදේශීය ලේකම් කොට්ඨාසය බද්දේගම","ප්‍රාදේශීය ලේකම් කොට්ඨාසය බලපිටිය","ප්‍රාදේශීය ලේකම් කොට්ඨාසය බෙන්තොට","ප්‍රාදේශීය ලේකම් කොට්ඨාසය ඉමදූව","ප්‍රාදේශීය ලේකම් කොට්ඨාසය ඇල්පිටිය","ප්‍රාදේශීය ලේකම් කොට්ඨාසය කරන්දෙණිය","ප්‍රාදේශීය ලේකම් කොට්ඨාසය අම්බලන්ගොඩ","ප්‍රාදේශීය ලේකම් කොට්ඨාසය නාගොඩ","ප්‍රාදේශීය ලේකම් කොට්ඨාසය නියාගම","ප්‍රාදේශීය ලේකම් කොට්ඨාසය නෙළුව","ප්‍රාදේශීය ලේකම් කොට්ඨාසය ගෝනපිනුවල","ප්‍රාදේශීය ලේකම් කොට්ඨාසය තවලම","ප්‍රාදේශීය ලේකම් කොට්ඨාසය යක්කලමුල්ල","ප්‍රාදේශීය ලේකම් කොට්ඨාසය වැලිවිටිය-දිවිතුර","ප්‍රාදේශීය ලේකම් කොට්ඨාසය වඳුරඹ","ප්‍රාදේශීය ලේකම් කොට්ඨාසය මාදම්පාගම","ප්‍රාදේශීය ලේකම් කොට්ඨාසය රත්ගම"],
                group2: ["ප්‍රාදේශීය ලේකම් කොට්ඨාසය මාතර", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය තිහගොඩ", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය මාලිම්බඩ", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය මුලටියන", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය හක්මණ", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය කඹුරුපිටිය", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය කිරින්ද පුහුල්වැල්ල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය වැලිපිටිය", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය වැලිගම", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය අකුරැස්ස", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය පිටබැද්දර", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය කොටපොල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය දෙවිනුවර", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය දික්වැල්ල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය අතුරලිය", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය පස්ගොඩ"],
                group3: ["ප්‍රාදේශීය ලේකම් කොට්ඨාසය අගුණුකොලපැලැස්ස", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය ඕකෙවෙල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය අම්බලන්තොට", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය වලස්මුල්ල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය තංගල්ල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය බෙලිඅත්ත", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය තිස්සමහාරාමය", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය හම්බන්තොට", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය සූරියවැව", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය වීරකැටිය","ප්‍රාදේශීය ලේකම් කොට්ඨාසය ලුණුගම්වෙහෙර","ප්‍රාදේශීය ලේකම් කොට්ඨාසය කටුවන"]
            };


            const selectedValue = firstSelect.value;

            if (options[selectedValue]) {
                options[selectedValue].forEach(option => {
                    const newOption = document.createElement("option");
                    newOption.value = option.toLowerCase();
                    newOption.textContent = option;
                    secondSelect.appendChild(newOption);
                });
            }
        }
    </script>
    <script>
        function updateSecondSelect1() {
            const firstSelect1 = document.getElementById("firstSelect1");
            const secondSelect1 = document.getElementById("prale");


            secondSelect1.innerHTML = '<option value="">Select Option</option>';


            const options = {
                group1: ["ප්‍රාදේශීය ලේකම් කොට්ඨාසය ගාල්ල කඩවත්සතර", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය බෝපෙ පෝද්දල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය අක්මීමන","ප්‍රාදේශීය ලේකම් කොට්ඨාසය හබරාදූව","ප්‍රාදේශීය ලේකම් කොට්ඨාසය හික්කඩුව","ප්‍රාදේශීය ලේකම් කොට්ඨාසය බද්දේගම","ප්‍රාදේශීය ලේකම් කොට්ඨාසය බලපිටිය","ප්‍රාදේශීය ලේකම් කොට්ඨාසය බෙන්තොට","ප්‍රාදේශීය ලේකම් කොට්ඨාසය ඉමදූව","ප්‍රාදේශීය ලේකම් කොට්ඨාසය ඇල්පිටිය","ප්‍රාදේශීය ලේකම් කොට්ඨාසය කරන්දෙණිය","ප්‍රාදේශීය ලේකම් කොට්ඨාසය අම්බලන්ගොඩ","ප්‍රාදේශීය ලේකම් කොට්ඨාසය නාගොඩ","ප්‍රාදේශීය ලේකම් කොට්ඨාසය නියාගම","ප්‍රාදේශීය ලේකම් කොට්ඨාසය නෙළුව","ප්‍රාදේශීය ලේකම් කොට්ඨාසය ගෝනපිනුවල","ප්‍රාදේශීය ලේකම් කොට්ඨාසය තවලම","ප්‍රාදේශීය ලේකම් කොට්ඨාසය යක්කලමුල්ල","ප්‍රාදේශීය ලේකම් කොට්ඨාසය වැලිවිටිය-දිවිතුර","ප්‍රාදේශීය ලේකම් කොට්ඨාසය වඳුරඹ","ප්‍රාදේශීය ලේකම් කොට්ඨාසය මාදම්පාගම","ප්‍රාදේශීය ලේකම් කොට්ඨාසය රත්ගම"],
                group2: ["ප්‍රාදේශීය ලේකම් කොට්ඨාසය මාතර", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය තිහගොඩ", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය මාලිම්බඩ", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය මුලටියන", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය හක්මණ", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය කඹුරුපිටිය", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය කිරින්ද පුහුල්වැල්ල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය වැලිපිටිය", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය වැලිගම", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය අකුරැස්ස", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය පිටබැද්දර", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය කොටපොල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය දෙවිනුවර", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය දික්වැල්ල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය අතුරලිය", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය පස්ගොඩ"],
                group3: ["ප්‍රාදේශීය ලේකම් කොට්ඨාසය අගුණුකොලපැලැස්ස", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය ඕකෙවෙල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය අම්බලන්තොට", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය වලස්මුල්ල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය තංගල්ල", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය බෙලිඅත්ත", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය තිස්සමහාරාමය", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය හම්බන්තොට", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය සූරියවැව", "ප්‍රාදේශීය ලේකම් කොට්ඨාසය වීරකැටිය","ප්‍රාදේශීය ලේකම් කොට්ඨාසය ලුණුගම්වෙහෙර","ප්‍රාදේශීය ලේකම් කොට්ඨාසය කටුවන"]
            };


            const selectedValue = firstSelect1.value;

            if (options[selectedValue]) {
                options[selectedValue].forEach(option => {
                    const newOption = document.createElement("option");
                    newOption.value = option.toLowerCase();
                    newOption.textContent = option;
                    secondSelect1.appendChild(newOption);
                });
            }
        }
    </script>
</html>