<?php
// passport_renewal.php - Screen para sa Passport Renewal Application
?>

<h2 class="mb-4 fw-bold">Passport Renewal</h2>

<div class="card p-4">
    <p class="lead text-muted">
        Start a new renewal application. This will be a new and separate application in the system linked to your account.
    </p>

    <form action="#" method="POST">
        <div class="mb-3">
            <label for="passportNumber" class="form-label visually-hidden">Existing Passport Number</label>
            <input type="text" class="form-control form-control-lg" id="passportNumber" placeholder="Existing Passport Number" required>
        </div>
        
        <div class="mb-3">
            <label for="expiryDate" class="form-label visually-hidden">Date of Expiry</label>
            <input type="date" class="form-control form-control-lg" id="expiryDate" placeholder="mm/dd/yyyy" required>
        </div>
        
        <div class="mb-4">
            <label for="renewalEmail" class="form-label visually-hidden">Email (Used for this renewal)</label>
            <input type="email" class="form-control form-control-lg" id="renewalEmail" placeholder="Email (Used for this renewal)" required>
        </div>
        
        <button type="submit" class="btn btn-success btn-lg px-4">Submit Renewal Application</button>
    </form>
</div>