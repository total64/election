<?php
if(isset($_SESSION['admin_name'])): ?>
    <div class="d-flex align-items-center">
        <span class="me-2">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
        <img src="<?php echo htmlspecialchars($_SESSION['admin_image']); ?>" 
             alt="Profile Picture" 
             class="rounded-circle" 
             style="width:40px; height:40px; object-fit:cover;">
    </div>
<?php endif; ?>
