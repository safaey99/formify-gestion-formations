<?php
// Pied de page commun : ferme la mise en page ouverte par header.php
$mode_auth = !empty($layout_auth) || !isset($_SESSION['user_id']);
if ($mode_auth) { ?>
</main>
<?php } else { ?>
        </main>
    </div>
</div>
<?php } ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/formify.js"></script>
</body>
</html>
