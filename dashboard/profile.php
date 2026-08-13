<?php
include('session_check.php');
include('db_conn.php');

$uin = isset($_GET['uin']) ? $_GET['uin'] : '';
if (empty($uin)) { header("Location: profile.php"); exit(); }

$uin = mysqli_real_escape_string($conn, $uin);
$result = mysqli_query($conn, "SELECT * FROM cmdemr WHERE uin='$uin'") or die(mysqli_error($conn));
if (mysqli_num_rows($result) == 0) { header("Location: index.php"); exit(); }
$row = mysqli_fetch_array($result);

$initials    = strtoupper(substr($row['fullname'], 0, 1));
$statusMap   = ['active' => 'active', 'inactive' => 'inactive'];
$statusClass = $statusMap[strtolower($row['status'])] ?? 'pending';
$statusLabel = htmlspecialchars(ucfirst($row['status']));
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMD Profile — <?php echo htmlspecialchars($row['fullname']); ?></title>
    <link rel="shortcut icon" href="assets/images/brand/favicon1.png">
    <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">
    <style>
        /* ── Profile hero ── */
        .profile-hero {
            background: linear-gradient(135deg, #0f2847 0%, #1a3c6b 100%);
            border-radius: 14px;
            padding: 22px 20px 0;
            overflow: hidden;
        }
        .profile-avatar {
            width: 64px; height: 64px; border-radius: 50%;
            border: 3px solid rgba(255,255,255,.6);
            object-fit: cover; flex-shrink: 0;
        }
        .avatar-initials {
            width: 64px; height: 64px; border-radius: 50%;
            border: 3px solid rgba(255,255,255,.6);
            background: #2563eb; color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; font-weight: 500; flex-shrink: 0;
        }
        .hero-name {
            color: #fff; font-size: 1.05rem; font-weight: 600; margin: 0 0 5px;
        }
        .hero-role-badge {
            background: rgba(255,255,255,.15); color: #c7d9f8;
            font-size: .7rem; padding: 2px 10px; border-radius: 20px;
            border: 1px solid rgba(255,255,255,.2); display: inline-block;
        }
        .hero-uin {
            color: rgba(255,255,255,.42); font-size: .7rem; margin-top: 5px;
        }
        .profile-stats {
            display: flex;
            border-top: 1px solid rgba(255,255,255,.12);
            margin-top: 16px;
        }
        .profile-stat {
            flex: 1; text-align: center; padding: 10px 4px;
            border-right: 1px solid rgba(255,255,255,.12);
        }
        .profile-stat:last-child { border-right: none; }
        .stat-val { color: #34d399; font-weight: 600; font-size: .82rem; display: block; }
        .stat-lbl { color: rgba(255,255,255,.38); font-size: .6rem; text-transform: uppercase; letter-spacing: .07em; }

        /* ── Cards ── */
        .info-card {
            border-radius: 12px;
            border: 1px solid #e9ecef;
            background: #fff;
            margin-bottom: 1rem;
        }
        .info-card .card-body { padding: 1rem 1.25rem; }

        /* ── Section labels ── */
        .section-label {
            font-size: .62rem; font-weight: 700; letter-spacing: .1em;
            text-transform: uppercase; color: #94a3b8;
            border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; margin-bottom: 12px;
        }

        /* ── Info rows ── */
        .info-row {
            display: flex; align-items: center; gap: 10px;
            padding: 7px 0; border-bottom: 1px solid #f1f5f9;
        }
        .info-row:last-child { border-bottom: none; }
        .info-icon {
            width: 32px; height: 32px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem; flex-shrink: 0;
        }
        .info-label {
            font-size: .63rem; color: #94a3b8;
            text-transform: uppercase; letter-spacing: .04em;
            display: block; line-height: 1.3;
        }
        .info-value { font-size: .87rem; color: #1e293b; }

        /* ── Status pill ── */
        .status-pill {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 2px 10px 2px 7px; border-radius: 20px;
            font-size: .76rem; font-weight: 600;
        }
        .status-pill .dot { width: 6px; height: 6px; border-radius: 50%; }
        .status-pill.active  { background: #dcfce7; color: #166534; }
        .status-pill.active .dot  { background: #22c55e; }
        .status-pill.inactive { background: #fee2e2; color: #991b1b; }
        .status-pill.inactive .dot { background: #ef4444; }
        .status-pill.pending  { background: #fef9c3; color: #854d0e; }
        .status-pill.pending .dot  { background: #eab308; }

        /* ── 2-col grid ── */
        .details-grid {
            display: grid; grid-template-columns: 1fr 1fr;
        }
        .details-grid .info-row {
            border-right: 1px solid #f1f5f9;
            padding: 8px 8px;
            border-bottom: 1px solid #f1f5f9;
            align-items: flex-start;
        }
        .details-grid .info-row:nth-child(2n) { border-right: none; }
        .details-grid .info-row:nth-last-child(-n+2) { border-bottom: none; }

        /* ── Email link ── */
        a.email-link {
            color: #3b82f6; text-decoration: none; font-size: .87rem;
        }
        a.email-link:hover { text-decoration: underline; }
    </style>
</head>

<body class="app sidebar-mini ltr light-mode">
<?php include("menu.php"); ?>

<div class="main-content app-content mt-0">
  <div class="side-app">
    <div class="main-container container-fluid">

      <!-- Page header -->
      <div class="page-header">
        <h1 class="page-title">CMD Profile</h1>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cmd.php">CMDs</a></li>
          <li class="breadcrumb-item active"><?php echo htmlspecialchars($row['fullname']); ?></li>
        </ol>
      </div>

      <div class="row row-sm">

        <!-- ── LEFT COLUMN ── -->
        <div class="col-xl-4 col-lg-5">

          <!-- Hero card -->
          <div class="info-card mb-3" style="overflow:hidden;border:none;">
            <div class="profile-hero">
              <div class="d-flex align-items-end gap-3 pb-3">

                <?php
                $passport     = $row['passport'];
                $passportPath = "passport/" . $passport;
                if (!empty($passport) && file_exists($passportPath)): ?>
                  <img src="<?php echo htmlspecialchars($passportPath); ?>"
                       alt="<?php echo htmlspecialchars($row['fullname']); ?>"
                       class="profile-avatar"
                       onerror="this.outerHTML='<div class=\'avatar-initials\'><?php echo $initials; ?></div>'">
                <?php else: ?>
                  <div class="avatar-initials"><?php echo $initials; ?></div>
                <?php endif; ?>

                <div class="pb-1">
                  <h2 class="hero-name"><?php echo htmlspecialchars($row['fullname']); ?></h2>
                  <span class="hero-role-badge"><?php echo htmlspecialchars($row['role']); ?></span>
                  <p class="hero-uin"># <?php echo htmlspecialchars($row['uin']); ?></p>
                </div>
              </div>

              <div class="profile-stats">
                <div class="profile-stat">
                  <span class="stat-val"><?php echo htmlspecialchars($row['gender']); ?></span>
                  <span class="stat-lbl">Gender</span>
                </div>
                <div class="profile-stat">
                  <span class="stat-val"><?php echo htmlspecialchars($row['state']); ?></span>
                  <span class="stat-lbl">State</span>
                </div>
                <div class="profile-stat">
                  <span class="stat-val"><?php echo $statusLabel; ?></span>
                  <span class="stat-lbl">Status</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Registration info -->
          <div class="info-card">
            <div class="card-body">
              <p class="section-label">Registration info</p>

              <div class="info-row">
                <div class="info-icon" style="background:#fefce8;color:#ca8a04;">
                  <i class="fe fe-calendar"></i>
                </div>
                <div>
                  <span class="info-label">Date registered</span>
                  <span class="info-value"><?php echo date('jS M, Y', strtotime($row['date'])); ?></span>
                </div>
              </div>

              <div class="info-row">
                <div class="info-icon" style="background:#f0fdfa;color:#0d9488;">
                  <i class="fe fe-clock"></i>
                </div>
                <div>
                  <span class="info-label">Date of birth</span>
                  <span class="info-value"><?php echo date('jS M, Y', strtotime($row['dob'])); ?></span>
                </div>
              </div>

              <div class="info-row">
                <div class="info-icon" style="background:#f0fdf4;color:#16a34a;">
                  <i class="fe fe-shield"></i>
                </div>
                <div>
                  <span class="info-label">Status</span>
                  <span class="status-pill <?php echo $statusClass; ?>">
                    <span class="dot"></span><?php echo $statusLabel; ?>
                  </span>
                </div>
              </div>
            </div>
          </div>

        </div>
        <!-- end LEFT -->

        <!-- ── RIGHT COLUMN ── -->
        <div class="col-xl-8 col-lg-7">

          <!-- Contact information -->
          <div class="info-card">
            <div class="card-body">
              <p class="section-label">Contact information</p>

              <div class="info-row">
                <div class="info-icon" style="background:#eff6ff;color:#3b82f6;">
                  <i class="fe fe-mail"></i>
                </div>
                <div>
                  <span class="info-label">Email</span>
                  <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>" class="email-link">
                    <?php echo htmlspecialchars($row['email']); ?>
                  </a>
                </div>
              </div>

              <div class="info-row">
                <div class="info-icon" style="background:#f0fdf4;color:#16a34a;">
                  <i class="fe fe-phone"></i>
                </div>
                <div>
                  <span class="info-label">Phone</span>
                  <a href="tel:<?php echo htmlspecialchars($row['phone']); ?>" style="color:#1e293b;text-decoration:none;" class="info-value">
                    <?php echo htmlspecialchars($row['phone']); ?>
                  </a>
                </div>
              </div>

              <div class="info-row">
                <div class="info-icon" style="background:#fff7ed;color:#ea580c;">
                  <i class="fe fe-map-pin"></i>
                </div>
                <div>
                  <span class="info-label">Address</span>
                  <span class="info-value"><?php echo htmlspecialchars($row['address']); ?></span>
                </div>
              </div>
            </div>
          </div>

          <!-- Personal & employment details -->
          <div class="info-card">
            <div class="card-body">
              <p class="section-label">Personal &amp; employment details</p>
              <div class="details-grid">

                <div class="info-row">
                  <div class="info-icon" style="background:#fff7ed;color:#ea580c;">
                    <i class="fe fe-hash"></i>
                  </div>
                  <div>
                    <span class="info-label">UIN</span>
                    <span class="info-value" style="font-family:monospace;font-size:.8rem;">
                      <?php echo htmlspecialchars($row['uin']); ?>
                    </span>
                  </div>
                </div>

                <div class="info-row">
                  <div class="info-icon" style="background:#f0fdf4;color:#16a34a;">
                    <i class="fe fe-briefcase"></i>
                  </div>
                  <div>
                    <span class="info-label">Role</span>
                    <span class="info-value"><?php echo htmlspecialchars($row['role']); ?></span>
                  </div>
                </div>

                <div class="info-row">
                  <div class="info-icon" style="background:#f0fdfa;color:#0d9488;">
                    <i class="fe fe-user"></i>
                  </div>
                  <div>
                    <span class="info-label">Gender</span>
                    <span class="info-value"><?php echo htmlspecialchars($row['gender']); ?></span>
                  </div>
                </div>

                <div class="info-row">
                  <div class="info-icon" style="background:#f0fdfa;color:#0d9488;">
                    <i class="fe fe-clock"></i>
                  </div>
                  <div>
                    <span class="info-label">Date of birth</span>
                    <span class="info-value"><?php echo date('jS M, Y', strtotime($row['dob'])); ?></span>
                  </div>
                </div>

                <div class="info-row">
                  <div class="info-icon" style="background:#eff6ff;color:#3b82f6;">
                    <i class="fe fe-map"></i>
                  </div>
                  <div>
                    <span class="info-label">State</span>
                    <span class="info-value"><?php echo htmlspecialchars($row['state']); ?></span>
                  </div>
                </div>

                <div class="info-row">
                  <div class="info-icon" style="background:#f5f3ff;color:#7c3aed;">
                    <i class="fe fe-navigation"></i>
                  </div>
                  <div>
                    <span class="info-label">LGA</span>
                    <span class="info-value"><?php echo htmlspecialchars($row['lga']); ?></span>
                  </div>
                </div>

              </div>
            </div>
          </div>

        </div>
        <!-- end RIGHT -->

      </div><!-- end .row -->

    </div>
  </div>
</div>

<!-- SIDEBAR RIGHT -->
<div class="sidebar sidebar-right sidebar-animate">
    <div class="panel panel-primary card mb-0 shadow-none border-0">
        <div class="tab-menu-heading border-0 d-flex p-3">
            <div class="card-title mb-0">
                <i class="fe fe-bell me-2"></i><span class="pulse"></span>Notifications
            </div>
            <div class="card-options ms-auto">
                <a href="javascript:void(0);" class="sidebar-icon text-end float-end me-3 mb-1"
                    data-bs-toggle="sidebar-right" data-target=".sidebar-right">
                    <i class="fe fe-x text-white"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row align-items-center flex-row-reverse">
            <div class="col-md-12 col-sm-12 text-center">
                Copyright &copy; <span id="year"></span>
                <a href="javascript:void(0)">IFE EMR</a>.
                Designed with <span class="fa fa-heart text-danger"></span> by
                <a href="javascript:void(0)">Ifeoluwa</a>. All rights reserved.
            </div>
        </div>
    </div>
</footer>

<a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/popper.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/plugins/p-scroll/perfect-scrollbar.js"></script>
<script src="assets/plugins/p-scroll/pscroll.js"></script>
<script src="assets/plugins/p-scroll/pscroll-1.js"></script>
<script src="assets/plugins/sidemenu/sidemenu.js"></script>
<script src="assets/plugins/sidebar/sidebar.js"></script>
<script src="assets/js/themeColors.js"></script>
<script src="assets/js/sticky.js"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/custom-swicher.js"></script>
<script src="assets/switcher/js/switcher.js"></script>
<script>document.getElementById('year').textContent = new Date().getFullYear();</script>
</body>
</html>