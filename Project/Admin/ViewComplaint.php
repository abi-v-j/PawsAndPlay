<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
 "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Complaint Management</title>

<!-- ========= PREMIUM CUSTOM CSS ========= -->
<style>
/* Unique namespace */
.cmp-wrapper{
    --primary   : #0d6efd;
    --primary-h : #0b5ed7;
    --muted     : #6c757d;
    --radius    : 14px;
    --shadow    : 0 10px 35px rgba(0,0,0,.08);
    --font      : "Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}

.cmp-wrapper *{
    box-sizing:border-box;
    font-family:var(--font);
}

.cmp-wrapper{
    background:#f5f7fb;
    min-height:100vh;
    padding:50px 20px;
    display:flex;
    flex-direction:column;
    align-items:center;
}

/* Main container card */
.cmp-card{
    background:#fff;
    width:100%;
    max-width:1000px;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    padding:35px;
}

/* Page title */
.cmp-title{
    font-size:26px;
    font-weight:600;
    color:#111;
    text-align:center;
    margin-bottom:25px;
}

/* Table */
.cmp-table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
}

.cmp-table th,
.cmp-table td{
    padding:12px 15px;
    text-align:center;
    border-bottom:1px solid #f0f0f0;
}

.cmp-table th{
    background:var(--primary);
    color:#fff;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:0.5px;
}

.cmp-table tr:nth-child(even){
    background:#f9fbff;
}

.cmp-table td{
    color:#333;
    font-size:15px;
}

/* Links */
.cmp-table a{
    color:var(--primary);
    font-weight:500;
    text-decoration:none;
    transition:.25s;
}

.cmp-table a:hover{
    text-decoration:underline;
}

/* Responsive */
@media (max-width:768px){
    .cmp-card{
        padding:20px;
    }
    .cmp-table th, .cmp-table td{
        padding:10px;
        font-size:14px;
    }
}
</style>
</head>

<body>
<div class="cmp-wrapper">
  <div class="cmp-card">
    <div class="cmp-title">User Complaints</div>

    <form id="form1" name="form1" method="post" action="">
      <table class="cmp-table">
        <tr>
          <th>SL.NO</th>
          <th>User</th>
          <th>Subject</th>
          <th>Content</th>
          <th>Action</th>
        </tr>

        <?php
          $selqry="select *from tbl_complaint c inner join tbl_user u on c.user_id=u.user_id";
          $result=$conn->query($selqry);
          $i=0;
          while($data=$result->fetch_assoc())
          {
              $i++;
        ?>
        <tr>
          <td><?php echo $i ?></td>
          <td><?php echo $data["user_name"]?></td>
          <td><?php echo $data["complaint_title"]?></td>
          <td><?php echo $data["complaint_content"]?></td>
          <td>
            <?php
            if($data['complaint_status']==1)
            {
                echo "Replied";
            }
            else
            {
            ?>
            <a href="Reply.php?cid=<?php echo $data["complaint_id"]?>">Reply</a>
            <?php
            }
            ?>
          </td>
        </tr>
        <?php
          }
        ?>
      </table>
    </form>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>
