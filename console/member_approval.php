<?php require_once('../sys_dbconnection.php');
include('protect.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Member Approval</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <link rel="shortcut icon" href="http://localhost/SVR/css3/assets/shivraj-logo.png" type="image/x-icon">

    <link rel="stylesheet" href="assets/css/plugins/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/fonts/feather.css">
    <link rel="stylesheet" href="assets/fonts/fontawesome.css">
    <link rel="stylesheet" href="assets/fonts/material.css">

    <link rel="stylesheet" href="assets/css/style.css" id="main-style-link">
    <link rel="stylesheet" href="assets/css/layout-horizontal.css" id="main-style-link">
    <link rel="stylesheet" href="assets/css/customizer.css">
    <link rel="stylesheet" href="assets/css/popup.css">
    <style>
        .row {
            --bs-gutter-x: -0.5rem;
        }
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>

<body class="pc-horizontal">
    <div class="">
        <div class="loader-bg">
            <div class="loader-track">
                <div class="loader-fill"></div>
            </div>
        </div>

        <?php include('topheader.php'); ?>
        <?php include('header.php'); ?>
        <?php include('notification.php'); ?>

        <!-- [ Main Content ] start -->
        <div class="pc-container">
            <div class="pcoded-content">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Member Approval (Pending Profiles)</h5>
                            </div>
                            <div class="card-body">
                                <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success') { ?>
                                    <div class="alert alert-success">Profile Approved Successfully!!</div>
                                <?php } ?>
                                <?php if (isset($_GET['msg']) && $_GET['msg'] == 'banned') { ?>
                                    <div class="alert alert-danger">This profile is Banned / Deactivated and cannot be approved.</div>
                                <?php } ?>
                                <div class="table-responsive">
                                    <table id="report-table" class="table table-bordered table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th>PROFILE ID</th>
                                                <th>NAME</th>
                                                <th>GENDER</th>
                                                <th>MOBILE NO.</th>
                                                <th>REG. DATE</th>
                                                <th width="180px">ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $pending = mysqli_query($con, "SELECT * FROM register WHERE auto_approve='0' AND Status NOT IN ('Banned','InActive') ORDER BY ID DESC");
                                            if (mysqli_num_rows($pending)) {
                                                while ($row = mysqli_fetch_assoc($pending)) {
                                            ?>
                                                    <tr>
                                                        <td><a href="profile_view?ID=<?php echo $row['MatriID']; ?>"><?php echo $row['MatriID']; ?></a></td>
                                                        <td><?php echo $row['Name']; ?></td>
                                                        <td><?php echo $row['Gender']; ?></td>
                                                        <td><?php echo $row['Mobile']; ?></td>
                                                        <td><?php echo $row['Regdate']; ?></td>
                                                        <td align="center">
                                                            <a href="profile_view?ID=<?php echo $row['MatriID']; ?>" class="btn btn-info btn-sm">View</a>
                                                            <a href="approve_member?ID=<?php echo $row['MatriID']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Approve this profile?');">Approve</a>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            } else { ?>
                                                <tr><td colspan="6" align="center">No pending profiles. All members are approved.</td></tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include('footer.php'); ?>

        <script src="assets/js/vendor-all.min.js"></script>
        <script src="assets/js/plugins/bootstrap.min.js"></script>
        <script src="assets/js/plugins/feather.min.js"></script>
        <script src="assets/js/pcoded.min.js"></script>
        <script src="assets/js/plugins/jquery.dataTables.min.js"></script>
        <script src="assets/js/plugins/dataTables.bootstrap4.min.js"></script>
        <script>
            $('#report-table').DataTable();
        </script>
        <?php include('footersection.php'); ?>
</body>

</html>