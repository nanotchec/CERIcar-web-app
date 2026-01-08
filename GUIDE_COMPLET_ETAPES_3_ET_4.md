# GUIDE ULTRA COMPLET : ETAPES 3 & 4 (CODE REEL + ORAL)

Ce guide est base sur ton code actuel. Chaque explication donne l'extrait de code, ce qu'il fait, et comment il est utilise.

---

# 0) CE QUE LA PROF VERIFIE (CHECKLIST)

Etape 3 :
- template avec CSS (pas de HTML brut)
- formulaire depart + arrivee + nb personnes
- affichage des voyages directs
- affichage du cout total
- affichage des voyages complets (code couleur)
- bandeau de notification present dans le layout

Etape 4 :
- requete AJAX pour mettre a jour la vue sans recharger le layout
- resultats identiques a l'etape 3
- bandeau de notification mis a jour apres reponse AJAX

Regle de filtrage obligatoire :
- afficher tous les voyages dont la capacite totale >= nb voyageurs
- marquer "Complet" ceux dont les places restantes < nb voyageurs

---

# 1) MODELE : VoyageSearch (recherche)

Fichier : `models/VoyageSearch.php`

## 1.1 Regles de validation

Extrait :
```php
public function rules()
{
    return [
        [['depart', 'arrivee', 'nb_voyageurs'], 'required'],
        [['depart', 'arrivee'], 'trim'],
        [['depart', 'arrivee'], 'string'],
        [['nb_voyageurs'], 'integer', 'min' => 1],
    ];
}
```

Explication :
- les 3 champs sont obligatoires
- on supprime les espaces en trop
- nb voyageurs doit etre >= 1

Utilisation :
- `validate()` dans le controleur appelle ces regles avant de faire la recherche

## 1.2 Construction de la requete

Extrait :
```php
$query = Voyage::find()->joinWith(['trajetRelation' => function($q) {
    $q->from(['trajet' => 'fredouil.trajet']);
}]);

$subQuery = '(SELECT COALESCE(SUM(nbplaceresa), 0) FROM fredouil.reservation WHERE voyage = fredouil.voyage.id)';

$query->andFilterWhere(['ilike', 'trajet.depart', $this->depart])
      ->andFilterWhere(['ilike', 'trajet.arrivee', $this->arrivee]);

$query->andWhere(['>=', 'nbplacedispo', $this->nb_voyageurs]);

$query->orderBy(['tarif' => SORT_ASC]);
```

Explication :
- `joinWith` permet de filtrer sur les villes de la table Trajet
- `ilike` rend la recherche insensible a la casse
- la capacite totale doit etre >= nb voyageurs
- `orderBy` trie par tarif

Detail etape par etape :
- `Voyage::find()` cree une requete ActiveRecord de base sur la table voyage.
- `joinWith(['trajetRelation'...])` ajoute une jointure SQL avec la table trajet via la relation definie dans le modele Voyage.
- `from(['trajet' => 'fredouil.trajet'])` donne un alias explicite a la table trajet pour eviter les conflits de schema.
- `andFilterWhere(['ilike', ...])` n'ajoute le filtre que si le champ est rempli (pratique pour eviter une erreur si champ vide).
- `andWhere(['>=', 'nbplacedispo', $this->nb_voyageurs])` garde uniquement les voyages dont la capacite totale suffit.
- `orderBy(['tarif' => SORT_ASC])` trie les resultats par tarif croissant.

Utilisation :
- `search()` est appele par `actionIndex()` quand le formulaire est valide

Pourquoi c'est conforme :
- on affiche tous les voyages dont la capacite permet le nb demande
- le statut "Complet" est calcule dans la vue avec les places restantes

---

# 2) CONTROLEUR : VoyageController (HTML + AJAX)

Fichier : `controllers/VoyageController.php`

## 2.1 Action index (recherche)

