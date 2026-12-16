</main>

<footer class="footer">
    <div class="footer__newsletter" id="newsletter">
        <div class="footer_newsletter-text">
            <p class="footer_eyebrow">Newsletter</p>
            <h2>Une bouffée d'air frais dans votre boîte mail !</h2>
            <p>Sorties organisées, conseils terrain et nouveautés produits : ne manquez rien de l'actualité outdoor.</p>
        </div>
        <form class="footer__newsletter-form" action="" method="post">
            <label for="nl-email" class="sr-only">Votre adresse e-mail</label>
            <input type="email" id="nl-email" name="email" placeholder="Votre adresse e-mail" required>
            <button type="submit" class="btn">S'inscrire</button>
        </form>
    </div>

    <div class="footer__menu">
        <div class="footer__branding">
            <a href="/" class="footer__logo"><img src="/assets/img/logo.png" alt="Oxygène, retour à l'accueil"></a>
            <p>Vêtements et accessoires outdoor, conçus en France depuis 2016, pour les passionnés de nature.</p>
            <div class="footer__social">
                <a href="#" aria-label="Facebook"><img src="/assets/img/facebook.png" alt=""></a>
                <a href="#" aria-label="TikTok"><img src="/assets/img/tiktok.png" alt=""></a>
                <a href="#" aria-label="Instagram"><img src="/assets/img/instagram.png" alt=""></a>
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

</body>
</html>