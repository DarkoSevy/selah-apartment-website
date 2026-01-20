<?php
$page_title = 'Photo Gallery';
require_once '../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1>Photo Gallery</h1>
            <p>Explore our beautiful apartments and facilities</p>
        </div>
        
        <div class="gallery-grid">
            <?php 
            // In a real implementation, this would pull from the database
            $placeholderImage = '/assets/images/placeholder-apartment.jpg';
            $galleryItems = [
                ['title' => 'Modern Living Room', 'category' => 'Interior'],
                ['title' => 'Spacious Bedroom', 'category' => 'Interior'],
                ['title' => 'Fully Equipped Kitchen', 'category' => 'Interior'],
                ['title' => 'Contemporary Bathroom', 'category' => 'Interior'],
                ['title' => 'Building Exterior', 'category' => 'Exterior'],
                ['title' => 'Parking Area', 'category' => 'Facilities'],
                ['title' => 'Lobby Entrance', 'category' => 'Facilities'],
                ['title' => 'Balcony View', 'category' => 'Views'],
                ['title' => 'Night View', 'category' => 'Views'],
            ];
            
            foreach ($galleryItems as $item): 
            ?>
            <div class="gallery-item">
                <img src="<?php echo $placeholderImage; ?>" alt="<?php echo $item['title']; ?>" loading="lazy">
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus" style="font-size: 2rem; color: white;"></i>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-3">
            <p style="color: var(--text-light);">
                <i class="fas fa-info-circle"></i> Click on any image to view full size
            </p>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section" style="background-color: var(--light-bg);">
    <div class="container text-center">
        <h2>Like What You See?</h2>
        <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 30px;">
            Schedule a viewing or book your apartment today
        </p>
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="/apartments.php" class="btn btn-primary">View Available Apartments</a>
            <a href="/contact.php" class="btn btn-secondary">Schedule Viewing</a>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
