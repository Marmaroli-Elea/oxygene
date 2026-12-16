</main>

<footer class="footer">
    <div class="footer__newsletter" id="newsletter">
        <div class="footer__newsletter-text">
            <p class="footer__eyebrow">Newsletter</p>
            <h2>Une bouffée d'air frais dans votre boîte mail !</h2>
            <p>Sorties organisées, conseils terrain et nouveautés produits : ne manquez rien de l'actualité outdoor.</p>
        </div>
        <form class="footer__newsletter-form" action="/newsletter-action.php" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="retour" value="<?= e($_SERVER['REQUEST_URI']) ?>">
            <label for="nl-email" class="sr-only">Votre adresse e-mail</label>
            <input type="email" id="nl-email" name="email" placeholder="Votre adresse e-mail" required>
            <button type="submit" class="btn btn--dark">S'inscrire</button>
        </form>
    </div>

        <div class="footer__menu">
        <div class="footer__branding">
            <a href="/" class="footer__logo"><img src="/assets/img/logo2.svg" alt="Oxygène, retour à l'accueil"></a>
            <p>Vêtements et accessoires outdoor, conçus en France depuis 2016, pour les passionnés de nature.</p>
            <div class="footer__social">
                <a href="#" aria-label="Facebook">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/></svg>
                </a>
                <a href="#" aria-label="Instagram">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 16 16" aria-hidden="true"><rect x="1.5" y="1.5" width="13" height="13" rx="3.8"/><circle cx="8" cy="8" r="3"/><circle cx="12" cy="4" r=".6" fill="currentColor" stroke="none"/></svg>
                </a>
                <a href="#" aria-label="TikTok">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3z"/></svg>
                </a>
            </div>
        </div>

        <div class="footer__links">
            <div class="footer__column">
                <h3>Boutique</h3>
                <ul>
                    <li><a href="/categorie.php?slug=vetements">Vêtements</a></li>
                    <li><a href="/categorie.php?slug=chaussures">Chaussures</a></li>
                    <li><a href="/categorie.php?slug=accessoires">Accessoires</a></li>
                </ul>
            </div>
            <div class="footer__column">
                <h3>Oxygène</h3>
                <ul>
                    <li><a href="/a-propos.php">À propos</a></li>
                    <li><a href="/a-propos.php#faq">FAQ</a></li>
                    <li><a href="/contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer__column">
                <h3>Mon espace</h3>
                <ul>
                    <li><a href="/compte.php">Mon compte</a></li>
                    <li><a href="/panier.php">Panier</a></li>
                    <li><a href="#newsletter">Newsletter</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer__bottom">
        <p>&copy; <?= date('Y') ?> Oxygène. Tous droits réservés.</p>
        <ul>
            <li><a href="/legal.php#mentions">Mentions légales</a></li>
            <li><a href="/legal.php#confidentialite">Politique de confidentialité</a></li>
            <li><a href="/legal.php#cgu">CGU</a></li>
            <li><a href="/legal.php#cgv">CGV</a></li>
            <li><a href="/legal.php#cookies">Gestion des cookies</a></li>
        </ul>
    </div>
</footer>

<script src="/assets/js/terrain.js"></script>
<script src="/assets/js/menu.js"></script>
</body>
</html>