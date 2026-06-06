# 🚀 PLAN D'ACTION - TRANSFORMATION EN E-COMMERCE PROFESSIONNEL

**Objectif:** Transformer la plateforme actuelle en un vrai e-commerce fonctionnel, sécurisé et scalable

---

## PHASE 1: SÉCURITÉ IMMÉDIATE ⚠️

### Durée: 1-2 jours | Priorité: CRITIQUE

#### Tâche 1.1: Créer Configuration Centralisée
**Fichier:** `config/database.php`
```php
<?php
// Charger variables d'environnement
$dotenv_path = __DIR__ . '/../.env';
if (file_exists($dotenv_path)) {
    $lines = file($dotenv_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') === false) {
            [$key, $value] = explode('=', $line, 2);
            putenv(trim($key) . '=' . trim($value));
        }
    }
}

// Configuration BD
$config = [
    'db' => [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'user' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'database' => getenv('DB_NAME') ?: 'essaiebdd',
        'charset' => 'utf8mb4'
    ],
    'app' => [
        'name' => 'Ma Boutique',
        'env' => getenv('APP_ENV') ?: 'development',
        'debug' => getenv('APP_DEBUG') === 'true'
    ]
];

return $config;
?>
```

**Fichier:** `.env.example`
```
DB_HOST=localhost
DB_USER=shop_user
DB_PASSWORD=secure_password_here
DB_NAME=essaiebdd
APP_ENV=development
APP_DEBUG=false
JWT_SECRET=your_secret_key_here
SESSION_TIMEOUT=1800
```

#### Tâche 1.2: Créer Classe de Connexion BD Sécurisée
**Fichier:** `src/Database.php`
```php
<?php
namespace App;

class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        $config = require __DIR__ . '/../config/database.php';
        $db_config = $config['db'];
        
        $this->connection = new \mysqli(
            $db_config['host'],
            $db_config['user'],
            $db_config['password'],
            $db_config['database']
        );
        
        if ($this->connection->connect_error) {
            error_log("Erreur BD: " . $this->connection->connect_error);
            die("Erreur de connexion");
        }
        
        $this->connection->set_charset($db_config['charset']);
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function query($sql, $params = [], $types = '') {
        $stmt = $this->connection->prepare($sql);
        if (!$stmt) {
            throw new \Exception("Erreur SQL: " . $this->connection->error);
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        return $stmt;
    }
}
?>
```

#### Tâche 1.3: Ajouter CSRF Protection
**Fichier:** `src/Security/Csrf.php`
```php
<?php
namespace App\Security;

class Csrf {
    public static function generateToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    public static function validateToken($token) {
        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    public static function renderInput() {
        return '<input type="hidden" name="csrf_token" value="' . 
               htmlspecialchars(self::generateToken()) . '">';
    }
}
?>
```

#### Tâche 1.4: Sécuriser Sessions
**Fichier:** `src/Session.php`
```php
<?php
namespace App;

class Session {
    private const TIMEOUT = 1800; // 30 min
    
    public static function start() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_set_cookie_params([
                'httponly' => true,
                'secure' => isset($_SERVER['HTTPS']),
                'samesite' => 'Strict'
            ]);
            session_start();
        }
        
        self::checkTimeout();
    }
    
    private static function checkTimeout() {
        if (isset($_SESSION['last_activity'])) {
            $elapsed = time() - $_SESSION['last_activity'];
            if ($elapsed > self::TIMEOUT) {
                session_destroy();
                header("Location: index.php?msg=timeout");
                exit;
            }
        }
        $_SESSION['last_activity'] = time();
    }
    
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }
    
    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }
    
    public static function destroy() {
        session_destroy();
        setcookie(session_name(), '', time() - 3600);
    }
}
?>
```

---

## PHASE 2: REFACTORISATION ARCHITECTURE 🏗️

### Durée: 3-5 jours | Priorité: HAUTE

#### Tâche 2.1: Unifier Authentification
**Problème:** user vs client séparé
**Solution:** Une seule table `users` avec rôles

