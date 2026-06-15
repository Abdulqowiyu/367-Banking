<?php
session_start();
include "backend/config.php";

$user_id = $_SESSION['user_id'];

$query = mysqli_query(
  $conn,
  "SELECT * FROM users WHERE id='$user_id'"
);

$user = mysqli_fetch_assoc($query);
include "backend/config.php";

$user_id = $_SESSION['user_id'];

$query = mysqli_query(
  $conn,
  "SELECT * FROM users WHERE id='$user_id'"
);

$user = mysqli_fetch_assoc($query);

if (!isset($_SESSION['user_id'])) {
  header("Location: 367-login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>367 Banking — Dashboard</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">



</head>

<body>
  <button class="menu-toggle" onclick="toggleSidebar()">
    ☰
  </button>


  <!-- <header class="site-header">
    <div class="brand-wrapper">
      <a href="367-page.php">
        <div class="brand-logo">
          <svg class="bank-logo-icon" viewBox="0 0 100 100">
            <rect width="100" height="100" rx="20" fill="#09090b" />
            <path d="M30 70 V30 H45 Q55 30 55 40 Q55 50 45 50 H30 M45 50 H30 H45 Q60 50 60 60 Q60 70 45 70 H30" stroke="#3b82f6" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none" />
            <path d="M70 30 L55 50 L70 70" stroke="#ffffff98" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none" />
          </svg>
          <span>367/BANKING</span>
        </div>
      </a>
    </div>

    <button class="dark-toggle-btn" onclick="toggleDarkMode()">
      🌙
    </button>
    </div>
  </header> -->

  <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

  <div class="dashboard-wrapper">
    <aside class="sidebar">
      <a href="367-page.php">
        <div class="brand-logo">
          <svg class="bank-logo-icon" viewBox="0 0 100 100">
            <rect width="100" height="100" rx="20" fill="#09090b" />
            <path d="M30 70 V30 H45 Q55 30 55 40 Q55 50 45 50 H30 M45 50 H30 H45 Q60 50 60 60 Q60 70 45 70 H30" stroke="#3b82f6" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none" />
            <path d="M70 30 L55 50 L70 70" stroke="#ffffff98" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none" />
          </svg>
          <span>367/BANKING</span>
        </div>
      </a>

      </header>
      <!-- <div class="logo-area">
        <div class="logo-num">367</div>
        <div class="logo-text">Banking</div>
      </div> -->

      <nav class="nav">


        <div class="nav-item active"
          onclick="showSection('dashboard-section', this)">
          <i class="ti ti-layout-dashboard"></i>
          Dashboard
        </div>

        <div class="nav-item"
          onclick="showSection('transaction-section', this)">
          <i class="ti ti-arrows-exchange"></i>
          Transactions
        </div>
        <div class="nav-item"
          onclick="showSection('transfer-section', this)">
          <i class="ti ti-send"></i>
          Transfer
        </div>

        <div class="nav-item"
          onclick="showSection('card-section', this)">
          <i class="ti ti-credit-card"></i>
          Cards
        </div>

        <div class="nav-item"
          onclick="showSection('profile-section', this)">
          <i class="ti ti-user"></i>
          Profile
        </div>








        <div class="nav-section">Finance</div>
        <div class="nav-item" data-page="Analytics">
          <i class="ti ti-chart-line"></i> Analytics
        </div>
        <div class="nav-item" data-page="Accounts">
          <i class="ti ti-building-bank"></i> Accounts
        </div>
        <div class="nav-item" data-page="Savings">
          <i class="ti ti-piggy-bank"></i> Savings
        </div>
        <div class="nav-item" data-page="Investments">
          <i class="ti ti-trending-up"></i> Investments
        </div>

        <div class="nav-section">Other</div>
        <div class="nav-item" data-page="Alerts">
          <i class="ti ti-bell"></i> Alerts
        </div>
        <div class="nav-item" onclick="showSection('settings-section')">
          <i class="ti ti-settings"></i>
          Settings
        </div>




      </nav>

      <div class="sidebar-footer">
        <div class="avatar-row">

          <img
            src="<?php
                  echo !empty($user['profile_picture'])
                    ? 'uploads/' . $user['profile_picture']
                    : 'uploads/default.png';
                  ?>"
            width="60"
            height="60"
            style="border-radius:50%;object-fit:cover;">
          <div>
            <div class="avatar-name"> <?php echo $_SESSION['fullname']; ?></div>
            <div class="avatar-role">Premium Member</div>
          </div>
        </div>
      </div>

      <div class="sidebar-bottom">

        <a href="backend/logout.php">
          <button class="logout-btn">
            Logout
          </button>
        </a>

      </div>

    </aside>


    <!-- MAIN -->
    <main class="main-dashboard">

      <!-- TOP NAV -->
      <div class="dashboard-topbar">

        <div>
          <h1>Welcome Back</h1>
          <p>Manage your banking system</p>
        </div>

        <div class="topbar-right">

          <button class="notification-btn">
            🔔
          </button>

          <div class="user-box">

            <div class="user-avatar">
               <img
            src="<?php
                  echo !empty($user['profile_picture'])
                    ? 'uploads/' . $user['profile_picture']
                    : 'uploads/default.png';
                  ?>"
            width="60"
            height="60"
            style="border-radius:50%;object-fit:cover;">
            </div>

            <div>
              <h4>
                <?php echo $_SESSION['fullname']; ?>
              </h4>
              <small>Premium User</small>

              <small>
                ₦<?php echo number_format($user['balance'], 2); ?>
              </small>
            </div>
            <strong>Account Number:</strong>
            <span><?php echo $user['account_number']; ?></span>
            <button class="dark-toggle-btn" onclick="toggleDarkMode()">
              🌙
            </button>
          </div>

        </div>

      </div>





      <!-- DASHBOARD SECTION -->
      <section id="dashboard-section" class="dashboard-section">
        <div class="balance-card">
          <div class="section-car">
            <div class="section-header" style="margin-bottom:14px">
              <div class="section-title">Quick Actions</div>
            </div>
            <div class="quick-actions">
              <div class="qa-btn" id="qa-send"
                onclick="showSection('transfer-section')">
                <div class="qa-icon"><i class="ti ti-send"></i></div>
                <div class="qa-label">Send</div>
                <div class="qa-sub">Transfer funds</div>
              </div>
              <div class="qa-btn" id="qa-topup">
                <div class="qa-icon"><i class="ti ti-plus"></i></div>
                <div class="qa-label">Top Up</div>
                <div class="qa-sub">Add funds</div>
              </div>
              <div class="qa-btn" id="qa-goals">
                <div class="qa-icon"><i class="ti ti-target"></i></div>
                <div class="qa-label">Goals</div>
                <div class="qa-sub">Savings plans</div>
              </div>
              <div class="qa-btn" id="qa-bills">
                <div class="qa-icon"><i class="ti ti-file-invoice"></i></div>
                <div class="qa-label">Bills</div>
                <div class="qa-sub">Pay utilities</div>
              </div>
            </div>
      </section>









      <!-- TRANSACTION SECTION -->
      <section id="transaction-section" class="dashboard-section hidden-section">
        <div class="section-card">
          <div class="section-header">
            <div class="section-title">Recent Transactions</div>
            <div class="section-action">View all &rarr;</div>
          </div>



          <?php

          $user_id = $_SESSION['user_id'];

          $query = mysqli_query(
            $conn,
            "SELECT *
     FROM transactions
     WHERE sender_id='$user_id'
     OR receiver_id='$user_id'
     ORDER BY id DESC"
          );

          while ($row = mysqli_fetch_assoc($query)) {

          ?>

            <div class="tx-item">

              <div class="tx-info">

                <div class="tx-name">
                  Transfer
                </div>

                <div class="tx-date">
                  <?php echo $row['created_at']; ?>
                </div>

                <?php

                if ($row['sender_id'] == $user_id) {
                  echo "<span style='color:red' class='tx-amount debit'>-₦" .
                    number_format($row['amount'], 2) .
                    '  <span class="status-badge badge-success">Done</span>';

                  "</span>";
                } else {
                  echo "<span style='color:green' class='tx-amount credit'>+₦" .
                    number_format($row['amount'], 2) .

                    '  <span class="status-badge badge-success">Done</span>';
                  "</span>";
                }

                ?>



              </div>



            </div>

          <?php } ?>
          <!-- 
          <div class="tx-item">
            <div class="tx-icon" style="background:rgba(91,170,244,0.12)">
              <i class="ti ti-bolt" style="color:var(--blue)"></i>
            </div>
            <div class="tx-info">
              <div class="tx-name">EKEDC Bill Payment</div>
              <div class="tx-date">23 May, 2:15 PM</div>
            </div>
            <div>
              <div class="tx-amount debit">-&#8358;25,000</div>
              <span class="status-badge badge-success">Done</span>
            </div>
          </div> -->

      </section>


      <!-- CARD SECTION -->
      <section id="card-section" class="dashboard-section" style="display:none;">

        <div class="section-card" style="padding:20px">
          <div class="section-header" style="margin-bottom:14px">
            <div class="section-title">Virtual Card</div>
            <span class="status-badge badge-success">
              <i class="ti ti-circle-check" style="font-size:10px"></i> Active
            </span>
          </div>

          <div class="card-preview">
            <div class="visa-logo">367</div>
            <div class="card-chip"></div>
            <div class="card-number">4821 &nbsp;&bull;&bull;&bull;&bull; &nbsp;&bull;&bull;&bull;&bull; &nbsp;7290</div>
            <div class="card-holder-row">
              <div>
                <div class="card-holder-label">Card holder</div>
                <div class="card-holder-name"> <?php echo $_SESSION['fullname']; ?></div>
              </div>
              <div style="text-align:right">
                <div class="card-holder-label">Expires</div>
                <div class="card-holder-name" style="font-size:13px">09/29</div>
              </div>
            </div>
          </div>
      </section>

      <!-- PROFILE -->
      <section id="profile-section" class="dashboard-section hidden-section">

        <div class="section-car">

          <h2>User Profile</h2>

          <div class="profile-details">

            <div class="profile-row">
              <strong>Full Name:</strong>
              <span>
                <?php echo $_SESSION['fullname']; ?>
              </span>
            </div>

            <div class="profile-row">
              <strong>Email:</strong>
              <span>
                <?php echo $user['email']; ?>
              </span>
            </div>

            <div class="profile-row">
              <strong>Account Type:</strong>
              <span>Premium</span>
            </div>

            <form
              action="backend/upload-profile.php"
              method="POST"
              enctype="multipart/form-data">

              <input
                type="file"
                name="profile_picture"
                required>

              <button type="submit">
                Upload
              </button>

            </form>



          </div>

        </div>

      </section>

      <!-- SETTINGS -->
      <section id="settings-section" class="dashboard-section hidden-section">

        <div class="section-card">

          <h2>Settings</h2>

          <button class="setting-btn">
            Change Password
          </button>

          <button class="setting-btn">
            Enable 2FA
          </button>

          <button class="setting-btn">
            Notification Settings
          </button>

        </div>

      </section>
      <section id="transfer-section" class="dashboard-section hidden-section">

        <div class="section-card">
          <h2>Send Money</h2>

          <form action="backend/transfer.php" method="POST">
            <?php
            if (isset($_SESSION['transfer_error'])) {
            ?>
              <p style="color:red; margin:10px 0;">
                <?php
                echo $_SESSION['transfer_error'];
                unset($_SESSION['transfer_error']);
                ?>
              </p>
            <?php
            }

            ?>
            <input
              type="text"
              id="account_number"
              name="account_number"
              placeholder="Receiver Account Number"
              class="form-control"
              required>

            <div id="receiver-name"></div>
            <br> <br>
            <input
              type="number"
              name="amount"
              placeholder="Amount"
              required
              class="form-control">
            <br> <br>
            <input
              type="password"
              name="pin"
              placeholder="Enter Transfer PIN"
              class="form-control"
              required>
            <br> <br>
            <button type="submit" class="btn-primary full-width-btn">
              Send Money
            </button>

            <?php
            if (isset($_SESSION['transfer_success'])) {
            ?>
              <p style="color:green;">
                <?php
                echo $_SESSION['transfer_success'];
                unset($_SESSION['transfer_success']);
                ?>
              </p>
            <?php
            }
            ?>


          </form>
        </div>

      </section>

    </main>

  </div>
  <script src="js/app.js"></script>
  <script>
   
  </script>

</body>

</html>