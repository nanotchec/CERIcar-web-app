<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Modèle représentant un utilisateur de l'application (Internaute)
 * Mappe la table 'fredouil.internaute'
 */
class Internaute extends ActiveRecord implements IdentityInterface
{
    /**
     * Trouve une identite par son ID.
     *
     * @param string|int $id ID recherche
     * @return IdentityInterface|null identite correspondante ou null
     */
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    /**
     * Trouve une identite par jeton (non utilise ici).
     *
     * @param string $token jeton recherche
     * @return IdentityInterface|null identite correspondante ou null
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    /**
     * Trouve un utilisateur par pseudo.
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username)
    {
        return static::findOne(['pseudo' => $username]);
    }

    /**
     * @return int|string ID utilisateur courant
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @return string|null cle d'authentification (non utilisee ici)
     */
    public function getAuthKey()
    {
        return null;
    }

    /**
     * @param string $authKey
     * @return bool vrai si la cle est valide
     */
    public function validateAuthKey($authKey)
    {
        return false;
    }

    /**
     * Verifie le mot de passe.
     *
     * @param string $password mot de passe a verifier
     * @return bool vrai si le mot de passe correspond
     */
    public function validatePassword($password)
    {
        return sha1($password) === $this->pass;
    }
    /**
     * Nom de la table
     */
    public static function tableName()
    {
        return 'fredouil.internaute';
    }

    /**
     * Règles de validation
     */
    public function rules()
    {
        return [
            [['nom', 'prenom', 'pseudo', 'mail', 'pass'], 'required'],
            [['nom', 'prenom', 'pseudo', 'mail', 'pass', 'photo'], 'string'],
            [['permis'], 'string'], 
            [['mail'], 'email'],
            [['pseudo'], 'unique'],
        ];
    }

    /**
     * Récupère un internaute par son pseudo
     * 
     * @param string $pseudo Le pseudo de l'utilisateur
     * @return Internaute|null L'utilisateur trouvé ou null
     */
    public static function getUserByIdentifiant($pseudo)
    {
        return self::find()
            ->where(['pseudo' => $pseudo])
            ->one();
    }

    /**
     * Relation : Un internaute peut proposer plusieurs voyages (Conducteur)
     */
    public function getVoyagesProposes()
    {
        return $this->hasMany(Voyage::class, ['conducteur' => 'id']);
    }

    /**
     * Relation : Un internaute peut effectuer plusieurs réservations (Passager)
     */
    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyageur' => 'id']);
    }
}
