<?php
// submit_enquiry.php - Screen para sa pag-submit ng katanungan/mensahe
?>

<h2 class="mb-4 fw-bold">Submit an Enquiry</h2>

<p class="lead text-muted">
    Use this form to ask a question or leave a message for our support team. 
    Messages are *publicly visible* in the Admin tab.
</p>

<form action="#" method="POST">
    <div class="mb-3">
        <label for="fullName" class="form-label visually-hidden">Full Name</label>
        <input type="text" class="form-control form-control-lg" id="fullName" placeholder="Full Name" required>
    </div>
    
    <div class="mb-3">
        <label for="email" class="form-label visually-hidden">Email</label>
        <input type="email" class="form-control form-control-lg" id="email" placeholder="Email" required>
    </div>
    
    <div class="mb-4">
        <label for="message" class="form-label visually-hidden">Message</label>
        <textarea class="form-control form-control-lg" id="message" rows="5" placeholder="Message" required></textarea>
    </div>
    
    <button type="submit" class="btn btn-primary btn-lg px-4">Submit Enquiry</button>
</form>