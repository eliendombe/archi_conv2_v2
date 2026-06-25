# Note de future mise à jour

Date prévue : À définir (Q3 2026)

Résumé
------
Cette note décrit les améliorations, corrections et changements prévus pour une prochaine version du projet archi_conv2_v2. Elle sert de plan de travail pour les contributeurs et les utilisateurs afin d'anticiper les modifications et préparer d'éventuelles migrations.

Fonctionnalités prévues
----------------------
- Amélioration des performances du traitement PHP : optimisation des boucles et réduction des appels I/O.
- Refactorisation du code pour séparer clairement la logique métier et la présentation.
- Ajout d'une interface de configuration (fichier .env ou config.php) pour centraliser les paramètres.
- Mise en place de tests unitaires de base (PHPUnit) pour les composants critiques.
- Ajout d'options de logging configurable (niveau, fichier/destination).

Corrections de bugs prévues
--------------------------
- Corriger les problèmes de gestion des erreurs lors du chargement des ressources externes.
- Fixer les fuites de mémoire potentielles identifiées lors de longues exécutions.
- Harmoniser le traitement des encodages (UTF-8) pour éviter les problèmes d'affichage.

Changements incompatibles (breaking changes)
--------------------------------------------
- Modification de la structure de configuration : si l'application lit actuellement des constantes définies en dur, il faudra migrer vers le nouveau fichier de configuration.
- Renommage de certaines fonctions utilitaires pour respecter la convention de nommage ; cela peut casser du code externe qui dépend de ces noms.

Guide de migration
------------------
- Sauvegarder la configuration actuelle avant mise à jour.
- Vérifier les appels aux fonctions utilitaires renommées et adapter le code si nécessaire.
- Exécuter la suite de tests (quand disponible) et valider le comportement en environnement de staging.

Priorités
---------
1. Stabiliser les points critiques (gestion des erreurs et mémoire).
2. Mettre en place la configuration centralisée.
3. Ajouter les tests unitaires pour garantir la non-régression.
4. Refactorisation progressive du code.

Estimation temporelle
---------------------
- Stabilisation et correctifs : 1–2 semaines.
- Configuration et logging : 3–5 jours.
- Tests unitaires initiaux : 1–2 semaines.
- Refactorisation : dépendra de la taille du code; itératif.

Notes pour les contributeurs
---------------------------
- Ouvrir des issues pour chaque fonctionnalité ou bug à traiter.
- Créer des branches de travail nommées feature/XXX ou fix/XXX.
- Rédiger des descriptions claires et des étapes de reproduction pour les bugs.

Contact
-------
Pour toute question ou proposition : ouvrir une issue ou contacter le mainteneur du dépôt.

Historique
----------
- 2026-06-25 : Création de la note initiale.
