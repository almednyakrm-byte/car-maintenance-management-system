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

CREATE TABLE cars (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE problems (
  id INT AUTO_INCREMENT,
  description TEXT NOT NULL,
  car_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (car_id) REFERENCES cars(id)
);

CREATE TABLE engineers (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  car_id INT NOT NULL,
  problem_id INT,
  engineer_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (car_id) REFERENCES cars(id),
  FOREIGN KEY (problem_id) REFERENCES problems(id),
  FOREIGN KEY (engineer_id) REFERENCES engineers(id)
);

CREATE TABLE evaluations (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  problem_id INT NOT NULL,
  rating INT NOT NULL,
  comment TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (problem_id) REFERENCES problems(id)
);

CREATE TABLE schedules (
  id INT AUTO_INCREMENT,
  engineer_id INT NOT NULL,
  car_id INT NOT NULL,
  problem_id INT,
  start_time DATETIME NOT NULL,
  end_time DATETIME NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (engineer_id) REFERENCES engineers(id),
  FOREIGN KEY (car_id) REFERENCES cars(id),
  FOREIGN KEY (problem_id) REFERENCES problems(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO cars (name, description)
VALUES ('Toyota Camry', 'A reliable sedan'),
       ('Honda Civic', 'A fuel-efficient car'),
       ('Ford Mustang', 'A sporty muscle car');

INSERT INTO problems (description, car_id)
VALUES ('Engine oil leak', 1),
       ('Faulty brake pads', 2),
       ('Transmission issues', 3);

INSERT INTO engineers (name, description)
VALUES ('John Doe', 'A skilled mechanic'),
       ('Jane Smith', 'An experienced engineer'),
       ('Bob Johnson', 'A knowledgeable technician');

INSERT INTO bookings (user_id, car_id, problem_id, engineer_id)
VALUES (1, 1, 1, 1),
       (2, 2, 2, 2),
       (3, 3, 3, 3);

INSERT INTO evaluations (user_id, problem_id, rating, comment)
VALUES (1, 1, 5, 'Excellent service'),
       (2, 2, 4, 'Good job'),
       (3, 3, 3, 'Fair experience');

INSERT INTO schedules (engineer_id, car_id, problem_id, start_time, end_time)
VALUES (1, 1, 1, '2024-01-01 09:00:00', '2024-01-01 12:00:00'),
       (2, 2, 2, '2024-01-02 10:00:00', '2024-01-02 13:00:00'),
       (3, 3, 3, '2024-01-03 11:00:00', '2024-01-03 14:00:00');