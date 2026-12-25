-- Фитнес-клуб (сущности: Клиенты, Абонементы)
-- Импортируйте этот файл в уже созданную базу данных через phpMyAdmin.
-- Виды абонементов: месяц (30 дн.), 3 месяца (90), полгода (180), год (365). Даты считаются от текущего дня.
-- Клиент активен, если сегодня идёт хотя бы один его абонемент (start_date <= сегодня <= end_date).

SET NAMES utf8mb4;

DROP TABLE IF EXISTS memberships;
DROP TABLE IF EXISTS clients;

CREATE TABLE clients (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(150) NOT NULL,
    phone      VARCHAR(20)  NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE memberships (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    client_id  INT NOT NULL,
    plan       ENUM('month', 'quarter', 'half', 'year') NOT NULL,
    start_date DATE NOT NULL,
    end_date   DATE NOT NULL,                      -- последний день действия (включительно)
    price      DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_memberships_dates (client_id, start_date, end_date),
    CONSTRAINT fk_mem_client FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO clients (full_name, phone) VALUES
('Александров Роман',  '+7 981 111-11-11'),
('Богданова Ксения',   '+7 981 222-22-22'),
('Волков Степан',      '+7 981 333-33-33'),
('Герасимова Юлия',    '+7 981 444-44-44'),
('Давыдов Лев',        '+7 981 555-55-55'),
('Ермакова Татьяна',   '+7 981 666-66-66');

-- end_date = start_date + срок - 1 день
INSERT INTO memberships (client_id, plan, start_date, end_date, price) VALUES
(1, 'month',   CURDATE() - INTERVAL 60 DAY,  CURDATE() - INTERVAL 31 DAY,   3000.00),   -- закончился
(1, 'quarter', CURDATE() - INTERVAL 30 DAY,  CURDATE() + INTERVAL 59 DAY,   7500.00),   -- действует, 60 дней
(2, 'month',   CURDATE() - INTERVAL 25 DAY,  CURDATE() + INTERVAL 4 DAY,    3000.00),   -- скоро закончится (5 дн.)
(3, 'year',    CURDATE() - INTERVAL 100 DAY, CURDATE() + INTERVAL 264 DAY, 22000.00),   -- действует
(4, 'month',   CURDATE() - INTERVAL 90 DAY,  CURDATE() - INTERVAL 61 DAY,   3000.00),   -- закончился
(4, 'month',   CURDATE() - INTERVAL 40 DAY,  CURDATE() - INTERVAL 11 DAY,   3000.00),   -- закончился
(5, 'half',    CURDATE() - INTERVAL 10 DAY,  CURDATE() + INTERVAL 169 DAY, 13000.00);   -- действует
