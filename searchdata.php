<?php /* *** No Copyright for Education (Free to Use and Edit) *** * /
PHP 7.1.1 | MySQL 5.7.17 | phpMyAdmin 4.6.6 | by appserv-win32-8.6.0.exe
Created by Mr.Earn SURIYACHAY | ComSci | KMUTNB | Bangkok | Apr 2018 */ ?>
<html>

<head></head>

<body>
  <?php
  $keyword  = $_REQUEST['keyword'];
  require('connect.php');

  $sql = "
    SELECT * 
    FROM customer
    WHERE Email  '" . $keyword . "' AND Password = '" . $keyword . "';
    ";

  $objQuery = mysqli_query($conn, $sql) or die("Error Query [" . $sql . "]");
  ?>
  <table border="1">
    <tr>
      <th width="50">
        <div align="center">No</div>
      </th>
      <th width="100">
        <div align="center">Customer_ID</div>
      </th>
      <th width="100">
        <div align="center">Name</div>
      </th>
      <th width="100">
        <div align="center">Surname</div>
      </th>
      <th width="100">
        <div align="center">Email</div>
      </th>
      <th width="100">
        <div align="center">Tel</div>
      </th>
      <th width="100">
        <div align="center">Password</div>
      </th>
      <th width="100">
        <div align="center">House_no</div>
      </th>
      <th width="100">
        <div align="center">Sub_district</div>
      </th>
      <th width="100">
        <div align="center">District</div>
      </th>
      <th width="100">
        <div align="center">Province</div>
      </th>
      <th width="100">
        <div align="center">Postcode</div>
      </th>
      <th width="100">
        <div align="center">Delete</div>
      </th>
      <th width="100">
        <div align="center">Update</div>
      </th>
    </tr>
    <?php
    $i = 1;
    while ($objResult = mysqli_fetch_array($objQuery)) {
    ?>
      <tr>
        <td>
          <div align="center"><?php echo $i; ?></div>
        </td>
        <td><?php echo $objResult["Customer_ID"]; ?></td>
        <td><?php echo $objResult["Name"]; ?></td>
        <td><?php echo $objResult["Surname"]; ?></td>
        <td><?php echo $objResult["Email"]; ?></td>
        <td><?php echo $objResult["Tel"]; ?></td>
        <td><?php echo $objResult["Password"]; ?></td>
        <td><?php echo $objResult["House_no"]; ?></td>
        <td><?php echo $objResult["Sub_district"]; ?></td>
        <td><?php echo $objResult["District"]; ?></td>
        <td><?php echo $objResult["Province"]; ?></td>
        <td><?php echo $objResult["Postcode"]; ?></td>
        <td align="center"><a href="deletedata.php?Customer_ID=<?php echo $objResult["Customer_ID"]; ?>">Delete</a></td>
        <td align="center"><a href="5update5.php?Customer_ID=<?php echo $objResult["Customer_ID"]; ?>">Update</a></td>
      </tr>
    <?php
      $i++;
    }
    ?>
  </table>
  <?php
  mysqli_close($conn); // ปิดฐานข้อมูล
  echo "<br><br>";
  echo "--- END ---";
  ?>
</body>

</html>