<div class="screen" id="screen-details">
    <ul class="nav nav-tabs" id="detailsTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="applicant-info-tab" data-bs-toggle="tab" data-bs-target="#applicant-info" type="button" role="tab" aria-controls="applicant-info" aria-selected="true">Applicant Info</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="document-submission-tab" data-bs-toggle="tab" data-bs-target="#document-submission" type="button" role="tab" aria-controls="document-submission" aria-selected="false">Document Submission</button>
        </li>
    </ul>

    <div class="tab-content" id="detailsTabsContent">
        
        <div class="tab-pane fade show active" id="applicant-info" role="tabpanel" aria-labelledby="applicant-info-tab">
            <div class="card p-4">
                <h3 class="mb-4">Loading User Data...</h3>
                
                <div class="mb-3">
                    <label class="form-label">User ID (for reference)</label>
                    <input type="text" class="form-control form-control-lg" disabled>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control form-control-lg" disabled>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Last Login</label>
                    <input type="text" class="form-control form-control-lg" disabled>
                </div>
                
                <div class="mt-4 text-muted small">More applicant data fields here...</div>
            </div>
        </div>

        <div class="tab-pane fade" id="document-submission" role="tabpanel" aria-labelledby="document-submission-tab">
             <div class="card p-4">
                <h3>Document Submission</h3>
                <p class="text-muted">Content for submitting or viewing documents goes here.</p>
             </div>
        </div>

    </div>
</div>