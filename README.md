# 📝 Taskify — Gestion de tâches multiutilisateurs

![Screenshot](assets/screenshots/screenshot.png)

## 🌟 Présentation

**Taskify** est une application web moderne destinée à la **gestion collaborative de tâches**.
Elle permet d'organiser efficacement le travail, de collaborer en équipe et de suivre l'évolution des tâches en temps réel.

Cette application a été développée dans le cadre de mon **projet de Mémoire de Licence**, intitulé :

> **Étude comparative des performances entre un serveur web traditionnel et un serveur web basé sur le Cloud.**

Elle a été déployée à la fois :

* sur un **serveur local** (VirtualBox / LAMP)
* sur une **instance Cloud AWS EC2**

…afin d’analyser ses performances dans deux environnements différents pour une comparaison équitable entre les 2 environnement avec l'utilisation de l'outil (JMeter).

---

## ⚙️ Stack Technique

* **Backend :** PHP
* **Base de données principale :** MySQL (`taskify`)
* **Fallback :** SQLite (`database/taskify.db`)
* **Frontend :** JavaScript + Bootstrap 5
* **Outils :** AJAX, JSON, Session-based Auth

---

## 🚀 Fonctionnalités principales

### 📌 Gestion des tâches

Créez, organisez et suivez vos tâches en toute simplicité.

* Priorités
* Échéances
* Assignation des membres
* Statuts personnalisés

### 🤝 Collaboration

Travaillez en équipe sur vos projets.

* Ajout de membres
* Commentaires
* Fichiers
* Historique des activités

### 🔔 Notifications

Recevez des alertes en temps réel pour :

* modifications des tâches
* nouveaux commentaires
* échéances importantes

---

## 🛠️ Installation & Déploiement

### ✔️ Mode Automatique : LAMP Installer

Le script suivant configure automatiquement tout le serveur :

* installation des services LAMP
* création de l’utilisateur MySQL
* configuration de la base `taskify`
* réglages VirtualHost Apache
* activation avec `a2ensite`

📄 **Script :** `lamp_server.sh`

Exécution :

```bash
sudo bash lamp_server.sh
```

### ✔️ Mode Manuel (Base de données)

Un script est fourni pour créer manuellement la base et les tables :

📄 **Script :** `database/create-db.php`

Exécution :

```bash
php database/create-db.php
```

---

## 📂 Structure du projet

```
Taskify/
│── assets/
│   └── screenshots/screenshot.png
│── database/
│   ├── taskify.db
│   └── create-db.php
│── lamp_server.sh
│── index.php
│── config.php
│── ...
```

---

## 🎓 Projet académique

Ce projet a été entièrement réalisé dans le cadre de mon **Mémoire de Licence**, pour comparer les performances applicatives entre :

* un serveur **web traditionnel** (LAMP local)
* un serveur **cloud** (AWS EC2)

---

#### Auteur
Aliou Mbengue (@aliou90) | Développeur Full-stack

Contact: mbengue.tech@gmail.com

