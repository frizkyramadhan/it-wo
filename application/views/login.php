<!DOCTYPE html>
<html>

<head>
    <title>Login IT Work Order - PT. Arkananta Apta Pratista</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Core CSS - Include with every page -->
    <link href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/font-awesome/css/font-awesome.css" rel="stylesheet">

    <!-- SB Admin CSS - Include with every page -->
    <link href="<?php echo base_url(); ?>assets/css/sb-admin.css" rel="stylesheet">
    <style>
        .title {
            text-align: center;
            font-family: verdana;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-md-offset-4">
                <div class="login-panel panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title"></h3>
                        <div align="center">
                            <img src="<?php echo base_url(); ?>assets/images/logo1.png" width="250" height="60">
                        </div>

                    </div>
                    <div class="panel-body">
                        <div class="title"><strong>
                                ARKANANTA IT WORK ORDER
                                <br>
                                INFORMATION SYSTEM</strong>
                        </div>
                        <br>
                        <form action="<?= site_url('auth/process') ?>" method="post">

                            <?php
                            $message = $this->session->flashdata('message');
                            echo $message == '' ? '' : '<p id="message">' . $message . '</p>';
                            ?>
                            <fieldset>
                                <div class="form-group">
                                    <input class="form-control" placeholder="NIK" type="text" name="nik" size="20" value="<?php echo set_value('nik'); ?>" />
                                </div>
                                <div class="form-group">
                                    <input class="form-control" placeholder="Password" type="password" name="password" size="20" value="<?php echo set_value('password'); ?>" />
                                </div>
                                <input name="login" class="btn btn-lg btn-success btn-block" type="submit" value="Login">
                                <br>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>