Extrait :
```php
$searchModel = new VoyageSearch();
$dataProvider = null;
$message = 'Pret a rechercher un voyage.';
$messageType = 'info';

if ($searchModel->load(Yii::$app->request->get()) && $searchModel->validate()) {
    $dataProvider = $searchModel->search();
    if ($dataProvider->getCount() > 0) {
        $message = 'Voyages trouves.';
        $messageType = 'success';
    } else {
        $message = 'Aucun voyage trouve.';
        $messageType = 'warning';
    }
}
```

Explication :
- charge les GET du formulaire
- valide avec les regles du modele
- lance la recherche
- prepare un message pour le bandeau

Utilisation :
- quand on ouvre `/voyage/index`, on arrive ici

## 2.2 Reponse AJAX

Extrait :
```php
if (Yii::$app->request->isAjax) {
    Yii::$app->response->format = Response::FORMAT_JSON;
    return [
        'html' => $this->renderPartial('_results', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]),
        'message' => $message,
        'type' => $messageType,
    ];
}
```

Explication :
- si c'est AJAX, on renvoie JSON
- `html` contient la vue partielle des resultats
- `message` et `type` mettent a jour le bandeau

Utilisation :
- appele par le JS quand on soumet le formulaire

## 2.3 Bandeau en mode non-AJAX

Extrait :
```php
$this->view->params['notification'] = $message;
$this->view->params['notificationType'] = $messageType;
```

Explication :
- pour le rendu normal, le layout lit ces params

---

# 3) LAYOUT : bandeau de notification

Fichier : `views/layouts/main.php`

Extrait :
```php
$notificationMessage = $this->params['notification'] ?? 'Pret a rechercher un voyage.';
$notificationType = $this->params['notificationType'] ?? 'info';
?>
<div id="notification-banner" class="alert alert-<?= Html::encode($notificationType) ?>">
    <?= Html::encode($notificationMessage) ?>
</div>
```

Explication :
- le bandeau est dans le layout, visible sur toute l'app
- message par defaut s'il n'y a pas encore de recherche

Utilisation :
- en AJAX, le JS remplace le texte et la classe du bandeau

---

# 4) VUE PRINCIPALE : formulaire + AJAX

Fichier : `views/voyage/index.php`

## 4.1 Formulaire

Extrait :
```php
<?php $form = ActiveForm::begin([
    'action' => ['index'],
    'method' => 'get',
    'id' => 'search-form',
]); ?>
...
<?= $form->field($searchModel, 'depart')->textInput(['placeholder' => 'Ex: Paris']) ?>
<?= $form->field($searchModel, 'arrivee')->textInput(['placeholder' => 'Ex: Lyon']) ?>
<?= $form->field($searchModel, 'nb_voyageurs')->input('number', ['min' => 1, 'value' => 1]) ?>
```

Explication :
- formulaire GET standard (compatible sans JS)
- champs obligatoires : depart, arrivee, nb voyageurs

Utilisation :
- l'utilisateur saisit, puis soumet

## 4.2 Zone de resultats

Extrait :
```php
<div id="results-container">
    <?= $this->render('_results', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel,
    ]) ?>
</div>
```

Explication :
- cette zone est remplacee par le HTML recu en AJAX

## 4.3 AJAX

Extrait :
```js
$('#search-form').on('submit', function(e) {
    e.preventDefault();
    var form = $(this);
    $.ajax({
        url: 'index',
        type: 'GET',
        data: form.serialize(),
        dataType: 'json'
    }).done(function(response) {
        if (response && response.html !== undefined) {
            $('#results-container').html(response.html);
        }
        if (response && response.message) {
            updateNotification(response.message, response.type || 'info');
        }
    }).fail(function() {
        updateNotification('Erreur lors de la recherche.', 'danger');
    });
});
```

Explication :
- on bloque le submit classique
- on envoie la requete GET en AJAX
- on injecte le HTML recu
- on met a jour le bandeau

Utilisation :
- permet l'etape 4 : rechargement partiel seulement

---

# 5) VUE PARTIELLE : affichage des voyages

Fichier : `views/voyage/_results.php`

## 5.1 Calcul places restantes et complet

