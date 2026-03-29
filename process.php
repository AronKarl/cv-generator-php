<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['generate_cv'])) {
    header('Location: index.php');
    exit;
}

function clean($data) {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

$name       = clean($_POST['name'] ?? '');
$title      = clean($_POST['title'] ?? '');
$email      = clean($_POST['email'] ?? '');
$phone      = clean($_POST['phone'] ?? '');
$location   = clean($_POST['location'] ?? '');
$linkedin   = clean($_POST['linkedin'] ?? '');
$summary    = clean($_POST['summary'] ?? '');

$photo_base64 = '';
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (in_array($_FILES['photo']['type'], $allowed)) {
        $imageData = file_get_contents($_FILES['photo']['tmp_name']);
        $photo_base64 = 'data:' . $_FILES['photo']['type'] . ';base64,' . base64_encode($imageData);
    }
}

$experiences = [];
for ($i = 1; $i <= 3; $i++) {
    $pos  = clean($_POST["exp{$i}_position"] ?? '');
    $comp = clean($_POST["exp{$i}_company"] ?? '');
    $date = clean($_POST["exp{$i}_date"] ?? '');
    $desc = clean($_POST["exp{$i}_desc"] ?? '');
    
    if (!empty($pos) && !empty($comp)) {
        $experiences[] = [
            'position' => $pos,
            'company'  => $comp,
            'date'     => $date,
            'desc'     => $desc
        ];
    }
}

$educations = [];
for ($i = 1; $i <= 2; $i++) {
    $deg  = clean($_POST["edu{$i}_degree"] ?? '');
    $inst = clean($_POST["edu{$i}_institution"] ?? '');
    $date = clean($_POST["edu{$i}_date"] ?? '');
    $desc = clean($_POST["edu{$i}_desc"] ?? '');
    
    if (!empty($deg) && !empty($inst)) {
        $educations[] = [
            'degree'       => $deg,
            'institution'  => $inst,
            'date'         => $date,
            'desc'         => $desc
        ];
    }
}

$skills_raw = clean($_POST['skills'] ?? '');
$skills = array_filter(array_map('trim', explode(',', $skills_raw)));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($name); ?> • TECHFORGE CV</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="cv-container">
        
        <div class="cv-header">
            <?php if ($photo_base64): ?>
                <img src="<?php echo $photo_base64; ?>" alt="Profile Photo" class="profile-photo">
            <?php else: ?>
                <div style="width:180px;height:180px;border-radius:50%;background:linear-gradient(135deg,#00f5ff,#9f7aed);display:flex;align-items:center;justify-content:center;color:#0a0a1f;font-size:4rem;border:6px solid #fff;">👨‍💻</div>
            <?php endif; ?>
            
            <div class="header-info">
                <h1><?php echo $name ?: 'YOUR NAME'; ?></h1>
                <div class="title"><?php echo $title ?: 'Tech Innovator & Developer'; ?></div>
                <div class="contact-bar">
                    <?php if ($email): ?><span>✉️ <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a></span><?php endif; ?>
                    <?php if ($phone): ?><span>📱 <?php echo $phone; ?></span><?php endif; ?>
                    <?php if ($location): ?><span>📍 <?php echo $location; ?></span><?php endif; ?>
                    <?php if ($linkedin): ?><span>🔗 <a href="<?php echo $linkedin; ?>" target="_blank">LinkedIn</a></span><?php endif; ?>
                </div>
            </div>
        </div>

        <div class="cv-body">
            
            <div class="cv-sidebar">
                <div class="sidebar-section">
                    <div class="sidebar-title">TECH STACK</div>
                    <div class="skill-tags">
                        <?php foreach ($skills as $skill): ?>
                            <span class="skill-tag"><?php echo $skill; ?></span>
                        <?php endforeach; ?>
                        <?php if (empty($skills)): ?>
                            <span class="skill-tag">PHP</span>
                            <span class="skill-tag">React</span>
                            <span class="skill-tag">Docker</span>
                            <span class="skill-tag">AI/ML</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="sidebar-section">
                    <div class="sidebar-title">AVAILABLE FOR</div>
                    <div class="availability-list">
                        <div class="availability-item">
                            <span class="avail-icon">💼</span>
                            <span>Full-time Positions</span>
                        </div>
                        <div class="availability-item">
                            <span class="avail-icon">🚀</span>
                            <span>Freelance Projects</span>
                        </div>
                        <div class="availability-item">
                            <span class="avail-icon">🌍</span>
                            <span>Remote / Hybrid Work</span>
                        </div>
                        <div class="availability-item">
                            <span class="avail-icon">🤝</span>
                            <span>Contract & Consulting</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cv-main">
                <div class="cv-section">
                    <h2>PROFESSIONAL SUMMARY</h2>
                    <p style="font-size:1.15rem;line-height:1.7;color:#334155;">
                        <?php echo $summary ? nl2br($summary) : 'Passionate technology professional with expertise in full-stack development and innovative solutions.'; ?>
                    </p>
                </div>

                <div class="cv-section">
                    <h2>EXPERIENCE</h2>
                    <?php if (!empty($experiences)): ?>
                        <?php foreach ($experiences as $exp): ?>
                        <div class="experience-item">
                            <div class="job-title"><?php echo $exp['position']; ?></div>
                            <div class="company"><?php echo $exp['company']; ?></div>
                            <div class="date"><?php echo $exp['date']; ?></div>
                            <p style="color:#475569;line-height:1.6;"><?php echo nl2br($exp['desc']); ?></p>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="cv-section">
                    <h2>EDUCATION</h2>
                    <?php if (!empty($educations)): ?>
                        <?php foreach ($educations as $edu): ?>
                        <div class="experience-item">
                            <div class="job-title"><?php echo $edu['degree']; ?></div>
                            <div class="company"><?php echo $edu['institution']; ?></div>
                            <div class="date"><?php echo $edu['date']; ?></div>
                            <?php if (!empty($edu['desc'])): ?>
                                <p style="color:#475569;"><?php echo nl2br($edu['desc']); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div style="text-align:center;margin:2rem 0;">
        <button onclick="window.print()" class="print-btn">🖨️ PRINT / DOWNLOAD PDF</button>
        <button onclick="window.location.href='index.php'" style="background:transparent;border:2px solid #00f5ff;color:#00f5ff;padding:12px 24px;border-radius:9999px;margin-left:15px;font-weight:600;">← Build Another CV</button>
    </div>
</div>

</body>
</html>