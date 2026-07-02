CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE materials (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE supplies (
  id INT AUTO_INCREMENT,
  material_id INT NOT NULL,
  quantity INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (material_id),
  CONSTRAINT fk_supplies_materials FOREIGN KEY (material_id) REFERENCES materials (id)
);

CREATE TABLE storage (
  id INT AUTO_INCREMENT,
  material_id INT NOT NULL,
  quantity INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (material_id),
  CONSTRAINT fk_storage_materials FOREIGN KEY (material_id) REFERENCES materials (id)
);

CREATE TABLE user_permissions (
  user_id INT NOT NULL,
  permission VARCHAR(255) NOT NULL,
  PRIMARY KEY (user_id, permission),
  KEY (user_id),
  CONSTRAINT fk_user_permissions_users FOREIGN KEY (user_id) REFERENCES users (id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO materials (name)
VALUES ('مادة غذائية 1'), ('مادة غذائية 2'), ('مادة غذائية 3');

INSERT INTO supplies (material_id, quantity)
VALUES (1, 100), (2, 200), (3, 300);

INSERT INTO storage (material_id, quantity)
VALUES (1, 50), (2, 100), (3, 150);

INSERT INTO user_permissions (user_id, permission)
VALUES (1, 'index'), (1, 'login'), (1, 'register'), (1, 'list_materials'), (1, 'add_material'), (1, 'list_supplies'), (1, 'add_supply'), (1, 'list_storage'), (1, 'add_storage');