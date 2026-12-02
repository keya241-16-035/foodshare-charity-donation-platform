<?php
// VIEW: Displays the Donor's Donation List in HTML/Bootstrap
?>
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-success fw-bold mb-0">My Food Donations</h4>
        <a href="<?php echo BASE_URL; ?>/donor/add_donation.php" class="btn btn-success btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add New Donation
        </a>
    </div>

    <?php if (!empty($donations)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-success">
                    <tr>
                        <th>#</th>
                        <th>Food Name</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Location</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sl = 1; ?>
                    <?php foreach ($donations as $item): ?>
                        <tr>
                            <td><?php echo $sl++; ?></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($item["food_name"]); ?></td>
                            <td><?php echo htmlspecialchars($item["category_name"]); ?></td>
                            <td><?php echo htmlspecialchars($item["quantity"]); ?></td>
                            <td><?php echo htmlspecialchars($item["location"]); ?></td>
                            <td><?php echo htmlspecialchars($item["expiry_date"]); ?></td>
                            <td>
                                <span class="badge <?php echo get_status_badge_class($item["status"]); ?>">
                                    <?php echo htmlspecialchars(ucfirst($item["status"])); ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="<?php echo BASE_URL; ?>/donor/edit_donation.php?id=<?php echo (int)$item["donation_id"]; ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form method="POST" action="" onsubmit="return confirm('Are you sure you want to delete this donation?');">
                                        <input type="hidden" name="delete_id" value="<?php echo (int)$item["donation_id"]; ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info mb-0">
            You have not posted any food donations yet. Click <strong>Add New Donation</strong> to share surplus food!
        </div>
    <?php endif; ?>
</div>