**Migration SQL:**
```sql
-- 1. Créer nouvelle table utilisateurs
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    ville VARCHAR(100),
    age INT,
    role ENUM('client', 'admin') DEFAULT 'client',
    status ENUM('actif', 'inactif', 'suspendu') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Copier données client → users
INSERT INTO users (username, email, password, nom, prenom, telephone, adresse, ville, age, role)
SELECT 
    LOWER(CONCAT(prenom, '.', nom)),
    mail,
    SHA2('default_password_change_me', 256),
    nom,
    prenom,
    NULL,
    adresse,
    ville,
    age,
    'client'
FROM client;

-- 3. Copier données user → users (rôle admin)
INSERT INTO users (username, email, password, nom, prenom, role)
SELECT 
    login,
    CONCAT(login, '@maboutique.local'),
    password,
    nom_user,
    prenom_user,
    'admin'
FROM user;

-- 4. Supprimer anciennes tables
ALTER TABLE commande DROP FOREIGN KEY commande_ibfk_1;
ALTER TABLE paiement DROP FOREIGN KEY paiement_ibfk_1;
ALTER TABLE commande ADD CONSTRAINT commande_fk_users 
    FOREIGN KEY (id_client) REFERENCES users(id);
ALTER TABLE paiement ADD CONSTRAINT paiement_fk_commande 
    FOREIGN KEY (id_comm) REFERENCES commande(id_comm);
```

#### Tâche 2.2: Créer Model User
**Fichier:** `src/Models/User.php`
```php
<?php
namespace App\Models;

use App\Database;

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function create($data) {
        $hash = password_hash($data['password'], PASSWORD_ARGON2ID);
        $role = $data['role'] ?? 'client';
        
        $stmt = $this->db->prepare(
            "INSERT INTO users (username, email, password, nom, prenom, telephone, role) 
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        
        $stmt->bind_param("sssssss", 
            $data['username'],
            $data['email'],
            $hash,
            $data['nom'],
            $data['prenom'],
            $data['telephone'] ?? null,
            $role
        );
        
        if ($stmt->execute()) {
            return $this->db->insert_id;
        }
        return false;
    }
    
    public function verifyPassword($user, $password) {
        return password_verify($password, $user['password']);
    }
    
    public function update($id, $data) {
        $allowed = ['nom', 'prenom', 'telephone', 'adresse', 'ville'];
        $set = [];
        $values = [];
        
        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $set[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        
        if (empty($set)) return true;
        
        $values[] = $id;
        $sql = "UPDATE users SET " . implode(", ", $set) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(str_repeat('s', count($values)-1) . 'i', ...$values);
        return $stmt->execute();
    }
}
?>
```

#### Tâche 2.3: Créer AuthController
**Fichier:** `src/Controllers/AuthController.php`
```php
<?php
namespace App\Controllers;

use App\Models\User;
use App\Session;
use App\Security\Csrf;
use App\Validation\Validator;

class AuthController {
    private $userModel;
    private $validator;
    
    public function __construct() {
        $this->userModel = new User();
        $this->validator = new Validator();
    }
    
    public function register($post) {
        // Valider CSRF
        if (!Csrf::validateToken($post['csrf_token'] ?? '')) {
            return ['error' => 'Token CSRF invalide'];
        }
        
        // Valider données
        $errors = $this->validator->validate($post, [
            'username' => 'required|min:3|max:100|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'nom' => 'required|max:100',
            'prenom' => 'required|max:100'
        ]);
        
        if (!empty($errors)) {
            return ['errors' => $errors];
        }
        
        // Créer utilisateur
        $user_id = $this->userModel->create($post);
        
        if ($user_id) {
            return ['success' => true, 'message' => 'Inscription réussie!'];
        }
        
        return ['error' => 'Erreur lors de l\'inscription'];
    }
    
    public function login($post) {
        // Valider CSRF
        if (!Csrf::validateToken($post['csrf_token'] ?? '')) {
            return ['error' => 'Token CSRF invalide'];
        }
        
        $username = htmlspecialchars($post['username'] ?? '');
        $password = $post['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            return ['error' => 'Identifiants manquants'];
        }
        
        $user = $this->userModel->findByUsername($username);
        
        if (!$user || !$this->userModel->verifyPassword($user, $password)) {
            // Log tentative échouée
            error_log("Failed login attempt: $username from " . $_SERVER['REMOTE_ADDR']);
            return ['error' => 'Identifiants invalides'];
        }
        
        // Créer session
        Session::set('user_id', $user['id']);
        Session::set('username', $user['username']);
        Session::set('role', $user['role']);
        Session::set('nom', $user['nom']);
        Session::set('prenom', $user['prenom']);
        
        return ['success' => true, 'redirect' => 'dashboard.php'];
    }
    
    public function logout() {
        Session::destroy();
        return ['success' => true, 'redirect' => 'index.php'];
    }
}
?>
```

