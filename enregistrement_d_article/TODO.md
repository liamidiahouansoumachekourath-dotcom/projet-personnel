<!-- @format -->

# TODO - vente_js refactor

## Étape 1 — Reconstruction arborescence

- [x] Créer `vente_js/` avec sous-dossiers (public/css/images/produits, pages, actions, includes, config)
- [x] Déplacer les fichiers pages PHP existants dans `vente_js/pages/` (index, shop, panier, commander, facture, mes_commandes, paiement, voirclient, liste_articles, liste_users)
- [ ] Corriger tous les chemins `href/src/require/include` après déplacement (liens relatifs)

## Étape 2 — UI bleu/blanc “Alibaba-like”

- [ ] Centraliser la palette (bleu/blanc) dans un CSS unique (theme)
- [ ] Remplacer les styles inline/redondants de `shop.php`, `panier.php`, `index.php` par classes CSS
- [ ] Rendre toutes les pages responsive (grille produits, navbar, formulaires)

## Étape 3 — Images produits

- [ ] Créer `vente_js/public/images/produits/`
- [ ] Modifier `shop.php` (et autres si besoin) pour afficher les images (fallback si fichier absent)

## Étape 4 — Unicité email user + client

- [ ] Vérifier la colonne email dans la table `user`
- [ ] Ajouter une contrainte applicative: refuser email déjà utilisé dans l’autre table
- [ ] (Optionnel) Ajuster SQL de création/patch pour contrainte unique si possible

## Étape 5 — Nettoyage & redondances

- [ ] Extraire header/nav commun dans `includes/`
- [ ] Unifier utilitaires CSRF/sanitize si dupliqués

## Étape 6 — Tests

- [ ] Tester navigation du front (login → shop → panier → commander → paiement)
- [ ] Tester inscription user et client (emails doublons)
- [ ] Vérifier rendu responsive (mobile/desktop)
