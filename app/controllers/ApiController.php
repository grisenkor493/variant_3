<?php
/** REST API (JSON): GET + токен в заголовке Authorization: Bearer <токен> */
class ApiController extends Controller
{
    /** GET /api/clients[?status=active] */
    public function clients(): void
    {
        if (!$this->authorizeApi()) {
            return;
        }
        $status = $_GET['status'] ?? '';
        $rows = (new Client())->getAll(isset(Client::STATUSES[$status]) ? $status : null);
        $data = process_rows($rows, fn(array $r): array => $this->format($r));
        $this->json(['count' => count($data), 'data' => array_values($data)]);
    }

    /** GET /api/clients/{id} - клиент и его абонементы */
    public function client(string $id): void
    {
        if (!$this->authorizeApi()) {
            return;
        }
        $client = (new Client())->getById((int)$id);
        if (!$client) {
            $this->json(['error' => 'Client not found'], 404);
            return;
        }
        $memberships = process_rows((new Membership())->getByClient((int)$client['id']), function (array $m): array {
            $status = membership_status($m['start_date'], $m['end_date']);
            return [
                'plan' => $m['plan'], 'plan_label' => plan_label($m['plan']),
                'start_date' => $m['start_date'], 'end_date' => $m['end_date'], 'price' => (float)$m['price'],
                'status' => $status, 'days_left' => $status === 'expired' ? 0 : days_left($m['end_date']),
            ];
        });
        $this->json(['data' => [
            'id' => (int)$client['id'], 'full_name' => $client['full_name'], 'phone' => $client['phone'],
            'memberships' => array_values($memberships),
        ]]);
    }

    /** GET /api/memberships[?expiring=1] */
    public function memberships(): void
    {
        if (!$this->authorizeApi()) {
            return;
        }
        $rows = (new Membership())->getAll(($_GET['expiring'] ?? '') === '1' ? EXPIRING_DAYS : null);
        $data = process_rows($rows, function (array $m): array {
            $status = membership_status($m['start_date'], $m['end_date']);
            return [
                'id' => (int)$m['id'], 'client' => $m['full_name'], 'plan' => $m['plan'],
                'start_date' => $m['start_date'], 'end_date' => $m['end_date'], 'status' => $status,
                'days_left' => $status === 'expired' ? 0 : days_left($m['end_date']),
            ];
        });
        $this->json(['count' => count($data), 'data' => array_values($data)]);
    }

    private function format(array $r): array
    {
        return [
            'id' => (int)$r['id'], 'full_name' => $r['full_name'], 'phone' => $r['phone'],
            'active' => $r['active_end'] !== null, 'active_until' => $r['active_end'],
            'days_left' => days_left($r['active_end']), 'memberships_count' => (int)$r['memberships_count'],
        ];
    }
}
