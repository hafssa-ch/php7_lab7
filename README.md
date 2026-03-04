# PhpProject7

Application web développée en PHP suivant une architecture MVC, utilisant Composer pour l’autoloading (PSR-4).

---

## 📌 Prérequis

* PHP >= 8.0
* Composer
* XAMPP ou serveur local équivalent

---

## ⚙️ Installation

1. Cloner le projet :

```bash
git clone <url-du-projet>
cd PhpProject7
```

2. Installer les dépendances :

```bash
composer install
```

3. Générer l’autoload (si nécessaire) :

```bash
composer dump-autoload
```

---

## 🚀 Lancer le projet

### Option 1 : Serveur PHP intégré

```bash
php -S localhost:8000 -t public
```

Puis ouvrir :

```
http://localhost:8000
```

---

### Option 2 : Avec XAMPP

1. Démarrer Apache depuis le panneau XAMPP
2. Placer le projet dans :

```
C:\xampp\htdocs\
```

3. Ouvrir dans le navigateur :

```
http://localhost/PhpProject7/public
```

---

## 📂 Structure du projet

```
PhpProject7/
│
├── public/           # Point d’entrée (index.php)
├── src/              # Code source (Controllers, Models, etc.)
├── views/           
└── test_routes.md
```

---
<img width="910" height="421" alt="image" src="https://github.com/user-attachments/assets/84fa184f-ff98-4c6c-9664-133cf6f5d9d9" />


