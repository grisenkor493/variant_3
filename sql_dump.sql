-- Фитнес-клуб
-- Сложный запрос: сводка по клиентам (JOIN + GROUP BY + HAVING).
-- Для каждого клиента: число абонементов, потрачено всего, дата окончания последнего абонемента
-- и сколько дней осталось до его окончания (0, если закончился).
-- Только клиенты, купившие не меньше 2 абонементов.

SELECT
    c.id,
    c.full_name                                       AS client,
    COUNT(m.id)                                       AS memberships_count,
    SUM(m.price)                                      AS spent_total,
    MAX(m.end_date)                                   AS last_end_date,
    GREATEST(DATEDIFF(MAX(m.end_date), CURDATE()) + 1, 0) AS days_left
FROM clients c
JOIN memberships m ON m.client_id = c.id
GROUP BY c.id, c.full_name
HAVING COUNT(m.id) >= 2
ORDER BY spent_total DESC;
