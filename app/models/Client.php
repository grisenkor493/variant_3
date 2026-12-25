<?php
class Client extends Model
{
    protected string $table = 'clients';

    public const STATUSES = [
        'active'   => 'Активные (есть действующий абонемент)',
        'inactive' => 'Неактивные (нет действующего абонемента)',
    ];

    /**
     * Клиенты с датой окончания действующего абонемента и числом абонементов.
     * Фильтр по статусу: active - есть абонемент, который идёт сегодня; inactive - нет.
     */
    public function getAll(?string $status = null): array
    {
        $sql = "SELECT c.*,
                       (SELECT MAX(m.end_date) FROM memberships m
                         WHERE m.client_id = c.id AND m.start_date <= CURDATE() AND m.end_date >= CURDATE()) AS active_end,
                       (SELECT MAX(m.end_date) FROM memberships m WHERE m.client_id = c.id) AS last_end,
                       (SELECT COUNT(*) FROM memberships m WHERE m.client_id = c.id) AS memberships_count
                FROM clients c
                WHERE 1 = 1";
        if ($status === 'active') {
            $sql .= ' AND EXISTS (SELECT 1 FROM memberships m WHERE m.client_id = c.id AND m.start_date <= CURDATE() AND m.end_date >= CURDATE())';
        } elseif ($status === 'inactive') {
            $sql .= ' AND NOT EXISTS (SELECT 1 FROM memberships m WHERE m.client_id = c.id AND m.start_date <= CURDATE() AND m.end_date >= CURDATE())';
        }
        $sql .= ' ORDER BY c.full_name';
        return $this->db->query($sql)->fetchAll();
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare('INSERT INTO clients (full_name, phone) VALUES (?, ?)');
        $stmt->execute([$d['full_name'], $d['phone']]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): bool
    {
        $stmt = $this->db->prepare('UPDATE clients SET full_name = ?, phone = ? WHERE id = ?');
        return $stmt->execute([$d['full_name'], $d['phone'], $id]);
    }
}
