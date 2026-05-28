<?php
session_start();
include('includes/dbconnection.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>Ambulance || Tracking Page</title>

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

  <?php include_once('includes/header.php'); ?>

  <main id="main">
    <section class="breadcrumbs">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center">
          <h2>Ambulance Tracking</h2>
          <ol>
            <li><a href="index.php" href="#hero">Home</a></li>
            <li>Ambulance Tracking</li>
          </ol>
        </div>
      </div>
    </section>

    <section class="inner-page">
      <div class="container">
        <?php
        if (isset($_GET['id'])) {
          $id = $_GET['id'];
          $stmt = $con->prepare("SELECT tblambulancehiring.*, tblambulance.AmbRegNum, tblambulance.DriverName, tblambulance.DriverContactNumber 
                               FROM tblambulancehiring 
                               LEFT JOIN tblambulance ON tblambulance.AmbRegNum = tblambulancehiring.AmbulanceRegNo  
                               WHERE tblambulancehiring.ID = ?");
          $stmt->bind_param("i", $id);
          $stmt->execute();
          $result = $stmt->get_result();

          while ($row = $result->fetch_assoc()) {
            $arnum = $row['AmbulanceRegNo'];
            ?>
            <table class="table table-bordered">
              <tr align="center">
                <th colspan="6" style="font-size:20px;color:blue;">View Request Details of
                  #<?php echo $row['BookingNumber']; ?></th>
              </tr>
              <tr>
                <th>Patient Name</th>
                <td><?php echo $row['PatientName']; ?></td>
                <th>Relative Name</th>
                <td><?php echo $row['RelativeName']; ?></td>
              </tr>
              <tr>
                <th>Relative Contact Number</th>
                <td><?php echo $row['RelativeConNum']; ?></td>
                <th>Hiring Date</th>
                <td><?php echo $row['HiringDate']; ?></td>
              </tr>
              <tr>
                <th>Hiring Time</th>
                <td><?php echo $row['HiringTime']; ?></td>
                <th>Booking Date</th>
                <td><?php echo $row['BookingDate']; ?></td>
              </tr>
              <tr>
                <th>Address</th>
                <td><?php echo $row['Address']; ?></td>
                <th>City</th>
                <td><?php echo $row['City']; ?></td>
              </tr>
              <tr>
                <th>State</th>
                <td><?php echo $row['State']; ?></td>
                <th>Message</th>
                <td><?php echo $row['Message']; ?></td>
              </tr>
              <?php
              $atype = $row['AmbulanceType'];
              switch ($atype) {
                case "1":
                  $ambulanceTypeText = "Basic Life Support (BLS) Ambulances";
                  break;
                case "2":
                  $ambulanceTypeText = "Advanced Life Support (ALS) Ambulances";
                  break;
                case "3":
                  $ambulanceTypeText = "Non-Emergency Patient Transport Ambulances";
                  break;
                case "4":
                  $ambulanceTypeText = "Boat Ambulance";
                  break;
                default:
                  $ambulanceTypeText = "Unknown";
                  break;
              }
              ?>
              <tr>
                <th>Ambulance Type</th>
                <td colspan="3"><?php echo $ambulanceTypeText; ?></td>
              </tr>
              <?php if (!empty($row['Remark'])): ?>
                <tr>
                  <th>Remark</th>
                  <td><?php echo $row['Remark']; ?></td>
                  <th>Status</th>
                  <td><?php echo $row['Status']; ?></td>
                </tr>
              <?php endif; ?>
              <tr>
                <th>Driver Name</th>
                <td><?php echo ($row['Status'] != '') ? $row['DriverName'] : 'Not Assigned Yet'; ?></td>
                <th>Driver Contact Number</th>
                <td><?php echo ($row['Status'] != '') ? $row['DriverContactNumber'] : 'Not Assigned Yet'; ?></td>
              </tr>
            </table>
            <?php
          } // end while
          $stmt->close();
        } else {
          echo "<div class='alert alert-danger'>No booking ID specified.</div>";
        }
        ?>

        <?php
        if (isset($_GET['bookingnum'])) {
          $bookingnum = $_GET['bookingnum'];
          $stmt2 = $con->prepare("SELECT Remark, Status, UpdationDate, BookingNumber, AmbulanceRegNum 
                                FROM tbltrackinghistory 
                                WHERE BookingNumber = ?");
          $stmt2->bind_param("s", $bookingnum);
          $stmt2->execute();
          $result2 = $stmt2->get_result();
          if ($result2->num_rows > 0) {
            ?>
            <table class="table table-bordered">
              <tr>
                <th colspan="4" class="text-center">Tracking History</th>
              </tr>
              <tr>
                <th>Remark</th>
                <th>Status</th>
                <th>Ambulance Registration Number</th>
                <th>Action Date</th>
              </tr>
              <?php while ($row1 = $result2->fetch_assoc()) { ?>
                <tr>
                  <td><?php echo htmlentities($row1['Remark']); ?></td>
                  <td>
                    <?php
                    switch ($row1['Status']) {
                      case "Assigned":
                        echo "Assigned";
                        break;
                      case "On the way":
                        echo "On the Way";
                        break;
                      case "Pickup":
                        echo "Patient Pick";
                        break;
                      case "Reached":
                        echo "Patient Reached Hospital";
                        break;
                      case "Rejected":
                        echo "Rejected";
                        break;
                      default:
                        echo "New";
                        break;
                    }
                    ?>
                  </td>
                  <td><?php echo htmlentities($row1['AmbulanceRegNum']); ?></td>
                  <td><?php echo htmlentities($row1['UpdationDate']); ?></td>
                </tr>
              <?php } ?>
            </table>
          <?php
          }
          $stmt2->close();
        }
        ?>
      </div>
    </section>
  </main>

  <?php include_once('includes/footer.php'); ?>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/js/main.js"></script>

</body>

</html>