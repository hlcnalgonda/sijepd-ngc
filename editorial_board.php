<?php
require_once __DIR__ . '/config.php';



$sql = "SELECT id, full_name, designation, workplace, photo_path
        FROM editorial_team
        WHERE is_active = 1
        ORDER BY sort_order ASC, id ASC";
$result = $conn->query($sql);
$members = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
if ($result) {
    $result->free();
}

function teamEsc(?string $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        :root{--navy:#123b5d;--gold:#d9a441;--light:#f4f7fa}body{font-family:Segoe UI,Tahoma,sans-serif;color:#263746} .topbar{background:#092d48;color:#fff;font-size:.86rem}.topbar a{color:#fff;text-decoration:none}.header-wrap{background:#fff;border-bottom:4px solid var(--gold)}.brand-logo{width:76px;height:76px;border-radius:50%;background:var(--navy);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.35rem;border:3px solid var(--gold)}.site-title{color:var(--navy);font-family:Georgia,serif;font-weight:700}.ticker{background:#eef3f7;border-left:5px solid var(--gold)}.ticker-label{background:var(--navy);color:#fff}.hero{background:linear-gradient(rgba(9,45,72,.82),rgba(9,45,72,.82)),url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80') center/cover;color:#fff;min-height:390px}.hero h1{font-family:Georgia,serif}.nav-link{font-weight:600;color:#fff!important}.navbar{background:var(--navy)}.section-title{color:var(--navy);border-bottom:3px solid var(--gold);display:inline-block;padding-bottom:.35rem}.card{border:none;box-shadow:0 4px 18px rgba(0,0,0,.08)}.news-date{color:#a36d00;font-size:.82rem}.contact-box{background:var(--navy);color:#fff}.form-control:focus{border-color:var(--gold);box-shadow:0 0 0 .2rem rgba(217,164,65,.25)}footer{background:#092d48;color:#fff}.social a{color:#fff;margin-right:14px;font-size:1.25rem}.marquee-cell{overflow:hidden}.marquee{display:inline-block;white-space:nowrap;animation:scroll 25s linear infinite}@keyframes scroll{from{transform:translateX(100%)}to{transform:translateX(-100%)}}@media(max-width:767px){.marquee{animation-duration:18s}.hero{min-height:330px}.brand-logo{width:60px;height:60px}.site-title{font-size:1.25rem}}
    </style>


<?php if (empty($members)): ?>
    <div class="text-center text-muted py-4">No editorial team members listed.</div>
<?php else: ?>
    <style>
        .editorial-card {
            overflow: hidden;
            border: 5px solid #4aa5c7;
            border-radius: 18px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.28);
        }
        .editorial-card .editorial-photo {
            width: 60%;
            height: 60%;
            align-self: center;
            object-position: top center;
        }
        .editorial-card .editorial-photo-placeholder {
            width: 60%;
            height: 180px;
            align-self: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8a9aa5;
            background: #eef3f6;
            border-radius: 0 0 50% 50%;
        }
        .editorial-card .editorial-photo-placeholder i {
            font-size: 5rem;
        }
        .editorial-card .editorial-info {
            min-height: 104px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #fff;
            background: linear-gradient(135deg, var(--team-color, #1f9a68), #164d66);
            border-top: 3px solid rgba(255, 255, 255, 0.7);
        }
        .editorial-card .designation {
            margin: 0 0 2px;
            font-size: 0.86rem;
            font-weight: 600;
        }
        .editorial-card .member-name {
            margin: 0 0 2px;
            font-size: 1.12rem;
            line-height: 1.2;
        }
        .editorial-card .workplace {
            margin: 0;
            font-size: 0.82rem;
            line-height: 1.25;
        }
    </style>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 justify-content-center px-md-2">
        <?php
        $teamColors = ['#269d73', '#b24f79', '#4d7394', '#c18a38', '#6756a4', '#197f8e'];
        $teamIndex = 0;
        ?>
        <?php foreach ($members as $member): ?>
            <?php
            $photo = trim((string) ($member['photo_path'] ?? ''));
            $teamColor = $teamColors[$teamIndex % count($teamColors)];
            $teamIndex++;
            ?>
            <div class="col">
                <div class="card editorial-card h-100 text-center" style="--team-color: <?= $teamColor ?>;">
                    <?php if ($photo !== ''): ?>
                        <img
                            src="<?= teamEsc($photo) ?>"
                            alt="<?= teamEsc($member['full_name']) ?>"
                            class="editorial-photo"
                        >
                    <?php else: ?>
                        <div class="editorial-photo-placeholder" role="img" aria-label="<?= teamEsc($member['full_name']) ?>">
                            <i class="fa fa-user" aria-hidden="true"></i>
                        </div>
                    <?php endif; ?>
                    <div class="editorial-info px-2 py-2">
                        <p class="designation"><?= teamEsc($member['designation']) ?></p>
                        <h5 class="member-name fw-bold"><?= teamEsc($member['full_name']) ?></h5>
                        <p class="workplace"><?= teamEsc($member['workplace']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>