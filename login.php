<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login to System</title>
    <script src="jquery.min.js"></script>
    <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css">
    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>
    <link href="aos-master/dist/aos.css" rel="stylesheet">
    <script src="aos-master/dist/aos.js"></script>
    <style>


body{
    background-image: url("img/1234.jpg");
    background-attachment: fixed;
    background-repeat: no-repeat;
    background-size: cover;
    width: 100%;
    height: 100%;
    position: absolute;
    

}






.success-circle {
    font-weight: bold;
    display: inline-block;
    color: #007bff; 
    animation: rollColorChange 3s infinite alternate;
}


@keyframes rollColorChange {
    0% {
        color: #007bff;
    }
    50% {
        color: #003366; 
    }
    100% {
        color: #007bff; 
    }
}


.success-circle {
    transition: color 0.5s ease;
}


.display-4 {
    font-size: 3rem;
    font-weight: 700;
}

    </style>
    <?php  include 'dbase.php'; ?>
</head>

<body class="py-5"> 
<div class="py-5">
<div class="container col-12 py-5">
            <div class="row align-items-center g-lg-5 py-3">
            <div class="">
        <h1 class="display-4 fw-bold lh-1 text-body-emphasis mb-3 animated-text"><center><span class="success-circle">Ministry of Agriculture </span></center>
            </div>
        </div>
        <div class="col-md-10 mx-auto col-lg-5">
        <form class="p-4 p-md-5 border rounded-3 bg-body-tertiary" id="loginform" method="POST" action="loginsave.php" >
            <div class="form-floating mb-3">
            <input type="text" class="form-control" id="uname" name="uname" placeholder="User Name">
            <label for="floatingInput">User Name</label>
            </div>
            <div class="form-floating mb-3">
            <input type="password" class="form-control" id="password" placeholder="Password">
            <label for="floatingPassword">Password</label>
            </div>
            <div class="checkbox mb-3">
            <label>
                <input type="checkbox" value="remember-me"> Remember me
            </label>
            </div>
            <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-100 mt-4">LOGIN</button>
                        </div>
                    </div>
            <hr class="my-4">
            <small class="text-body-secondary">By clicking sing up, you agree to the terms of use.</small>
            <div id="formdata" class="text-danger"></div>
        </form>
        </div>
    
    </div>
</div>
<script type='text/javascript'>
    $(document).ready(function () {
        $("#loginform").submit(function (e) {
            e.preventDefault(); 
            var vals = $(':input').map(function () { return $(this).val(); }).get();

            $.ajax({
                type: 'POST',
                data: { vals: vals },
                url: 'loginsave.php',
                success: function (response) {
                    $('#formdata').html(response);
                    // alert("login successful");
                },
                error: function () {
                    alert("An error occurred. Please try again.");
                }
            });
        });
    });
</script>
</body>
<script>
AOS.init();
</script>                           
</html>
