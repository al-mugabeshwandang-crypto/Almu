<?php
// search.php - Screen para sa Public Application Search

// Kunin ang keyword mula sa GET request
$keyword = $_GET['keyword'] ?? '';
?>

<h2 class="mb-4 fw-bold">Search Applications (Public Data)</h2>

<div class="card p-4">
    <form action="index.php" method="GET" class="mb-4">
        <input type="hidden" name="screen" value="search">
        
        <div class="mb-3">
            <label for="keyword" class="form-label fw-bold">Keyword (Name or Ref ID)</label>
            <input type="text" 
                   class="form-control form-control-lg" 
                   id="keyword" 
                   name="keyword" 
                   value="<?= htmlspecialchars($keyword) ?>" 
                   placeholder="Enter Name, Reference # (e.g., 0001), or Passport Number">
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <h4 class="mt-4 mb-3">Search Results</h4>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width: 10%;">Ref #</th>
                    <th style="width: 30%;">Name</th>
                    <th style="width: 20%;">Status</th>
                    <th style="width: 40%;">Last Update</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($keyword)): ?>
                    <tr>
                        <td class="fw-bold">0001</td>
                        <td>Alice Smith</td>
                        <td><span class="pill blue">Verification</span></td>
                        <td>2 hours ago</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">0005</td>
                        <td>Mark T. Jones</td>
                        <td><span class="pill bg-success text-white">Delivered</span></td>
                        <td>Yesterday</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">0010</td>
                        <td>Clara Velez</td>
                        <td><span class="pill bg-danger text-white">Pending Docs</span></td>
                        <td>Today</td>
                    </tr>
                    
                    <?php if (empty($results) && count($results) === 0): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No applications found matching "<?= htmlspecialchars($keyword) ?>".
                            </td>
                        </tr>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Enter a keyword above to start searching application status.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    </div>