<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $title; ?> - PT. Arkananta Apta Pratista</title>

    <link href="<?php echo base_url(); ?>assets/datepicker/css/ui-lightness/jquery-ui-1.10.4.custom.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/timepicker/jquery.timepicker.min.css" rel="stylesheet">

    <link href="<?php echo base_url(); ?>assets/css/jquery-ui.css" rel="stylesheet">

    <!-- Core CSS - Include with every page -->
    <link href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/font-awesome/css/font-awesome.css" rel="stylesheet">

    <!-- Page-Level Plugin CSS - Tables -->
    <link href="<?php echo base_url(); ?>assets/css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet">

    <!-- SB Admin CSS - Include with every page -->
    <link href="<?php echo base_url(); ?>assets/css/sb-admin.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/css/sb-admin-2.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/css/plugins/timeline/timeline.css" rel="stylesheet">

    <!-- Core Scripts - Include with every page -->
    <script src="<?php echo base_url(); ?>assets/js/jquery-1.10.2.js"></script>

    <!-- SB Admin Scripts - Include with every page -->
    <script src="<?php echo base_url(); ?>assets/js/sb-admin.js"></script>

    <!--Core Scripts - Include with every page -->
    <script src="<?php echo base_url(); ?>assets/js/jquery-ui.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/plugins/metisMenu/jquery.metisMenu.js"></script>

    <!--Page-Level Plugin Scripts - Tables -->
    <script src="<?php echo base_url(); ?>assets/js/plugins/dataTables/jquery.dataTables.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/plugins/dataTables/dataTables.bootstrap.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/canvasjs.min.js" type="text/javascript"></script>

    <!-- <script src="https://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script> -->

    <!-- <script src="<?php echo base_url(); ?>assets/datepicker/js/jquery-ui-1.10.4.custom.js"></script>
    <script>
        $(document).ready(function() {
            $('#start_date').datepicker({
                dateFormat: "yy-mm-dd",
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#finish_date').datepicker({
                dateFormat: "yy-mm-dd",
            });
        });
    </script>
    <script src="<?php echo base_url(); ?>assets/timepicker/jquery.timepicker.min.js" type="text/javascript"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#start_time').timepicker({
                timeFormat: 'HH:mm',
                minTime: '06:00',
                maxTime: '18:00',
                interval: 15 // 15 minutes
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#finish_time').timepicker({
                timeFormat: 'HH:mm',
                minTime: '06:00',
                maxTime: '18:00',
                interval: 15 // 15 minutes
            });
        });
    </script> -->

    <style>
        div.string {
            white-space: nowrap;
            width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            border: 0px solid #000000;
        }

        div.string-title {
            white-space: nowrap;
            width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            border: 0px solid #000000;
        }
    </style>

    <script>
        // tooltip demo
        $('.tooltip-demo').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        })

        // popover demo
        $("[data-toggle=popover]")
            .popover()
    </script>

</head>

<body>