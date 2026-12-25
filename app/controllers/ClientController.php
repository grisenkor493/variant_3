<?php
class ClientController extends Controller
{
    private Client $clients;

    public function __construct()
    {
        $this->clients = new Client();
    }

    /** GET /client/list[?status=active] - клиенты, фильтр активных, дни до окончания абонемента */
    public function list(): void
    {
        $status = $_GET['status'] ?? '';
        $status = isset(Client::STATUSES[$status]) ? $status : '';

        // callback: дней до окончания действующего абонемента и признак "скоро закончится"
        $clients = process_rows($this->clients->getAll($status ?: null), function (array $row): array {
            $row['days_left'] = days_left($row['active_end']);
            $row['active'] = $row['active_end'] !== null;
            $row['expiring'] = $row['active'] && $row['days_left'] <= EXPIRING_DAYS;
            return $row;
        });

        $this->render('client/list', [
            'title' => 'Клиенты', 'clients' => $clients, 'status' => $status, 'recent' => recent_viewed(),
        ]);
    }

    /** GET /client/show/{id} - карточка клиента, абонементы, продажа нового */
    public function show(string $id): void
    {
        $client = $this->clients->getById((int)$id);
        if (!$client) {
            $this->notFound();
            return;
        }
        remember_viewed((int)$client['id'], $client['full_name']);

        $memberships = process_rows((new Membership())->getByClient((int)$client['id']), function (array $m): array {
            $m['status'] = membership_status($m['start_date'], $m['end_date']);
            $m['days_left'] = $m['status'] === 'expired' ? 0 : days_left($m['end_date']);
            $m['plan_label'] = plan_label($m['plan']);
            return $m;
        });

        $this->render('client/show', [
            'title'       => $client['full_name'],
            'client'      => $client,
            'memberships' => $memberships,
        ]);
    }

    public function create(): void
    {
        $this->renderForm('Новый клиент', '/client/create', ['full_name' => '', 'phone' => ''], []);
    }

    public function store(): void
    {
        $this->verifyCsrf();
        [$data, $errors] = $this->validate();
        if ($errors) {
            $this->renderForm('Новый клиент', '/client/create', $_POST, $errors);
            return;
        }
        $id = $this->clients->create($data);
        flash_set('success', 'Клиент добавлен.');
        $this->redirect('/client/show/' . $id);
    }

    public function edit(string $id): void
    {
        $client = $this->clients->getById((int)$id);
        if (!$client) {
            $this->notFound();
            return;
        }
        $this->renderForm('Редактирование клиента', '/client/edit/' . $client['id'], $client, []);
    }

    public function update(string $id): void
    {
        $this->verifyCsrf();
        $client = $this->clients->getById((int)$id);
        if (!$client) {
            $this->notFound();
            return;
        }
        [$data, $errors] = $this->validate();
        if ($errors) {
            $this->renderForm('Редактирование клиента', '/client/edit/' . $client['id'], $_POST, $errors);
            return;
        }
        $this->clients->update((int)$client['id'], $data);
        flash_set('success', 'Данные клиента обновлены.');
        $this->redirect('/client/show/' . $client['id']);
    }

    private function renderForm(string $title, string $action, array $values, array $errors): void
    {
        $this->render('client/form', ['title' => $title, 'action' => $action, 'values' => $values, 'errors' => $errors]);
    }

    /** @return array{0: array, 1: array} */
    private function validate(): array
    {
        $name = $this->post('full_name');
        $phone = $this->post('phone');
        $errors = [];

        if ($name === '' || text_length($name) > 150) {
            $errors['full_name'] = 'ФИО обязательно (до 150 символов).';
        }
        if (!preg_match('/^[0-9+()\-\s]{5,20}$/', $phone)) {
            $errors['phone'] = 'Введите телефон (цифры, +, пробелы, скобки, дефис).';
        }
        return [['full_name' => $name, 'phone' => $phone], $errors];
    }
}
