<?php
// admin_staff.php - Content-only for index.php layout
// Tiyakin na ang 'tab' ay gumagana para mag-switch ng content
$tab = $_GET['tab'] ?? 'applications';
?>

<h2 class="mb-4 fw-bold">Admin / Staff Portal</h2>

<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <a href="index.php?screen=admin_staff&tab=applications" 
            class="nav-link <?= $tab == 'applications' ? 'active' : '' ?>">
            Manage Applications
        </a>
    </li>
    <li class="nav-item">
        <a href="index.php?screen=admin_staff&tab=enquiries" 
            class="nav-link <?= $tab == 'enquiries' ? 'active' : '' ?>">
            Manage Enquiries
        </a>
    </li>
</ul>

<div class="tab-content">

    <?php if ($tab === 'applications'): ?>
    <div class="card p-4">
        <h3 class="mb-3">Manage Passport Applications</h3>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Ref #</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="fw-bold">0001</td>
                        <td>Alice Smith</td>
                        <td><span class="text-primary fw-bold">Verification</span></td>
                        <td>Today</td>
                        <td><button class="btn btn-sm btn-primary">Advance</button></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">0002</td>
                        <td>Bob Johnson</td>
                        <td><span class="text-success fw-bold">Delivered</span></td>
                        <td>Yesterday</td>
                        <td><button class="btn btn-sm btn-primary">Advance</button></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">0003</td>
                        <td>Charlie Brown</td>
                        <td><span class="text-danger fw-bold">Pending Docs</span></td>
                        <td>2 hours ago</td>
                        <td><button class="btn btn-sm btn-primary">Advance</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>


    <?php if ($tab === 'enquiries'): ?>
    <div class="card p-4">
        <h3 class="mb-3">Manage Customer Enquiries</h3>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Time</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="fw-bold">John Doe</td>
                        <td>john@test.com</td>
                        <td>My application has been stuck for weeks...</td>
                        <td>2 days ago</td>
                        <td><button class="btn btn-sm btn-danger">Delete</button></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Jane Smith</td>
                        <td>jane@example.com</td>
                        <td>When is my interview scheduled?</td>
                        <td>Today</td>
                        <td><button class="btn btn-sm btn-danger">Delete</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

</div>