Extrait :
```php
$reservedPlaces = (int) $voyage->getReservations()->sum('nbplaceresa');
$placesRestantes = $voyage->nbplacedispo - $reservedPlaces;
$estComplet = $placesRestantes < $searchModel->nb_voyageurs;
$coutTotal = $voyage->tarif * $voyage->trajetRelation->distance * $searchModel->nb_voyageurs;
```

Explication :
- on calcule le nb de places deja reservees
- places restantes = capacite - reservations
- complet si places restantes < nb voyageurs demandes
- cout total = tarif * distance * nb voyageurs

Utilisation :
- respecte exactement la regle de filtrage de la prof

## 5.2 Affichage des infos

Extrait :
```php
Tarif unitaire : <?= $voyage->tarif ?> €/km<br>
Duree : <?= $voyage->trajetRelation->distance ?> minutes<br>
Capacite : <?= (int) $voyage->nbplacedispo ?> place(s)<br>
Places restantes : <?= (int) $placesRestantes ?> place(s)
```

Explication :
- on affiche le cout, la capacite et les places restantes

## 5.3 Badge complet et bouton reserver

Extrait :
```php
<?php if ($estComplet): ?>
    <span class="badge bg-danger">Complet / Pas assez de places</span>
<?php else: ?>
    <?= Html::a('Reserver', ['reserver', 'id' => $voyage->id], [
        'class' => 'btn btn-success btn-sm',
        'data' => [
            'confirm' => 'Etes-vous sur de vouloir reserver ce voyage ?',
            'method' => 'post',
        ],
    ]) ?>
<?php endif; ?>
```

Explication :
- si complet, on affiche un badge rouge
- sinon, on propose la reservation

---

# 6) QUESTIONS PROBABLES DE LA PROF

- Pourquoi `joinWith` ?
  "Pour filtrer sur les villes du Trajet."
- Pourquoi `ilike` ?
  "Recherche insensible a la casse."
- Pourquoi `ActiveDataProvider` ?
  "Yii l'utilise pour afficher une liste et paginer."
- Pourquoi afficher les complets ?
  "Exige : afficher tous les voyages avec capacite suffisante, et marquer ceux sans places restantes."
- Pourquoi AJAX ?
  "Etape 4 : mise a jour de la vue sans recharger le layout."
- Ou est le bandeau ?
  "Dans le layout `views/layouts/main.php` avec id `notification-banner`."
- Ou est la logique \"complet\" ?
  "Dans la vue partielle `_results.php` avec `placesRestantes < nb_voyageurs`."
- Pourquoi le formulaire est en GET ?
  "Pour voir les criteres dans l'URL et pouvoir relancer une recherche."
- Comment tu calcules le cout total ?
  "Tarif * distance * nb voyageurs."

---

# 7) MODIFS LIVE PROBABLES DEMANDEES A L'ORAL

1) Changer le message du bandeau

Extrait (dans `controllers/VoyageController.php`) :
```php
$message = 'Recherche terminee.';
$messageType = 'success';
```

2) Ajouter un champ (ex: heure ou date)

Extrait (dans `models/VoyageSearch.php`) :
```php
public $date;

public function rules()
{
    return [
        // ...
        [['date'], 'safe'],
    ];
}
```

Extrait (dans `views/voyage/index.php`) :
```php
<?= $form->field($searchModel, 'date')->input('date') ?>
```

Extrait (dans `models/VoyageSearch.php`, methode `search()`) :
```php
$query->andFilterWhere(['date' => $this->date]);
```

3) Mettre le cout en gras ou en couleur

Extrait (dans `views/voyage/_results.php`) :
```php
<strong class="text-primary">Cout total pour <?= $searchModel->nb_voyageurs ?> personne(s) : <?= number_format($coutTotal, 2) ?> €</strong>
```

4) Enlever le bouton reserver pour les complets

Extrait (dans `views/voyage/_results.php`) :
```php
<?php if ($estComplet): ?>
    <span class="badge bg-danger">Complet / Pas assez de places</span>
<?php else: ?>
    <?= Html::a('Reserver', ['reserver', 'id' => $voyage->id], ['class' => 'btn btn-success btn-sm']) ?>
<?php endif; ?>
```

