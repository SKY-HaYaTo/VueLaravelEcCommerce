Qiita用
-- ■システム管理者(admin_users)テーブル
CREATE TABLE admin_users (
    id VARCHAR(10) PRIMARY KEY,			-- 管理者ID
    name VARCHAR(100) NOT NULL,			-- 管理者名
    email VARCHAR(255) NOT NULL,		-- 管理者メールアドレス
    password VARCHAR(255) NOT NULL,		-- 管理者パスワード
    is_admin BOOLEAN DEFAULT TRUE,		-- 管理者権限
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_admin_users_email (email)	-- 管理者メールアドレスは一意
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- ※ Productとの関係は「論理的」でOK（物理FKは不要なことが多い）

-- ■一般消費者(general_customers)テーブル
CREATE TABLE general_customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,			-- 一般消費者名
    email VARCHAR(255) NOT NULL,		-- 一般消費者メールアドレス
    password VARCHAR(255) NOT NULL,		-- 一般消費者パスワード
    role VARCHAR(50),
    balance INT DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_users_email (email)	-- 一般消費者メールアドレスは一意
);

-- ■注文(orders)テーブル
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,				-- 一般消費者(general_customers)テーブルのID
    total INT NOT NULL DEFAULT 0,			-- 注文合計
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (customer_id) REFERENCES general_customers(id),	-- 一般消費者(general_customers)テーブルのIDを外部キー制約
    CHECK (total >= 0)						-- 注文合計(total)は0以上の制約
);

-- ■アイテム(items)テーブル
CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,					-- 注文(orders)テーブルのID
    product_id INT NOT NULL,				-- 商品(products)テーブルのID
    quantity INT NOT NULL,					-- 量数
    price INT NOT NULL,						-- 価格
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id) REFERENCES orders(id),		-- 注文(orders)テーブルのIDを外部キー制約
    FOREIGN KEY (product_id) REFERENCES products(id),	-- 商品(products)テーブルのIDを外部キー制約

    CHECK (quantity > 0),					-- 量数(quantity)は0より大きい制約
    CHECK (price > 0)						-- 価格(price)は0より大きい制約
);

-- ■商品(products)テーブル
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,				-- 商品名
    description VARCHAR(255) NOT NULL,		-- 商品の説明
    image VARCHAR(255),						-- 商品のイメージ画像
    price INT NOT NULL,						-- 商品の価格
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CHECK (price > 0),						-- 商品の価格を0より大きい制約
    CHECK (CHAR_LENGTH(description) <= 255)	-- 商品の説明は255文字以下の制約
);