#### Tâche 2.4: Créer Validator
**Fichier:** `src/Validation/Validator.php`
```php
<?php
namespace App\Validation;

class Validator {
    private $errors = [];
    
    public function validate($data, $rules) {
        $this->errors = [];
        
        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? '';
            $rulesArray = explode('|', $fieldRules);
            
            foreach ($rulesArray as $rule) {
                $this->applyRule($field, $value, $rule, $data);
            }
        }
        
        return $this->errors;
    }
    
    private function applyRule($field, $value, $rule, $data) {
        if (strpos($rule, ':') !== false) {
            [$ruleName, $ruleValue] = explode(':', $rule);
        } else {
            $ruleName = $rule;
        }
        
        switch ($ruleName) {
            case 'required':
                if (empty($value)) {
                    $this->errors[$field][] = "$field est obligatoire";
                }
                break;
                
            case 'email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = "$field doit être un email valide";
                }
                break;
                
            case 'min':
                if (strlen($value) < $ruleValue) {
                    $this->errors[$field][] = "$field doit contenir au moins $ruleValue caractères";
                }
                break;
                
            case 'max':
                if (strlen($value) > $ruleValue) {
                    $this->errors[$field][] = "$field ne doit pas dépasser $ruleValue caractères";
                }
                break;
                
            case 'confirmed':
                $confirmField = $field . '_confirmation';
                if ($value !== ($data[$confirmField] ?? '')) {
                    $this->errors[$field][] = "$field ne correspond pas";
                }
                break;
                
            case 'unique':
                // Exemple: unique:users → vérifier dans table users
                $this->checkUnique($field, $value, $ruleValue);
                break;
        }
    }
    
    private function checkUnique($field, $value, $table) {
        $db = \App\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT id FROM $table WHERE $field = ? LIMIT 1");
        $stmt->bind_param("s", $value);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $this->errors[$field][] = "$field est déjà utilisé";
        }
    }
}
?>
```

---

## PHASE 3: NORMALISER BASE DE DONNÉES 📊

### Durée: 2-3 jours | Priorité: HAUTE

#### Migration Complète: `sql/migrations/002_normalize_database.sql`
```sql
-- ===== ÉTAPE 1: Corriger incohérences =====

-- Renommer colonne incohérente
ALTER TABLE article CHANGE COLUMN catégorie categorie VARCHAR(100);

-- ===== ÉTAPE 2: Créer table produits robuste =====

CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sku VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    category_id INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL CHECK (price > 0),
    stock INT DEFAULT 0 CHECK (stock >= 0),
    image_url VARCHAR(500),
    rating DECIMAL(3, 2) DEFAULT 0,
    status ENUM('active', 'inactive', 'discontinued') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    INDEX idx_sku (sku),
    INDEX idx_category (category_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== ÉTAPE 3: Table catégories =====

CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    slug VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== ÉTAPE 4: Table commandes révisée =====

CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    tax DECIMAL(10, 2) DEFAULT 0,
    shipping DECIMAL(10, 2) DEFAULT 0,
    total DECIMAL(10, 2) NOT NULL CHECK (total >= 0),
    status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    delivered_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== ÉTAPE 5: Table order_items =====

CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL CHECK (quantity > 0),
    unit_price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
    INDEX idx_order (order_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== ÉTAPE 6: Table paiements révisée =====

CREATE TABLE IF NOT EXISTS payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL UNIQUE,
    amount DECIMAL(10, 2) NOT NULL CHECK (amount > 0),
    method ENUM('credit_card', 'paypal', 'transfer', 'cash') NOT NULL,
    status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    transaction_id VARCHAR(100),
    reference VARCHAR(50),
    paid_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_transaction (transaction_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== ÉTAPE 7: Table panier persistant =====

CREATE TABLE IF NOT EXISTS carts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cart_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cart_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL CHECK (quantity > 0),
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_product (cart_id, product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== ÉTAPE 8: Migrer anciennes données =====

-- Populate categories
INSERT IGNORE INTO categories (name, slug) 
SELECT DISTINCT categorie, LOWER(REPLACE(categorie, ' ', '-')) 
FROM article WHERE categorie IS NOT NULL;

-- Populate products from article table
INSERT INTO products (sku, name, category_id, price, status)
SELECT 
    a.code_article,
    a.design,
    COALESCE(c.id, 1),
    a.prix,
    'active'
FROM article a
LEFT JOIN categories c ON a.categorie = c.name;

-- Populate orders
INSERT INTO orders (order_number, user_id, subtotal, tax, total, status, created_at)
SELECT 
    CONCAT('ORD-', DATE_FORMAT(c.date, '%Y%m%d'), '-', c.id_comm),
    c.id_client,
    c.montant,
    0,
    c.montant,
    CASE 
        WHEN c.status = 'en attente' THEN 'pending'
        WHEN c.status = 'confirmée' THEN 'confirmed'
        WHEN c.status = 'expédiée' THEN 'shipped'
        WHEN c.status = 'livrée' THEN 'delivered'
        ELSE 'pending'
    END,
    c.date
FROM commande c;

-- Populate order items
INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal)
SELECT 
    o.id,
    p.id,
    ct.qte_comm,
    ct.prix_unitaire,
    (ct.qte_comm * ct.prix_unitaire)
FROM contenir ct
JOIN orders o ON ct.id_comm = o.id
JOIN products p ON ct.code_article = p.sku;

-- Populate payments
INSERT INTO payments (order_id, amount, method, status, reference)
SELECT 
    o.id,
    p.montant,
    CASE 
        WHEN p.methode = 'carte' THEN 'credit_card'
        WHEN p.methode = 'virement' THEN 'transfer'
        ELSE 'cash'
    END,
    'completed',
    p.reference
FROM paiement p
JOIN orders o ON p.id_comm = o.id;

-- ===== ÉTAPE 9: Anciennes tables (optionnel, créer une archive d'abord) =====

-- Backup first:
-- CREATE TABLE commande_backup AS SELECT * FROM commande;
-- CREATE TABLE contenir_backup AS SELECT * FROM contenir;
-- CREATE TABLE client_backup AS SELECT * FROM client;
-- CREATE TABLE article_backup AS SELECT * FROM article;
-- CREATE TABLE paiement_backup AS SELECT * FROM paiement;

-- Then drop:
-- ALTER TABLE contenir DROP FOREIGN KEY contenir_ibfk_2;
-- ALTER TABLE contenir DROP FOREIGN KEY contenir_ibfk_1;
-- ALTER TABLE commande DROP FOREIGN KEY commande_ibfk_1;
-- ALTER TABLE paiement DROP FOREIGN KEY paiement_ibfk_1;
-- DROP TABLE paiement;
-- DROP TABLE contenir;
-- DROP TABLE commande;
-- DROP TABLE client;
-- DROP TABLE article;
```

