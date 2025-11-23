<?php
// approval.php - Screen para sa Manual Batch Approval
?>

<h2 class="mb-4 fw-bold">Manual Batch Approval</h2>

<div class="card p-4">
    <p class="lead text-muted">
        Staff can use this portal to advance the status of applications currently in the **"Submitted"** or **"Verification"** stage.
    </p>

    <h4 class="mt-4 mb-3">Applications Ready for Approval</h4>

    <div class="table-responsive mb-4">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 15%;">Ref #</th>
                    <th style="width: 30%;">Name</th>
                    <th style="width: 25%;">Current Status</th>
                    <th style="width: 25%;">Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td class="fw-bold">0004</td>
                    <td>Emma Stone</td>
                    <td><span class="pill blue">Verification</span></td>
                    <td><button class="btn btn-sm btn-outline-success">Approve Individually</button></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td class="fw-bold">0005</td>
                    <td>Frederick King</td>
                    <td><span class="pill blue">Submitted</span></td>
                    <td><button class="btn btn-sm btn-outline-success">Approve Individually</button></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td class="fw-bold">0011</td>
                    <td>Grace Ho</td>
                    <td><span class="pill blue">Verification</span></td>
                    <td><button class="btn btn-sm btn-outline-success">Approve Individually</button></td>
                </tr>
                <?php if (false): // Palitan ng PHP logic mo para sa no data ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            No applications currently require manual batch approval.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <button class="btn btn-success btn-lg py-3 mt-3 w-100 fw-bold" onclick="alert('Approving all 3 pending applications in batch. Status will be updated shortly.');">
        Approve All 3 Pending Applications in Batch
    </button>
</div>