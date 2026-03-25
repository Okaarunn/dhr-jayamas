<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-DHR</title> <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo base_url('assets/dist/css/adminlte.min.css'); ?>">
    <style>
        /* Force remove any overlay on login page */
        .modal-backdrop,
        .preloader,
        .loading-overlay {
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
        }

        body {
            overflow: auto !important;
            padding-right: 0 !important;
        }

        body::before,
        body::after {
            display: none !important;
        }
    </style>
</head>

<body>

    <body style="background-color: #d7d7d7;" data-layout="fluid" data-sidebar-position="left" data-sidebar-layout="default">
        <main class="d-flex w-100 h-100">
            <div class="container d-flex flex-column">
                <div class="row vh-100">
                    <div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
                        <div class="d-table-cell align-middle">
                            <div class="card" style="border-radius:30px">
                                <div class="card-body">
                                    <div class="m-sm-4">
                                        <div class="text-center">
                                            <h3><strong>E-DHR</strong></h3>
                                            <p style="font-size:18px"><strong>PT. JAYAMAS MEDICA INDUSTRY</strong></p>
                                        </div>
                                        <form action="<?= base_url() ?>index.php/login/login" method="POST" class="form-validate" novalidate="novalidate">
                                            <div class="mb-3">
                                                <input class="form-control form-control-lg" type="text" name="username" placeholder="Username">
                                            </div>
                                            <div class="mb-3">
                                                <input class="form-control form-control-lg" type="password" name="password" placeholder="Password">
                                            </div>
                                            <?php if (isset($error)) { ?>
                                                <span style="padding:0px;color:red">
                                                    <p style="font-size:16px"><strong><?= $error ?></strong></p>
                                                </span>
                                            <?php } ?>
                                            <div class="text-center mt-3">
                                                <button type="submit" class="btn btn-lg btn-primary">Sign in</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </main>
    </body>

</html>