5) Afficher les places restantes dans le resultat

Extrait (dans `views/voyage/_results.php`) :
```php
Places restantes : <?= (int) $placesRestantes ?> place(s)
```

6) Ajouter l'affichage d'une variable du Trajet (ex: distance)

Extrait (dans `views/voyage/_results.php`) :
```php
Distance : <?= (int) $voyage->trajetRelation->distance ?> km
```

---

# 8) TESTS MINIMUM A FAIRE DEVANT LA PROF

1) Ouvrir `/voyage/index` -> bandeau visible
2) Faire une recherche -> pas de reload complet
3) Verifier cout + capacite + places restantes
4) Verifier statut complet avec nb voyageurs eleve

---

# 9) BASE DE DONNEES : OU TROUVER LES INFOS

Schema utilise : `fredouil`

Tables principales du sujet :
- `fredouil.internaute`
- `fredouil.trajet`
- `fredouil.voyage`
- `fredouil.reservation`
- `fredouil.marquevehicule`
- `fredouil.typevehicule`

Comment lister les colonnes (si la prof demande \"quels champs ?\") :
```sql
SELECT column_name, data_type
FROM information_schema.columns
WHERE table_schema = 'fredouil' AND table_name = 'voyage';
```

Exemples utiles a l'oral :
```sql
-- Voir des internautes (login)
SELECT pseudo, pass FROM fredouil.internaute LIMIT 5;

-- Voir des trajets
SELECT id, depart, arrivee, distance FROM fredouil.trajet LIMIT 5;

-- Voir des voyages
SELECT id, trajet, conducteur, heuredepart, tarif, nbplacedispo FROM fredouil.voyage LIMIT 5;

-- Voir les reservations d'un voyage
SELECT voyage, SUM(nbplaceresa) AS places_reservees
FROM fredouil.reservation
GROUP BY voyage
LIMIT 5;
```

Lien modele / table (pour expliquer a la prof) :
- `Internaute` -> `fredouil.internaute`
- `Trajet` -> `fredouil.trajet`
- `Voyage` -> `fredouil.voyage`
- `Reservation` -> `fredouil.reservation`

# 10) PENSE-BETE AFFICHAGE (CHEMINS RELATIONS)

But : si la prof demande “affiche telle info”, tu sais directement quoi ecrire.

Voyage -> Trajet :
- Depart : `$voyage->trajetRelation->depart`
- Arrivee : `$voyage->trajetRelation->arrivee`
- Distance : `$voyage->trajetRelation->distance`
- Duree (1 km = 1 min) : `$voyage->trajetRelation->getDuree()`

Voyage -> Conducteur (Internaute) :
- Pseudo : `$voyage->conducteurRelation->pseudo`
- Nom : `$voyage->conducteurRelation->nom`
- Prenom : `$voyage->conducteurRelation->prenom`

Voyage -> Vehicule :
- Marque : `$voyage->marqueVehicule->marquev`
- Type : `$voyage->typeVehicule->typev`

Voyage -> Capacite / places :
- Capacite totale : `$voyage->nbplacedispo`
- Total reserve : `$voyage->getReservations()->sum('nbplaceresa')`
- Places restantes : `$voyage->nbplacedispo - $voyage->getReservations()->sum('nbplaceresa')`

Reservation -> Passager :
- Pseudo : `$reservation->passager->pseudo`

Reservation -> Voyage :
- Heure depart : `$reservation->voyageRelation->heuredepart`
- Trajet (ville depart/arrivee) : `$reservation->voyageRelation->trajetRelation->depart` / `$reservation->voyageRelation->trajetRelation->arrivee`

Exemple rapide a copier/coller (dans `_results.php`) :
```php
Distance : <?= (int) $voyage->trajetRelation->distance ?> km<br>
Conducteur : <?= Html::encode($voyage->conducteurRelation->pseudo) ?><br>
Marque : <?= Html::encode($voyage->marqueVehicule->marquev) ?><br>
Type : <?= Html::encode($voyage->typeVehicule->typev) ?>
```

Fin. Ce guide correspond strictement au code actuel du projet.
