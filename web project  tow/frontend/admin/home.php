<?php 
session_start();
require_once("header.php");
require_once('../../classes.php');
$user = unserialize($_SESSION["user"]);
$all_users = $user->get_all_users();

?>



<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
          <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
          </div>
          <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-1">
            <svg class="bi" aria-hidden="true"><use xlink:href="#calendar3"/></svg>
            This week
          </button>
        </div>
      </div>

      <canvas class="my-4 w-100" id="myChart" width="900" height="380"></canvas>

      <h2>all users</h2>
      <div class="table-responsive small">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">name</th>
              <th scope="col">email</th>
              <th scope="col">role</th>
              <th scope="col">phone</th>
              <th scope="col">action</th>
            </tr>
          </thead>
          <tbody>
            </tbody>
         



<tr>
           
<?php 
foreach ($all_users as $user) {
?>
  <tr>
    <td><?php echo $user["id"]; ?></td>
    <td><?php echo $user["name"]; ?></td>
    <td><?php echo $user["email"]; ?></td>
    <td><?php echo $user["role"]; ?></td>
    <td><?php echo $user["phone"]; ?></td>
    <td>
      <form action="user_actions.php" method="post" class="d-inline">
    <input type="hidden" name="action" value="ban">
    <input type="hidden" name="user_id" value="<?= $user["id"] ?>">
    <button type="submit" class="btn btn-warning btn-sm">Ban</button>
</form>

<form action="user_actions.php" method="post" class="d-inline">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="user_id" value="<?= $user["id"] ?>">
    <button type="submit" class="btn btn-danger btn-sm">Delete Account</button>
</form>

      <!-- <button type="button" class="btn btn-danger">Ban</button>
      <button type="button" class="btn btn-danger">Delete Account</button> -->
    </td>
  </tr>
<?php
}
?>




              </td>
            </tr>



<?php  



?>
     
        
          </tbody>
        </table>
      </div>
    </main>

    <?php 
require_once("footer.php");

?>