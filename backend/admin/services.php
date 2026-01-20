<?php require'header.php'; 

    if(isset($_GET['ided']))
    {
        $id = base64_decode($_GET['ided']);
        $status = $_GET['status'];
        $delete = mysqli_query($conn,"UPDATE service SET status = '$status' WHERE id = '$id' ");
        if($delete)
        {
           ?>
            <script>
                window.location.assign('services.php');
            </script>
            <?php 
        }
        else
        {
            ?>
            <script>
                alert('Error!!! Please Try Again.');
                window.location.assign('services.php');
            </script>
            <?php
        }
    }

?>

<main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="mb-2 page-title" style="display:inline !important;">service List (Approved)</h2>
              <a href="addservice.php" class="btn btn-primary ml-3" style="float:right;" type="button">Add more +</a>
              <!-- <a href="addbulk.php" class="btn btn-primary ml-3" style="float:right;" type="button">Add Bulk service </a> -->
               <div class="row my-4">
                <!-- Small table -->
                <div class="col-md-12">
                  <div class="card shadow">
                    <div class="card-body">
                      <!-- table -->
                      

                      <table class="table datatables" id="dataTable-1">
                        <thead>
                          <tr>
                             
                            <th>Sr. No.</th>
                            <th>Image</th>
                            <th>Name</th>
                            <!-- <th>Sub-Category2</th> -->
                            <th>Category</th>
                            <th>Date</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $i=1;
                                $selectservice = mysqli_query($conn,"SELECT * FROM service WHERE status = '1' ");
                                while($fetchservice = mysqli_fetch_array($selectservice))
                                { 
                                    $selectsubcat2 = mysqli_query($conn,"SELECT * FROM subcategory2 WHERE id = '".$fetchservice['subcategory2']."' ");
                                    $fetchsubcat2 = mysqli_fetch_array($selectsubcat2);
                                    
                                    $selectsubcat = mysqli_query($conn,"SELECT * FROM subcategory WHERE id = '".$fetchservice['subcategory']."' ");
                                    $fetchsubcat = mysqli_fetch_array($selectsubcat);
                                     $selectcat = mysqli_query($conn,"SELECT * FROM category WHERE id = '".$fetchservice['category']."' ");
                                    $fetchcat = mysqli_fetch_array($selectcat);
                                    ?>
                          <tr>
                           
                            <td><?php echo $i; ?></td>
                            <td>
                                <?php 
                                    $image = explode(",",$fetchservice['image']);
                                    foreach($image as $img)
                                    { 
                                ?>
                                <img src="image/<?php echo $img; ?>" width="80px">
                                
                                <?php break; } ?>
                            </td>
                            <td><?php echo $fetchservice['name']; ?></td>
                            <td><?php echo $fetchcat['name']; ?></td>
                            <td><?php echo $fetchservice['date']; ?></td>
                            <td>
                                <a class="btn btn-info" href="editservice.php?ided=<?php echo base64_encode($fetchservice['id']); ?>">Edit</a>
                                <a class="btn btn-danger" href="services.php?ided=<?php echo base64_encode($fetchservice['id']); ?>&status=2">Delete</a>
                            </td>
                             
                          </tr>
                          <?php $i++; } ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div> <!-- simple table -->
              </div> <!-- end section -->
            </div> <!-- .col-12 -->
          </div> <!-- .row -->
        </div> 
        
        
<?php require'footer.php'; ?>