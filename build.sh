#!/usr/bin/env bash
# Génère une version statique (HTML) du portfolio dans _site/, pour GitHub Pages.
# Les pages restent écrites en PHP : chaque page est rendue une fois par PHP,
# puis les liens du menu (home, competences…) pointent vers les fichiers .html.
# Le site est servi sous /Portfolio/ (nom du dépôt), comme les chemins absolus des images.
set -euo pipefail
cd "$(dirname "$0")"

SORTIE=_site
PAGES=(home competences projets parcours contact)

rm -rf "$SORTIE"
mkdir -p "$SORTIE"
cp -r css js assets "$SORTIE"/
touch "$SORTIE/.nojekyll"

for page in "${PAGES[@]}"; do
    fichier="$page.html"
    [ "$page" = home ] && fichier=index.html
    php -r '$_GET["page"] = $argv[1]; include "index.php";' "$page" > "$SORTIE/$fichier"
done

# Liens internes : "home" → index.html, "competences" → competences.html, etc.
sed -i -E \
    -e 's/href="home"/href="index.html"/g' \
    -e 's/href="(competences|projets|parcours|contact)"/href="\1.html"/g' \
    "$SORTIE"/*.html

echo "Site statique généré dans $SORTIE/ (${#PAGES[@]} pages)"
