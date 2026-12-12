<?php
// S5, parcours A : seules les compétences 1, 2 et 6 sont évaluées.
// Chaque apprentissage critique (AC) = une grille d'évaluation + ses preuves.
if (!function_exists('ac_s5')) {
    // $grille : [non acquis[], en cours[], acquis[]]
    // $preuves : liste de [statut (acquis|cours|non), ressource, description HTML, image, PDF ou null]
    function ac_s5(string $id, string $titre, array $grille, array $preuves): void
    {
        $libelles = [['non', 'Non Acquis'], ['cours', "En cours d'acquisition"], ['acquis', 'Acquis']];
        echo '<div id="panel-S5-' . $id . '" class="ac-tableau">';
        echo '<h3 class="titre-ac">' . $titre . '</h3><div class="grille-bilan">';
        foreach ($libelles as $i => [$cle, $libelle]) {
            echo '<div class="cellule-statut statut-' . $cle . '"><span class="statut-label statut-label-' . $cle . '">' . $libelle . '</span><ul class="statut-items">';
            foreach ($grille[$i] as $point) echo '<li>' . $point . '</li>';
            echo '</ul></div>';
        }
        echo '</div>';
        foreach ($preuves as [$statut, $ressource, $description, $image]) {
            echo '<table class="tableau-preuves preuve-' . $statut . '"><tr class="ligne-preuve">';
            echo '<td class="cellule-ressources">' . $ressource . '</td>';
            echo '<td class="cellule-description">' . $description . '</td><td class="cellule-action">';
            if ($image && str_ends_with($image, '.pdf')) {
                echo '<a class="bouton-apercu" href="/Portfolio/assets/pdf/' . $image . '" target="_blank" rel="noopener"><i class="fas fa-file-pdf"> Preuve</i></a>';
            } elseif ($image) {
                echo '<button class="bouton-apercu" onclick="ouvrirImage(\'/Portfolio/assets/img/s5/' . $image . '\')"><i class="fas fa-eye"> Preuve</i></button>';
            }
            echo '</td></tr></table>';
        }
        echo '</div>';
    }
}
?>
<!-- C1 : Réaliser — Adapter des applications sur un ensemble de supports -->
<div id="panel-S5-1" class="bloc-3d masque">
    <?php
    ac_s5('C1-AC1', 'AC1 : Choisir et implémenter les architectures adaptées', [
        ['Architecture imposée sans justification', 'Tout dans un seul bloc, sans séparation des responsabilités'],
        ['Architecture choisie mais partiellement justifiée', 'Découpage en services ou en modules incomplet'],
        ['Architecture adaptée au besoin et justifiée', 'Services ou modules aux rôles clairs, qui communiquent par des interfaces définies'],
    ], [
        ['acquis', 'R5.A.09', '<strong>LogisticoTrain</strong> - une application découpée en plusieurs services', 'c1-architecture.png'],
        ['acquis', 'R5.A.05', '<strong>Révizo</strong> - navigateur, serveur et base de données', 'c1-revizo-schema.png'],
    ]);
    ac_s5('C1-AC2', 'AC2 : Faire évoluer une application existante', [
        ['Modifications qui cassent l\'existant', 'Pas de gestion des versions ni des données en place'],
        ['Évolution fonctionnelle, mais avec des régressions ou une perte de données possible'],
        ['Évolution versionnée (version N → N+1)', 'Données existantes préservées', 'Changements tracés dans Git'],
    ], [
        ['acquis', 'R5.A.09', '<strong>LogisticoTrain</strong> - passage d\'une version N à N+1 avec l\'ajout d\'une colonne dans la table rames', null],
    ]);
    ac_s5('C1-AC3', 'AC3 : Intégrer des solutions dans un environnement de production', [
        ['Déploiement manuel et non reproductible'],
        ['Déploiement scripté mais incomplet ou fragile'],
        ['Chaîne automatisée : vérification, tests et construction', 'Déploiement reproductible sur le serveur de production'],
    ], [
        ['acquis', 'R5.A.07', '<strong>LogisticoTrain</strong> - mise en ligne automatique, après vérification du code et tests', 'c1-pipeline.png'],
    ]);
    ?>
</div>

