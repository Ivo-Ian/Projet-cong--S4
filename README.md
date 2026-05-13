






-++
+# ConGé App — Gestion des congés (CodeIgniter 4 + SQLite)

Projet complet de gestion de demandes de congé avec authentification multi-rôles.

---

## 📋 Stack technique

| Élément | Technologie |
|---------|-------------|
| Framework | CodeIgniter 4 (CI4) |
| Base de données | SQLite3 |
| Auth | Session CI4 native + `password_hash()` |
| CSRF | Activé globalement via filtre CI4 |
| Routing | Pattern PRG (Post-Redirect-Get) |

---

## 🚀 Installation

### Prérequis
- PHP 8.1+
- Extensions PHP : `sqlite3`, `intl`, `mbstring`, `json`
- Composer

### Étapes

```bash
# 1. Cloner / copier le projet
cd votre-dossier

# 2. Installer les dépendances CI4
composer require codeigniter4/framework

# 3. Copier les fichiers du projet dans app/, public/, etc.

# 4. Copier .env
cp .env.example .env   # ou renommer .env directement

# 5. Créer les dossiers writable
mkdir -p writable/{cache,logs,session,uploads}
chmod -R 777 writable/

# 6. Lancer les migrations (crée la base SQLite)
php spark migrate

# 7. Seeder — données de démo
php spark db:seed DatabaseSeeder

# 8. Lancer le serveur de dev
php spark serve
```

Accès : **http://localhost:8080**

---

## 👤 Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| **Admin** | admin@conge.mg | admin123 |
| **RH** | rh@conge.mg | rh123456 |
| **Employé 1** | employe1@conge.mg | emp123456 |
| **Employé 2** | employe2@conge.mg | emp123456 |

---

## 🗂 Structure du projet

```
app/
├── Config/
│   ├── Database.php      ← SQLite3
│   ├── Filters.php       ← Enregistrement AuthFilter
│   └── Routes.php        ← 3 groupes : employe | rh | admin
│
├── Controllers/
│   ├── Auth/
│   │   └── AuthController.php   ← Login / Logout
│   ├── Admin/
│   │   └── DashboardController.php
│   ├── Rh/
│   │   └── DashboardController.php
│   └── Employe/
│       └── DashboardController.php
│
├── Filters/
│   └── AuthFilter.php    ← Vérifie session + rôle
│
├── Models/
│   ├── EmployeModel.php
│   ├── CongeModel.php
│   ├── SoldeModel.php
│   └── DepartementModel.php
│
├── Views/
│   ├── auth/
│   │   └── login.php     ← Page de connexion avec boutons démo
│   ├── layouts/
│   │   └── app.php       ← Layout partagé + sidebar colorée par rôle
│   ├── admin/
│   │   └── dashboard.php
│   ├── rh/
│   │   └── dashboard.php
│   └── employe/
│       └── dashboard.php
│
└── Database/
    ├── Migrations/       ← Ordre : departements → types_conge → employes → soldes → conges
    └── Seeds/
        └── DatabaseSeeder.php
```

---

## 🔐 Sécurité

- **Mots de passe** : `password_hash()` / `password_verify()` (bcrypt)
- **CSRF** : activé sur tous les formulaires POST via filtre global
- **AuthFilter** : vérifie `session('logged_in')` et `session('role')` avant chaque route protégée
- **Rôles isolés** : groupes de routes séparés `/employe`, `/rh`, `/admin`
- **Comptes désactivés** : le champ `actif` bloque la connexion si = 0

---

## 📐 Logique métier (implémentée dans les Models)

- **Calcul nb_jours** : `CongeModel::calculerJoursOuvrables()` — exclut week-ends
- **Soldes** : `SoldeModel::deduire()` et `restituer()` — gestion automatique lors de l'approbation/refus/annulation
- **Pattern PRG** : tous les formulaires POST redirigent avec flashdata

---

## 🔄 Prochaines étapes (à développer)

- [ ] Formulaire de création de demande de congé (`Employe\CongeController`)
- [ ] Traitement RH (approuver/refuser avec commentaire)
- [ ] Gestion CRUD employés par l'admin
- [ ] Gestion des types de congé et départements
- [ ] Calendrier visuel des absences
- [ ] Export PDF/Excel des rapports


composer require codeigniter4/framework
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve