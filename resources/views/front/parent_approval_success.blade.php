<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Parent Apporval Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}">
    <style>
        body {
            background-position: center;
            background-image: url({{ asset('assets/images/bg_img.jpg') }});
            background-size: cover;
            background-repeat: no-repeat;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .text-primary {
            color: #19297C !important;
        }
        .btn-primary {
            background: #19297C !important;
            border-color: #19297C !important;
        }
    </style>
</head>
  <body>
    <!-- <h1>Hello, world!</h1> -->
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card mt-4 card-bg-fill">
                        <div class="card-body p-4" style="border: 0.5px solid #F7BFB4; border-radius: 5px;">
                            <!--<div class="text-center mt-2">-->
                            <!--    <img src="{{ asset('assets/images/black-logo.svg') }}" class="mb-4" alt="" height="120">-->
                            <!--    <h5 class="text-primary">Welcome to Luqia</h5>-->
                            <!--    <p class="text-muted">Successfully approved profile.</p>-->
                            <!--</div>-->
                            <!--<div class="p-0 mt-0">-->
                            <!--    Thanks for your response. Account has been successfully registered on our platform. We appreciate your support in creating a safe and respectful environment for all users.-->
                            <!--</div>-->
                            
                            
                            <div class="text-center mt-2">
                                <img src="{{ asset('assets/images/black-logo.svg') }}" class="mb-4" alt="" height="120">
                                <h2 class="text-primary">Success !</h2>
                                <p class="text-muted mb-0">This profile has already been reviewed and approved. No further action is needed.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>