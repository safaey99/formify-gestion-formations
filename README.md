# Formify – Gestion des formations en entreprise

Application web de gestion des formations en entreprise : planification des formations et des sessions, inscription des employés, suivi des présences et évaluation des participants.

**Technologies :** PHP (PDO) · MySQL · HTML · CSS · JavaScript

## Acteurs et fonctionnalités

| Acteur | Fonctionnalités |
|---|---|
| **Administrateur (RH)** | Gérer les utilisateurs et les rôles, créer les formations, planifier les sessions, valider les demandes d'inscription, suivre les inscriptions, consulter les statistiques |
| **Formateur** | Consulter ses sessions, gérer les participants, enregistrer les présences (présent / absent / excusé), évaluer les participants, déposer les supports |
| **Employé** | Consulter le catalogue, s'inscrire / annuler une inscription, consulter son historique, télécharger les supports |

## Comptes de test

Mot de passe de tous les comptes : `Test1234`

| Rôle | Email |
|---|---|
| Administrateur | admin@entreprise.test |
| Formateur | karim@entreprise.test / nadia@entreprise.test |
| Employé | youssef@entreprise.test, salma@entreprise.test, … |

## Structure

```
gestion-formations/
├── admin/        espace administrateur
├── formateur/    espace formateur
├── employe/      espace employé
├── config/       connexion à la base (PDO)
├── includes/     header, footer, authentification, fonctions
├── assets/       CSS, JS, médias
└── uploads/      supports de formation (accès direct interdit)
formations_entreprise.sql         création de la base + données de test
```

## Équipe

- Safae Youssfi
- Hiba Sabir
- Chaimae Oulhaj
- Fatima Id Mouh
- Bedia Mohamed salem Hamza 
