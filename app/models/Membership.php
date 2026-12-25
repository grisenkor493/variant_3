<?php
class Membership extends Model
{
    protected string $table = 'memberships';

    public function getByClient(int $clientId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM memberships WHERE client_id = ? ORDER BY start_date DESC, id DESC');
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    /** Все абонементы с клиентами */
    public function getAll(?int $expiringDays = null): array
    {
        $sql = 'SELECT m.*, c.full_name FROM memberships m JOIN clients c ON c.id = m.client_id WHERE 1 = 1';
        $params = [];
        if ($expiringDays !== null) {
            // действующие, которые закончатся в ближайшие N дней
            $sql .= ' AND m.start_date <= CURDATE() AND m.end_date >= CURDATE() AND m.end_date <= DATE_ADD(CURDATE(), INTERVAL ? DAY)';
            $params[] = $expiringDays;
        }
        $sql .= ' ORDER BY m.end_date, m.id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Пересекается ли период с уже оформленными абонементами клиента */
    public function overlaps(int $clientId, string $start, string $end): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM memberships WHERE client_id = ? AND start_date <= ? AND end_date >= ?'
        );
        $stmt->execute([$clientId, $end, $start]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(int $clientId, string $plan, string $start, string $end, float $price): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO memberships (client_id, plan, start_date, end_date, price) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$clientId, $plan, $start, $end, $price]);
        return (int)$this->db->lastInsertId();
    }
}
