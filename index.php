<?php
$pageTitle = 'Voteko | Hackathon Evaluation Platform';
$basePath = '';
$activePage = 'home';
include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-main hero" id="home">
        <div>
            <span class="badge"><?= svg_icon('shield') ?> Hackathon Evaluation Platform</span>
            <h1>Evaluate. Rank. <span class="accent-text">Recognize Excellence.</span></h1>
            <p>
                Voteko centralizes project evaluation, automates score calculations,
                and generates transparent rankings through a structured multi-phase judging process.
            </p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="login.php">Get Started <?= svg_icon('arrow') ?></a>
                <a class="btn btn-ghost" href="leaderboard.php">View Leaderboard</a>
            </div>
        </div>

        <div class="dashboard-preview" aria-label="Voteko dashboard preview">
            <div class="preview-top">
                <div>
                    <strong>Project Management</strong>
                    <small>Live evaluation overview</small>
                </div>
                <span class="badge-status">Active</span>
            </div>
            <div class="preview-grid">
                <div class="preview-sidebar">
                    <div class="preview-pill active"></div>
                    <div class="preview-pill"></div>
                    <div class="preview-pill"></div>
                    <div class="preview-pill"></div>
                </div>
                <div class="preview-content">
                    <div class="metric-row">
                        <div class="metric">
                            <span>Teams</span>
                            <strong>128</strong>
                        </div>
                        <div class="metric">
                            <span>Avg Score</span>
                            <strong>74%</strong>
                        </div>
                        <div class="metric">
                            <span>Judges</span>
                            <strong>42</strong>
                        </div>
                    </div>
                    <div class="preview-table">
                        <div><span></span><span></span><span></span></div>
                        <div><span></span><span></span><span></span></div>
                        <div><span></span><span></span><span></span></div>
                        <div><span></span><span></span><span></span></div>
                        <div><span></span><span></span><span></span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="page-main section" id="features">
        <div class="section-heading">
            <h2>Professional judging without spreadsheet chaos.</h2>
            <p>Clean tools for organizers, committee members, recruiters, and jury teams.</p>
        </div>

        <div class="bento-grid">
            <article class="bento-card wide">
                <?= svg_icon('folder') ?>
                <div>
                    <h3>Project Management</h3>
                    <p>Add teams, upload project visuals, attach demo links, and track every submission in one dashboard.</p>
                </div>
            </article>
            <article class="bento-card small dark-card">
                <?= svg_icon('calculator') ?>
                <div>
                    <h3>Multi-Phase Evaluation</h3>
                    <p>Separate committee and recruiter judging with criteria tailored to each phase.</p>
                </div>
            </article>
            <article class="bento-card small accent-card">
                <?= svg_icon('trophy') ?>
                <div>
                    <h3>Automated Scoring</h3>
                    <p>Totals are calculated instantly and stored only when every criterion is complete.</p>
                </div>
            </article>
            <article class="bento-card medium">
                <?= svg_icon('trophy') ?>
                <div>
                    <h3>Leaderboard</h3>
                    <p>Final rankings combine both evaluation phases and sort teams automatically.</p>
                </div>
            </article>
            <article class="bento-card medium">
                <?= svg_icon('users') ?>
                <div>
                    <h3>Role-Based Access</h3>
                    <p>Admins, committee judges, and recruiters each see the workspace they need.</p>
                </div>
            </article>
            <article class="bento-card wide">
                <?= svg_icon('shield') ?>
                <div>
                    <h3>Evaluation Validation</h3>
                    <p>JavaScript and PHP validation prevent incomplete evaluations from affecting the ranking.</p>
                </div>
            </article>
        </div>
    </section>

    <section class="section band" id="how-it-works">
        <div class="section-inner">
            <div class="section-heading">
                <h2>The Voteko workflow.</h2>
                <p>Five simple steps move a hackathon from submissions to a transparent final ranking.</p>
            </div>

            <div class="bento-grid">
                <article class="bento-card small">
                    <span class="step-number">01</span>
                    <div>
                        <h3>Register Projects</h3>
                        <p>Admins create team cards with project details, demo links, and images.</p>
                    </div>
                </article>
                <article class="bento-card small">
                    <span class="step-number">02</span>
                    <div>
                        <h3>Committee Evaluation</h3>
                        <p>Committee members evaluate innovation, quality, teamwork, and documentation.</p>
                    </div>
                </article>
                <article class="bento-card small">
                    <span class="step-number">03</span>
                    <div>
                        <h3>Recruiter Evaluation</h3>
                        <p>Recruiters score technical depth, presentation quality, and employability signals.</p>
                    </div>
                </article>
                <article class="bento-card medium">
                    <span class="step-number">04</span>
                    <div>
                        <h3>Automatic Scoring</h3>
                        <p>Phase totals are calculated server-side and kept consistent with the interface.</p>
                    </div>
                </article>
                <article class="bento-card medium dark-card">
                    <span class="step-number">05</span>
                    <div>
                        <h3>Leaderboard Ranking</h3>
                        <p>The final leaderboard ranks all teams from highest combined score to lowest.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="page-main section">
        <div class="section-heading">
            <h2>Who uses Voteko?</h2>
            <p>Designed for the people who make hackathon judging reliable, fair, and fast.</p>
        </div>
        <div class="bento-grid">
            <?php
            $audiences = ['Organizers', 'Trainers', 'Committee Members', 'Recruiters', 'Jury Members'];
            foreach ($audiences as $index => $audience):
            ?>
                <article class="bento-card <?= $index === 0 ? 'wide' : 'small' ?>">
                    <?= svg_icon($index === 3 ? 'briefcase' : 'users') ?>
                    <div>
                        <h3><?= e($audience) ?></h3>
                        <p>Clear access to the information and scoring tools needed for each judging responsibility.</p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="page-main section" id="evaluation-workflow">
        <div class="split-section">
            <div class="image-panel">
                <img src="assets/evaluate.svg" alt="Judges evaluating hackathon projects">
            </div>
            <div>
                <div class="section-heading">
                    <h2>Built to replace fragile judging workflows.</h2>
                </div>
                <p class="muted">
                    Hackathons move quickly, but scoring should still be structured and auditable.
                    Voteko gives organizers a clear system for collecting evaluations, validating every criterion,
                    and ranking projects without manual formulas.
                </p>
                <div class="check-list">
                    <div class="check-item"><?= svg_icon('check') ?><span><strong>Structured evaluation:</strong> every judge follows the same criteria.</span></div>
                    <div class="check-item"><?= svg_icon('check') ?><span><strong>Transparent scoring:</strong> phase totals stay visible to administrators.</span></div>
                    <div class="check-item"><?= svg_icon('check') ?><span><strong>Live rankings:</strong> the leaderboard updates from saved scores.</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="page-main cta-section">
        <div class="cta-panel">
            <div>
                <h2>Ready to Evaluate Smarter?</h2>
                <p>Start with the admin dashboard, add your teams, and let judges score cleanly.</p>
            </div>
            <a class="btn btn-primary" href="login.php">Start Now <?= svg_icon('arrow') ?></a>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
