<?php
class Eshop {
    private static $db;

    public static function init(array $db_settings): void {
        $dsn = "mysql:host={$db_settings['HOST']};dbname={$db_settings['NAME']};charset=utf8mb4";
        try {
            self::$db = new PDO($dsn, $db_settings['USER'], $db_settings['PASS'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC 
            ]);
        } catch (PDOException $e) {
            die("Ошибка подключения к базе данных: " . $e->getMessage());
        }
    }

    public static function getDb(): PDO {
        return self::$db;
    }

    public static function getItemsFromCatalog(): Iterator {
        $sql = "SELECT * FROM catalog";
        $stmt = self::getDb()->query($sql);
        $books = [];
        foreach ($stmt->fetchAll() as $row) {
            $books[] = new Book($row['title'], $row['author'], $row['price'], $row['pubyear'], $row['id']);
        }
        return new IteratorIterator(new ArrayIterator($books));
    }

    public static function getItemsFromBasket(): array {
        $basket = Basket::getBasket(); 
        if (empty($basket)) return [];
        $ids = array_keys($basket);
        $inQuery = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT * FROM catalog WHERE id IN ($inQuery)";
        $stmt = self::getDb()->prepare($sql);
        $stmt->execute($ids);
        $books = [];
        foreach ($stmt->fetchAll() as $row) {
            $book = new Book($row['title'], $row['author'], $row['price'], $row['pubyear'], $row['id']);
            $book->quantity = $basket[$book->id]; 
            $books[] = $book;
        }
        return $books;
    }

    public static function addItemToCatalog(Book $book): void {
        $sql = "INSERT INTO catalog (title, author, price, pubyear) VALUES (?, ?, ?, ?)";
        $stmt = self::getDb()->prepare($sql);
        $stmt->execute([$book->title, $book->author, $book->price, $book->pubyear]);
    }

    public static function saveOrder(Order $order): void {
        $db = self::getDb();
        $orderIdStr = uniqid('ord_'); 

        $sqlOrder = "INSERT INTO orders (order_id, customer, email, phone, address) VALUES (?, ?, ?, ?, ?)";
        $stmtOrder = $db->prepare($sqlOrder);
        $stmtOrder->execute([$orderIdStr, $order->customer, $order->email, $order->phone, $order->address]);

        $basket = Basket::getBasket();
        if (!empty($basket)) {
            $sqlItems = "INSERT INTO ordered_items (order_id, item_id, quantity) VALUES (?, ?, ?)";
            $stmtItems = $db->prepare($sqlItems);
            foreach ($basket as $itemId => $quantity) {
                $stmtItems->execute([$orderIdStr, $itemId, $quantity]);
            }
        }
        Basket::clear();
    }

    public static function getOrders(): Iterator {
        $sql = "SELECT * FROM orders ORDER BY created DESC";
        $stmt = self::getDb()->query($sql);
        $orders = [];
        foreach ($stmt->fetchAll() as $row) {
            $orders[] = new Order($row['customer'], $row['email'], $row['phone'], $row['address'], $row['order_id'], $row['id'], $row['created']);
        }
        return new IteratorIterator(new ArrayIterator($orders));
    }

    public static function getOrderedItems($orderIdStr): array {
        $sql = "SELECT oi.quantity, c.title, c.author, c.price, c.pubyear 
                FROM ordered_items oi 
                JOIN catalog c ON oi.item_id = c.id 
                WHERE oi.order_id = ?";
        $stmt = self::getDb()->prepare($sql);
        $stmt->execute([$orderIdStr]);
        return $stmt->fetchAll();
    }

    public static function createHash(string $password): string {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function userAdd(User $user): void {
        $sql = "INSERT INTO admins (login, password, email) VALUES (?, ?, ?)";
        $stmt = self::getDb()->prepare($sql);
        $stmt->execute([$user->login, $user->password, $user->email]);
    }

    public static function userGet(User $user): ?User {
        $sql = "SELECT * FROM admins WHERE login = ?";
        $stmt = self::getDb()->prepare($sql);
        $stmt->execute([$user->login]);
        $row = $stmt->fetch();
        
        if ($row) {
            return new User($row['login'], $row['password'], $row['email'], $row['id'], $row['created']);
        }
        return null;
    }

    public static function userCheck(User $user): bool {
        $dbUser = self::userGet($user);
        if ($dbUser && password_verify($user->password, $dbUser->password)) {
            return true;
        }
        return false;
    }

    public static function isAdmin(): bool {
        return isset($_SESSION['admin']);
    }

    public static function logIn(User $user): void {
        $_SESSION['admin'] = $user->login;
    }

    public static function logOut(): void {
        unset($_SESSION['admin']);
    }

    public static function deleteItemFromCatalog(int $id): void {
        $sql = "DELETE FROM catalog WHERE id = ?";
        $stmt = self::getDb()->prepare($sql);
        $stmt->execute([$id]);
    }

    public static function getAllUsers(): Iterator {
        $sql = "SELECT * FROM admins ORDER BY id DESC";
        $stmt = self::getDb()->query($sql);
        $users = [];
        foreach ($stmt->fetchAll() as $row) {
            $users[] = new User($row['login'], '', $row['email'], $row['id'], $row['created']);
        }
        return new IteratorIterator(new ArrayIterator($users));
    }

    public static function userDelete(int $id): void {
        $sql = "DELETE FROM admins WHERE id = ?";
        $stmt = self::getDb()->prepare($sql);
        $stmt->execute([$id]);
    }
} //этот файл можно по идеи раскидать на отдельные компоненты как я обычно делаю, но по заданию написано что Eshop одним 