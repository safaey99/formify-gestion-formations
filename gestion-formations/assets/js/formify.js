// Formify – interactions légères (menu mobile + recherche dans la page)
(function () {
    var sidebar = document.getElementById('sidebar');
    var backdrop = document.getElementById('sidebar-backdrop');
    var toggle = document.getElementById('sidebar-toggle');

    function fermer() {
        if (!sidebar) return;
        sidebar.classList.remove('open');
        backdrop.classList.remove('show');
    }
    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            backdrop.classList.toggle('show');
        });
        backdrop.addEventListener('click', fermer);
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') fermer(); });
    }

    // Bureau : clic sur « Formify » = déplier / replier le menu (icônes seules par défaut)
    var marque = document.getElementById('sidebar-brand');
    if (marque) {
        marque.addEventListener('click', function (e) {
            if (window.matchMedia('(min-width: 992px)').matches) {
                e.preventDefault();
                var ouvert = document.documentElement.classList.toggle('sb-open');
                try { localStorage.setItem('formify-menu', ouvert ? 'open' : 'closed'); } catch (err) {}
            }
        });
    }

    // La barre de recherche filtre les lignes des tableaux et les demandes affichés sur la page
    var champ = document.getElementById('recherche-page');
    if (champ) {
        champ.addEventListener('input', function () {
            var q = champ.value.trim().toLowerCase();
            document.querySelectorAll('.card-table tbody tr, .demande').forEach(function (ligne) {
                ligne.style.display = (q === '' || ligne.textContent.toLowerCase().indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }
})();
