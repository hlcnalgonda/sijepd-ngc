<?php include "header.php"; ?>
 <?php include "navbar.php"; ?>
   <?php include "hero.php"; ?>
   <?php include "news.php"; ?>

    
if (!function_exists('activeIndexSetting')) {
    function activeIndexSetting($conn, $key)
    {
        $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ? AND is_active = 1 LIMIT 1");
        if (!$stmt) {
            return '';
        }

        $stmt->bind_param('s', $key);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        return $row ? trim((string) $row['setting_value']) : '';
    }
}
$indexing_about = activeIndexSetting($conn, 'indexing_about');
?>
    

   <!--  <section id="home" class="hero d-flex align-items-center">
        <div class="container">
            <div class="col-lg-8">
                <span class="badge mb-3 p-2" style="background:var(--gold)">Advancing Research • Informing Policy</span>
                <h1 class="display-5 fw-bold">Evidence for Inclusive and Sustainable Development</h1>
                <p class="lead my-3">A platform for rigorous scholarship on economics, public policy and regional development across South India and beyond.</p>
                <a href="#about" class="btn btn-warning fw-semibold me-2"><i class="fa fa-book me-2"></i>Explore Journal</a>
                <a href="#contact" class="btn btn-outline-light fw-semibold"><i class="fa fa-paper-plane me-2"></i>Submit Manuscript</a>
            </div>
        </div>
    </section>-->

   

    <main>
        <section id="about" class="py-5">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <h2 class="section-title mb-4">About SIJEPD</h2><br>
                        <?php if ($indexing_about !== ''): ?>
                <span>                    
                    <?= htmlspecialchars($indexing_about, ENT_QUOTES, 'UTF-8') ?>
                </span>
            <?php endif; ?>    
                        <div class="row mt-4 text-center">
                            <div class="col-4"><i class="fa fa-users fa-2x text-warning"></i><h5 class="mt-2">Peer Reviewed</h5></div>
                            <div class="col-4"><i class="fa fa-globe fa-2x text-warning"></i><h5 class="mt-2">Global Reach</h5></div>
                            <div class="col-4"><i class="fa fa-line-chart fa-2x text-warning"></i><h5 class="mt-2">Policy Impact</h5></div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <img class="img-fluid rounded shadow" src="https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?auto=format&fit=crop&w=900&q=80" alt="Academic policy discussion">
                    </div>
                </div>
            </div>
        </section>

        <section id="editor-team" class="py-5">
            <div class="container">
                <h2 class="section-title mb-4">Editor Team</h2>
                <iframe id="editorialBoardFrame" src="editorial_board.php" title="Editorial Board" class="w-100 border-0" scrolling="no" style="display:block; width:100%; border:0; overflow:hidden;"></iframe>
                <script>
                    (() => {
                        const frame = document.getElementById('editorialBoardFrame');

                        function fitEditorialBoard() {
                            try {
                                const doc = frame.contentDocument;
                                if (!doc || !doc.documentElement) return;

                                doc.documentElement.style.setProperty('overflow', 'hidden', 'important');
                                doc.documentElement.style.setProperty('overflow-x', 'hidden', 'important');
                                if (doc.body) {
                                    doc.body.style.setProperty('overflow', 'hidden', 'important');
                                    doc.body.style.setProperty('overflow-x', 'hidden', 'important');
                                    doc.body.style.setProperty('max-width', '100%', 'important');
                                    doc.body.style.setProperty('box-sizing', 'border-box', 'important');
                                    doc.body.style.setProperty('margin', '0', 'important');
                                }

                                const height = Math.max(
                                    doc.documentElement.scrollHeight,
                                    doc.documentElement.offsetHeight,
                                    doc.body ? doc.body.scrollHeight : 0,
                                    doc.body ? doc.body.offsetHeight : 0
                                );
                                frame.style.height = height + 'px';
                            } catch (error) {
                                // The frame must be same-origin to measure its content.
                            }
                        }

                        frame.addEventListener('load', () => {
                            fitEditorialBoard();
                            try {
                                const doc = frame.contentDocument;
                                if (doc.body && window.ResizeObserver) {
                                    new ResizeObserver(fitEditorialBoard).observe(doc.body);
                                }
                                if (doc.body && window.MutationObserver) {
                                    new MutationObserver(fitEditorialBoard).observe(doc.body, {
                                        childList: true, subtree: true, attributes: true
                                    });
                                }
                                if (doc.fonts && doc.fonts.ready) doc.fonts.ready.then(fitEditorialBoard);
                            } catch (error) {
                                // The frame must be same-origin to observe its content.
                            }
                        });
                        window.addEventListener('resize', fitEditorialBoard);
                    })();
                </script>
            </div>
        </section>

        <section id="news" class="py-5" style="background:var(--light)">
            <div class="container">
                <h2 class="section-title mb-4">News & Updates</h2>
                <div class="row g-4">
                    <div class="col-md-4"><article class="card h-100"><div class="card-body"><div class="news-date mb-2"><i class="fa fa-calendar"></i> 15 July 2025</div><h5 class="card-title">Special Issue Call for Papers</h5><p>Contributions are invited on regional economic resilience and inclusive recovery.</p><a href="#" class="text-decoration-none">Read more <i class="fa fa-arrow-right"></i></a></div></article></div>
                    <div class="col-md-4"><article class="card h-100"><div class="card-body"><div class="news-date mb-2"><i class="fa fa-calendar"></i> 28 June 2025</div><h5 class="card-title">New Issue Released</h5><p>The latest issue explores fiscal federalism, labour markets and sustainable growth.</p><a href="#" class="text-decoration-none">Read more <i class="fa fa-arrow-right"></i></a></div></article></div>
                    <div class="col-md-4"><article class="card h-100"><div class="card-body"><div class="news-date mb-2"><i class="fa fa-calendar"></i> 10 June 2025</div><h5 class="card-title">Policy Roundtable</h5><p>Join researchers and practitioners for a dialogue on development policy priorities.</p><a href="#" class="text-decoration-none">Read more <i class="fa fa-arrow-right"></i></a></div></article></div>
                </div>
            </div>
        </section>

        <section id="notifications" class="py-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <h2 class="section-title mb-4">Notifications</h2>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between"><span><i class="fa fa-bullhorn text-warning me-2"></i>Call for papers – Issue 2025.2</span><small>Open</small></li>
                            <li class="list-group-item d-flex justify-content-between"><span><i class="fa fa-file-text-o text-warning me-2"></i>Updated author guidelines</span><small>Revised</small></li>
                            <li class="list-group-item d-flex justify-content-between"><span><i class="fa fa-calendar text-warning me-2"></i>Reviewer registration deadline</span><small>30 Aug</small></li>
                        </ul>
                    </div>
                    <aside class="col-lg-4 mt-4 mt-lg-0">
                        <div class="card p-3"><h5><i class="fa fa-info-circle text-warning me-2"></i>Journal Facts</h5><hr><p class="mb-2"><strong>Frequency:</strong> Quarterly</p><p class="mb-2"><strong>Review:</strong> Double-blind</p><p class="mb-0"><strong>Access:</strong> Open access</p></div>
                    </aside>
                </div>
            </div>
        </section>

        <section id="contact" class="contact-box py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <h2 class="mb-3">Contact & Submission</h2>
                        <p>Send an inquiry or manuscript submission to our editorial team.</p>
                        <p><i class="fa fa-map-marker me-2 text-warning"></i> South India, India</p>
                        <p><i class="fa fa-envelope me-2 text-warning"></i> editor@sijepd.org</p>
                        <p><i class="fa fa-phone me-2 text-warning"></i> +91 00000 00000</p>
                    </div>
                    <div class="col-lg-8">
                        <form id="contactForm" class="row g-3 bg-white p-4 rounded text-dark" novalidate>
                            <div class="col-md-6"><label class="form-label">Full Name *</label><input type="text" class="form-control" name="name" placeholder="Enter your full name" required><div class="invalid-feedback">Please enter your name.</div></div>
                            <div class="col-md-6"><label class="form-label">Email Address *</label><input type="email" class="form-control" name="email" placeholder="name@example.com" required><div class="invalid-feedback">Please enter a valid email.</div></div>
                            <div class="col-md-6"><label class="form-label">Subject *</label><input type="text" class="form-control" name="subject" placeholder="Submission or enquiry subject" required><div class="invalid-feedback">Please enter a subject.</div></div>
                            <div class="col-md-6"><label class="form-label">Type</label><select class="form-select" name="type"><option>General Enquiry</option><option>Manuscript Submission</option><option>Reviewer Application</option></select></div>
                            <div class="col-12"><label class="form-label">Message *</label><textarea class="form-control" name="message" rows="4" placeholder="Write your message here" required minlength="10"></textarea><div class="invalid-feedback">Please enter at least 10 characters.</div></div>
                            <div class="col-12"><button type="submit" class="btn btn-warning fw-semibold"><i class="fa fa-paper-plane me-2"></i>Send Message</button><span id="formStatus" class="ms-3 text-success"></span></div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php include "footer.php"; ?>
    
    <script>
        const form = document.getElementById('contactForm');
        form.addEventListener('submit', function(e){
            e.preventEventDefault = function(){};
            e.preventDefault();
            if (!form.checkValidity()) { e.stopPropagation(); form.classList.add('was-validated'); return; }
            document.getElementById('formStatus').textContent = 'Thank you. Your message has been received.';
            form.reset(); form.classList.remove('was-validated');
        });
    </script>
</body>
</html>