---

## PHASE 4: CRÉER NOUVEAUX MODÈLES 🔧

### Fichiers à créer:

**`src/Models/Product.php`**
```php
<?php
namespace App\Models;

use App\Database;

class Product {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($limit = 20, $offset = 0, $category = null) {
        $sql = "SELECT * FROM products WHERE status = 'active'";
        
        if ($category) {
            $sql .= " AND category_id = ?";
            $params = [$category];
            $types = 'i';
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        
        if ($category) {
            $params[] = $limit;
            $params[] = $offset;
            $types .= 'ii';
        } else {
            $params = [$limit, $offset];
            $types = 'ii';
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    public function search($query) {
        $query = '%' . addslashes($query) . '%';
        $stmt = $this->db->prepare(
            "SELECT * FROM products 
             WHERE (name LIKE ? OR description LIKE ?) AND status = 'active'
             ORDER BY name ASC"
        );
        $stmt->bind_param("ss", $query, $query);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function checkStock($id, $quantity) {
        $stmt = $this->db->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        
        return $result && $result['stock'] >= $quantity;
    }
}
?>
```

**`src/Models/Cart.php`** - Pour panier persistant en BD

**`src/Models/Order.php`** - Gestion complète des commandes

**`src/Models/Payment.php`** - Paiements sécurisés

---

## PHASE 5: FRONTEND MODERNE 🎨

### Créer `public/index.php` - Routeur central

```php
<?php
// Router simplifié
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/shop/', '', $uri);

$routes = [
    '/' => 'home',
    '/products' => 'products',
    '/product' => 'product_detail',
    '/cart' => 'cart',
    '/checkout' => 'checkout',
    '/order' => 'order',
    '/login' => 'login',
    '/register' => 'register',
    '/dashboard' => 'dashboard'
];

// Route matching et dispatch
```

---

## 📋 CHECKLIST D'IMPLÉMENTATION

### Phase 1 (Sécurité):
- [ ] Créer config/database.php
- [ ] Créer .env et .env.example
- [ ] Implémenter classe Database
- [ ] Ajouter Csrf protection
- [ ] Sécuriser sessions
- [ ] Ajouter rate limiting

### Phase 2 (Architecture):
- [ ] Unifier authentification
- [ ] Créer Model User
- [ ] Créer AuthController
- [ ] Créer Validator
- [ ] Implémenter middleware Auth
- [ ] Créer routeur

### Phase 3 (BD):
- [ ] Exécuter migration complète
- [ ] Vérifier intégrité données
- [ ] Ajouter indexes
- [ ] Ajouter triggers si besoin

### Phase 4 (Modèles):
- [ ] Product.php
- [ ] Order.php
- [ ] Cart.php
- [ ] Payment.php

### Phase 5 (Frontend):
- [ ] Templates TWIG/PHP moderne
- [ ] Bootstrap 5 ou Tailwind CSS
- [ ] JavaScript pour interactivité
- [ ] Tests unitaires

---

**Estimation complète:** 4-6 semaines  
**Équipe minimale:** 1 développeur senior OU 2 développeurs
