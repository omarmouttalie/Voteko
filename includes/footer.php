    <!--
        footer.php — the bottom of every HTML page.

        Every page includes header.php (which opens <html>, <head>, and <body>)
        and then ends with this file. footer.php closes </body> and </html>,
        completing the document structure. If you forgot to include this file
        the browser would receive an unclosed document, which can cause subtle
        layout and JavaScript bugs.
    -->
    <footer class="site-footer">
        <div class="footer-inner">
            <div>
                <!--
                    $basePath ?? '' — the ?? operator gives '' as a default if
                    $basePath was not set by the including page. This prevents a
                    PHP "undefined variable" notice on pages that never declared $basePath.
                    The empty string '' means links are relative to the current directory,
                    which is correct for root-level pages like index.php.
                -->
                <a class="brand footer-brand" href="<?= e($basePath ?? '') ?>index.php">
                    <img class="brand-logo" src="<?= e($basePath ?? '') ?>assets/voteko_logo.svg" alt="Voteko">
                </a>
            </div>
            <div class="footer-links">
                <a href="#">Voteko hackathon evaluation system</a>
            </div>
        </div>
    </footer>
</body>
</html>
