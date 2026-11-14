<?php require_once('../sys_dbconnection.php');
$id = $_POST['rowid'];
//echo $id;
?>
<style>
    .btcs {
        margin-left: 165px;
    }
</style>
<div class="modal-header">
    <h5 class="modal-title">Add Income Option</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
    </button>
</div>
<div class="modal-body">
    <form action="add_income?ID=<?php echo $id ?>&msg=success" method="post">
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <input type="text" class="form-control" id="OptionValue" name="OptionValue" placeholder="Enter Value (e.g. 1100000)" required>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <input type="text" class="form-control" id="OptionLabel" name="OptionLabel" placeholder="Enter Label (e.g. ₹11 Lakh)" required>
                </div>
            </div>
            <div class="col-sm-12">
                <button class="btn btn-primary btcs" type="submit" name="submit">Add</button>
            </div>
        </div>
    </form>
</div>