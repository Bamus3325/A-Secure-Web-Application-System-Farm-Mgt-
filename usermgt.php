<?php
include('includes/checklogin.php');
check_login();
if(isset($_POST['save']))
{
  $user_type=$_POST['user_type'];
  $username=$_POST['username'];
  $fname=$_POST['fname'];
  $lname=$_POST['lname'];
  $phone=$_POST['phone'];
  $email=$_POST['email'];
  $password=$_POST['password'];
  $image=$_FILES["productimage"]["name"];


  move_uploaded_file($_FILES["productimage"]["tmp_name"],"assets/img/profileimages/".$_FILES["productimage"]["name"]);
  $sql="insert into tbladmin(UserName,FirstName,LastName,MobileNumber,Email,Password,Photo,user_type)values(:username,:fname,:lname,:phone,:email,:password,:image,:user_type)";
  $query=$dbh->prepare($sql);
  $query->bindParam(':username',$username,PDO::PARAM_STR);
  $query->bindParam(':fname',$fname,PDO::PARAM_STR);
  $query->bindParam(':lname',$lname,PDO::PARAM_STR);
  $query->bindParam(':phone',$phone,PDO::PARAM_STR);
  $query->bindParam(':email',$email,PDO::PARAM_STR);
  $query->bindParam(':password',$password,PDO::PARAM_STR);
  $query->bindParam(':image',$image,PDO::PARAM_STR);
  $query->bindParam(':user_type',$user_type,PDO::PARAM_STR);
  
  $query->execute();
  $LastInsertId=$dbh->lastInsertId();
  if ($LastInsertId>0) 
  {
    echo '<script>alert("Registered successfully")</script>';
    // echo "<script>window.location.href ='product.php'</script>";
  }
  else
  {
    echo '<script>alert("Something Went Wrong. Please try again")</script>';
  }
}
if(isset($_GET['del'])){    
  $cmpid=$_GET['del'];
  $query=mysqli_query($con,"delete from tbladmin where ID='$cmpid'");
  echo "<script>alert('User record deleted.');</script>";   
  // echo "<script>window.location.href='product.php'</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<?php @include("includes/head.php");?>

<body>
    <div class="container-scroller">

        <?php @include("includes/header.php");?>

        <div class="container-fluid page-body-wrapper">


            <div class="main-panel">
                <!--  Author Name: Nikhil Bhalerao From India 
 for any PHP, Codeignitor, Laravel OR Python work contact me at +919423979339 OR ndbhalerao91@gmail.com  
 Visit website : www.nikhilbhalerao.com -->
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-lg-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="modal-header">
                                    <h5 class="modal-title" style="float: left;">Register User</h5>
                                </div>
                                <div class="col-md-12 mt-4">
                                    <form class="forms-sample" method="post" enctype="multipart/form-data"
                                        class="form-horizontal">
                                        <div class="row ">
                                            <div class="form-group col-md-6 ">
                                                <label for="exampleInputPassword1">User Type</label>
                                                <select name="user_type" class="form-control" required>
                                                    <option value="">Select Category</option>
                                                    <option value="0">Admin </option>
                                                    <option value="1">Staff </option>

                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="exampleInputName1">Username </label>
                                                <input type="text" name="username" class="form-control"
                                                    id="product" placeholder="Enter Username" required>
                                            </div>
                                        </div>
                                        <div class="row ">
                                            <div class="form-group col-md-6">
                                                <label for="exampleInputName1">Firstname</label>
                                                <input type="text" name="fname" placeholder="Enter Firstname"
                                                    class="form-control" id="price" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="exampleInputName1">Lastname</label>
                                                <input type="text" name="lname" placeholder="Enter Lastname"
                                                    class="form-control" id="price" required>
                                            </div>

                                        </div>
                                        <div class="row ">
                                            <div class="form-group col-md-6">
                                                <label for="exampleInputName1">Phone</label>
                                                <input type="number" name="phone"  placeholder="Enter Phone"
                                                    class="form-control" id="price" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="exampleInputName1">Email</label>
                                                <input type="text" name="email" placeholder="Enter Email"
                                                    class="form-control" id="price" required>
                                            </div>

                                        </div>


                                        <div class="row ">
                                            <div class="form-group col-md-6">
                                                <label for="exampleInputName1">Password</label>
                                                <input type="password" name="password"
                                                    class="form-control" id="price" required>
                                            </div>
                                            <div class="form-group col-md-6 ">
                                                <label class="col-sm-12 pl-0 pr-0 ">Attach Product Photo</label>
                                                <div class="col-sm-12 pl-0 pr-0">
                                                    <input type="file" name="productimage"  required>
                                                    <div class="input-group ">
                                                        <input type="text" class="form-control file-upload-info"
                                                            disabled placeholder="Upload Image">
                                                        <span class="input-group-append">
                                                            <button class="file-upload-browse btn btn-primary" style=""
                                                                type="button">Upload</button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <button type="submit" style="float: left;" name="save"
                                            class="btn btn-primary  mr-2 mb-4">Save</button>

                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 grid-margin stretch-card">
                            <div class="card">

                                <div id="editData4" class="modal fade">
                                    <div class="modal-dialog modal-md">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Product details</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body" id="info_update4">
                                                <?php @include("edit_product.php");?>
                                            </div>
                                            <div class="modal-footer ">
                                                <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">Cancel</button>
                                            </div>

                                        </div>

                                    </div>

                                </div>


                                <div id="editData5" class="modal fade">
                                    <div class="modal-dialog modal-md">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">View product details</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body" id="info_update5">
                                                <?php @include("view_product.php");?>
                                            </div>
                                            <div class="modal-footer ">
                                                <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">Cancel</button>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="table-responsive p-3">
                                    <table class="table align-items-center table-flush table-hover table-bordered"
                                        id="dataTableHover">
                                        <thead>
                                            <tr>
                                                <th class="text-center">No</th>
                                                <th>Full Name</th>
                                                <th class="text-center"> Email</th>
                                                <th class="text-center"> Phone Number</th>
                                                <th class="text-center">Reistration Date</th>
                                                <th class=" Text-center" style="width: 15%;">Action</th>
                                            </tr>
                                        </thead>
                                        <!--  Author Name: Nikhil Bhalerao From India 
 for any PHP, Codeignitor, Laravel OR Python work contact me at +919423979339 OR ndbhalerao91@gmail.com  
 Visit website : www.nikhilbhalerao.com -->
                                        <tbody>
                                            <?php
                        // $query=mysqli_query($con,"select distinct InvoiceNumber,CustomerName,CustomerContactNo,PaymentMode,InvoiceGenDate  from tblorders  where InvoiceNumber='$inid'");

                    $sql="SELECT * from tbladmin ";
                    $query = $dbh -> prepare($sql);
                    $query->execute();
                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                    $cnt=1;
                    if($query->rowCount() > 0)
                    {
                      foreach($results as $row)
                      { 
                        ?>
                                            <tr>
                                                <td class="text-center"><?php echo htmlentities($cnt);?></td>
                                                <td>
                                                    <img src="assets/img/profileimages/<?php  echo $row->Photo;?>"
                                                        class="mr-2" alt="image"><a href="#" class=" edit_data5"
                                                        id="<?php echo  ($row->id); ?>"><?php  echo htmlentities($row->FirstName).' '.htmlentities($row->LastName);?></a>
                                                </td>
                                                <td class="text-center"><?php  echo htmlentities($row->Email);?>
                                                </td>
                                                <td class="text-center">
                                                    <?php  echo htmlentities($row->MobileNumber);?></td>
                                                <td class="text-center">
                                                    <?php  echo htmlentities(date("d-m-Y", strtotime($row->AdminRegDate)));?>
                                                </td>
                                                <td class=" text-center p-0">
                                                  <!-- <a href="#"
                                                        class=" edit_data4 rounded-circle btn btn-info "
                                                        id="<?php echo  ($row->id); ?>" title="click to edit"><i
                                                            class="mdi mdi-pencil-box-outline"
                                                            aria-hidden="true"></i></a> -->
                                                    <!-- <a href="#" class=" edit_data5 rounded-circle btn btn-secondary "
                                                        id="<?php echo  ($row->id); ?>" title="click to view">&nbsp;<i
                                                            class="mdi mdi-eye" aria-hidden="true"></i></a> -->
                                                    <a href="usermgt.php?del=<?php echo ($row->ID);?>"
                                                        data-toggle="tooltip" data-original-title="Delete"
                                                        class="rounded-circle btn btn-danger"
                                                        onclick="return confirm('Do you really want to delete?');"> <i
                                                            class="mdi mdi-delete"></i> </a>
                                                </td>
                                            </tr>
                                            <?php 
                        $cnt=$cnt+1;
                      }
                    } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <?php @include("includes/footer.php");?>
                <!--  Author Name: Nikhil Bhalerao From India 
 for any PHP, Codeignitor, Laravel OR Python work contact me at +919423979339 OR ndbhalerao91@gmail.com  
 Visit website : www.nikhilbhalerao.com -->

            </div>

        </div>

    </div>

    <?php @include("includes/foot.php");?>

    <script type="text/javascript">
    $(document).ready(function() {
        $(document).on('click', '.edit_data4', function() {
            var edit_id4 = $(this).attr('id');
            $.ajax({
                url: "edit_product.php",
                type: "post",
                data: {
                    edit_id4: edit_id4
                },
                success: function(data) {
                    $("#info_update4").html(data);
                    $("#editData4").modal('show');
                }
            });
        });
    });
    </script>
    <script type="text/javascript">
    $(document).ready(function() {
        $(document).on('click', '.edit_data5', function() {
            var edit_id5 = $(this).attr('id');
            $.ajax({
                url: "view_product.php",
                type: "post",
                data: {
                    edit_id5: edit_id5
                },
                success: function(data) {
                    $("#info_update5").html(data);
                    $("#editData5").modal('show');
                }
            });
        });
    });
    </script>

</body>

</html>