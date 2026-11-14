<?php require_once('../sys_dbconnection.php');  
$id = $_POST['rowid'];
$sqldata=mysqli_query($con,"select * from annual_income_options where id='$id'");
$rowdata=mysqli_fetch_array($sqldata);?>
<style>
 .btcs
 {
         margin-left: 165px;
 }
 </style>

 
<div class="modal-header">
    <h5 class="modal-title">Edit Income Option</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
    </button>
</div>
<div class="modal-body">
    <form action="add_income?ID=<?php echo $id?>&msg=edit" method="post">
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <input type="text" class="form-control" id="OptionValue" name="OptionValue" value="<?php echo $rowdata['option_value']; ?>" placeholder="Enter Value (e.g. 1100000)" required>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <input type="text" class="form-control" id="OptionLabel" name="OptionLabel" value="<?php echo $rowdata['option_label']; ?>" placeholder="Enter Label (e.g. ₹11 Lakh)" required>
                </div>
            </div>
            <div class="col-sm-12">
                <button class="btn btn-primary btcs" type="submit" name="Update">Update</button>
            </div>
        </div>
    </form>
</div>