<!-- C2 : Optimiser — Analyser et optimiser des applications -->
<div id="panel-S5-2" class="bloc-3d masque">
    <?php
    ac_s5('C2-AC1', 'AC1 : Anticiper les résultats de diverses métriques (temps d\'exécution, occupation mémoire…)', [
        ['Aucune mesure ni estimation', 'Résultats constatés sans être expliqués'],
        ['Mesures réalisées, mais estimation approximative', 'Une seule mesure, sans répétition'],
        ['Résultat estimé avant la mesure, puis vérifié', 'Mesures répétées et écarts expliqués'],
    ], [
        ['cours', 'R5.A.10', '<strong>Redis</strong> - une mémoire rapide qui rend la lecture d\'un produit environ 10 fois plus rapide', 'c2-cache.png'],
    ]);
    ac_s5('C2-AC2', 'AC2 : Profiler, analyser et justifier le comportement d\'un code existant', [
        ['Comportement constaté sans être expliqué'],
        ['Analyse menée sur quelques cas, sans outil de profilage'],
        ['Comportement analysé avec des outils ou un protocole de test', 'Causes identifiées et choix justifiés'],
    ], [
        ['cours', 'R5.A.05', '<strong>Assistant IA</strong> - tests sur 5 questions et réglage du seuil de pertinence', 'c2-rag-eval.png'],
    ]);
    ac_s5('C2-AC3', 'AC3 : Choisir et utiliser des bibliothèques et méthodes dédiées au domaine d\'application', [
        ['Solution codée à la main alors qu\'une méthode éprouvée existe'],
        ['Bibliothèque utilisée sans adaptation au besoin'],
        ['Bibliothèque ou méthode choisie pour le domaine et adaptée au projet'],
    ], [
        ['acquis', 'R5.A.05', '<strong>Révizo</strong> - un assistant qui répond à partir des cours de l\'étudiant (RAG)', 'c2-rag-explication.png'],
    ]);
    ?>
</div>

<div id="panel-S5-3" class="bloc-3d masque"></div>
<div id="panel-S5-4" class="bloc-3d masque"></div>
<div id="panel-S5-5" class="bloc-3d masque"></div>

<!-- C6 : Collaborer — Manager une équipe informatique -->
<div id="panel-S5-6" class="bloc-3d masque">
    <?php
    ac_s5('C6-AC1', 'AC1 : Organiser et partager une veille numérique', [
        ['Pas de veille'],
        ['Veille ponctuelle, peu partagée'],
        ['Veille régulière, organisée et partagée avec l\'équipe'],
    ], [
        ['cours', 'R5.A.05', '<strong>Révizo</strong> - recherche sur les méthodes de révision (répétition espacée) et sur l\'IA (RAG)', null],
    ]);
    ac_s5('C6-AC2', 'AC2 : Identifier les enjeux de l\'économie de l\'innovation numérique', [
        ['Enjeux économiques ignorés'],
        ['Enjeux identifiés de façon générale'],
        ['Enjeux identifiés, débattus et reliés au quotidien'],
    ], [
        ['cours', 'R5.A.13', '<strong>Économie durable</strong> - débat en groupe sur les enjeux économiques actuels', 's5-economie-durable.pdf'],
    ]);
    ac_s5('C6-AC3', 'AC3 : Guider la conduite du changement informatique au sein d\'une organisation', [
        ['Changement imposé sans accompagnement'],
        ['Changement annoncé, mais peu préparé auprès des utilisateurs'],
        ['Changement préparé, annoncé et suivi auprès des utilisateurs'],
    ], [
        ['cours', 'R5.03', '<strong>Communication</strong> - plan de communication pour le lancement d\'une nouvelle application', 's5-compte-rendu-reunion.pdf'],
    ]);
    ac_s5('C6-AC4', 'AC4 : Accompagner le management de projet informatique', [
        ['Pas de suivi du projet'],
        ['Participation aux réunions, sans proposition'],
        ['Rôle défini, propositions et décisions suivies dans le planning'],
    ], [
        ['acquis', 'R5.03', '<strong>Communication</strong> - réunion de projet : rôles, décisions et planning', 's5-compte-rendu-reunion.pdf'],
    ]);
    ?>
</div>
