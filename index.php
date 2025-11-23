<?php $screen = $_GET['screen'] ?? 'login'; // Kunin ang current screen. Default is 'login' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passport Application & Tracking – UI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

<div class="app">
    <aside class="sidebar d-flex flex-column">
        <div class="brand d-flex align-items-center mb-4">
            <div class="logo me-2">PA</div>
            <div>
                <div class="fw-bolder" style="letter-spacing:.5px">Passport Admin</div>
                <div class="opacity-75" style="font-size:12px">Application & Tracking</div>
            </div>
        </div>
        <nav class="nav flex-column mb-auto">
            
            <a href="index.php?screen=login" class="nav-link <?= $screen == 'login' ? 'active' : '' ?>">🔐 Login / Register</a>
            <a href="index.php?screen=dashboard" class="nav-link <?= $screen == 'dashboard' ? 'active' : '' ?>">📊 Applicant Dashboard</a>
            <a href="index.php?screen=track" class="nav-link <?= $screen == 'track' ? 'active' : '' ?>">🧭 Track Application</a>
            <a href="index.php?screen=details" class="nav-link <?= $screen == 'details' ? 'active' : '' ?>">📄 Application Details</a>
            <a href="index.php?screen=notifications" class="nav-link <?= $screen == 'notifications' ? 'active' : '' ?>">🔔 Notifications</a>
            
            <div class="mt-4 opacity-75" style="font-size:12px">Staff Tools</div>
            <a href="index.php?screen=admin_staff" class="nav-link <?= $screen == 'admin_staff' ? 'active' : '' ?>">🛠️ Admin / Staff Portal</a>
            <a href="index.php?screen=search" class="nav-link <?= $screen == 'search' ? 'active' : '' ?>">🔎 Search & Query</a>
            <a href="index.php?screen=approval" class="nav-link <?= $screen == 'approval' ? 'active' : '' ?>">✅ Manual Approval</a>

            <div class="mt-4 opacity-75" style="font-size:12px">Other Services</div>
            <a href="index.php?screen=enquiry" class="nav-link <?= $screen == 'enquiry' ? 'active' : '' ?>">✉️ Submit Enquiry</a>
            <a href="index.php?screen=renewal" class="nav-link <?= $screen == 'renewal' ? 'active' : '' ?>">📝 Passport Renewal</a>
            
        </nav>
        <div class="mt-4 pt-4 border-top">
             <div class="text-white opacity-75 small">Current User ID:</div>
             <div class="fw-bold" style="word-break: break-all;">[USER_ID PLACEHOLDER]</div>
             <button class="btn btn-sm btn-light">Logout</button>
        </div>
    </aside>

    <main class="main">
        <div class="topbar d-flex justify-content-between align-items-center mb-4">
            <input class="form-control me-2" placeholder="Quick search (application / passport / mobile)" style="min-width:360px"/>
            <button class="btn btn-secondary">Search</button>
        </div>

        <section id="screens">
            <?php
            // Simple routing mechanism (I-include ang tamang file batay sa 'screen' variable)
            switch ($screen) {
                case 'dashboard':
                    include 'app_dashboard.php';
                    break;
                case 'track':
                    include 'track.php';
                    break;
                case 'details':
                    include 'app_details.php';
                    break;
                case 'notifications':
                    include 'notification.php';
                    break;
                case 'admin_staff':
                    include 'admin_staff.php';
                    break;
                case 'search':
                    include 'search.php';
                    break;
                case 'approval':
                    include 'approval.php';
                    break;
                case 'enquiry':
                    include 'submit_enquiry.php';
                    break;
                case 'renewal': // NEW: Case para sa Passport Renewal
                    include 'passport_renewal.php';
                    break;
                case 'login':
                default:
                    include 'login.php';
                    break;
            }
            ?>
        </section>

        <div class="footer mt-4 text-muted" style="font-size:12px">
            <span class="me-3">Demo UI powered by Bootstrap Design.</span>
            <span>App ID: [APP_ID PLACEHOLDER]</span>
        </div>
    </main>
</div>

<div class="modal fade" id="newApplicationModal" tabindex="-1" aria-labelledby="newApplicationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="newApplicationModalLabel">✨ Start New Passport Application</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Initiate the process for a new passport. This new application will be added to your list of active applications.</p>
                <div class="mb-3"><label class="form-label">Application Type</label>
                    <select class="form-select">
                        <option>New Passport</option>
                        <option>Replacement (Lost/Damaged)</option>
                        <option>Official Passport</option>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label">Target Date (Optional)</label><input type="date" class="form-control"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Submit Application</button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

</body>
</html>