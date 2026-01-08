<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\VoyageSearch;
use app\models\Reservation;
use app\models\Voyage;

class VoyageController extends Controller
{
    /**
     * Affiche le formulaire de recherche et les résultats.
     */
    public function actionIndex()
    {
        // 1. Création de l'instance du modèle de recherche
        $searchModel = new VoyageSearch();
        $dataProvider = null;
        $message = 'Pret a rechercher un voyage.';
        $messageType = 'info';

        // 2. Si le formulaire est soumis 
        // On utilise load() pour remplir le modèle avec les données de la requête
        if ($searchModel->load(Yii::$app->request->get()) && $searchModel->validate()) {
            // 3. Si les données sont valides, on lance la recherche
            $dataProvider = $searchModel->search();
            if ($dataProvider->getCount() > 0) {
                $message = 'Voyages trouves.';
                $messageType = 'success';
            } else {
                $message = 'Aucun voyage trouve.';
                $messageType = 'warning';
            }

        }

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

        $this->view->params['notification'] = $message;
        $this->view->params['notificationType'] = $messageType;
        $this->view->params['showNotification'] = true;

        // 4. On rend la vue 'index' en lui passant le modèle et les résultats
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    /**
     * Action pour réserver un voyage.
     * @param int $id L'ID du voyage à réserver
     */
    public function actionReserver($id)
    {
        // 1. Vérifer si l'utilisateur est connecté
        if (Yii::$app->user->isGuest) {
            Yii::$app->session->setFlash('error', 'Vous devez être connecté pour réserver.');
            return $this->redirect(['site/login']);
        }

        // 2. Récupérer le voyage
        $voyage = Voyage::findOne($id);
        if (!$voyage) {
            throw new \yii\web\NotFoundHttpException("Le voyage demandé n'existe pas.");
        }

        // 3. Créer la réservation
        $reservation = new Reservation();
        $reservation->voyage = $voyage->id;
        $reservation->voyageur = Yii::$app->user->id; // L'internaute connecté
        $reservation->nbplaceresa = 1; // On réserve 1 place pour l'utilisateur

        if ($reservation->save()) {
            // Succès -> Vue de confirmation
            return $this->render('confirmation', [
                'reservation' => $reservation,
                'voyage' => $voyage,
            ]);
        } else {
            // Erreur
            Yii::$app->session->setFlash('error', 'Erreur lors de la réservation (peut-être plus de place ?).');
            return $this->redirect(['index']);
        }
    }
}
