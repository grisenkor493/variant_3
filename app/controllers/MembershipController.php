<?php
class MembershipController extends Controller
{
    /** GET /membership/list[?expiring=1] - абонементы; "скоро заканчиваются" - в ближайшие 7 дней */
    public function list(): void
    {
        $expiring = ($_GET['expiring'] ?? '') === '1';
        $memberships = process_rows((new Membership())->getAll($expiring ? EXPIRING_DAYS : null), function (array $m): array {
            $m['status'] = membership_status($m['start_date'], $m['end_date']);
            $m['days_left'] = $m['status'] === 'expired' ? 0 : days_left($m['end_date']);
            $m['plan_label'] = plan_label($m['plan']);
            return $m;
        });
        $this->render('membership/list', ['title' => 'Абонементы', 'memberships' => $memberships, 'expiring' => $expiring]);
    }

    /** POST /membership/create - продать абонемент; дата окончания и цена считаются на сервере */
    public function create(): void
    {
        $this->verifyCsrf();
        $client = (new Client())->getById((int)$this->post('client_id'));
        if (!$client) {
            $this->notFound();
            return;
        }
        $back = '/client/show/' . $client['id'];
        $plan = $this->post('plan');
        $start = parse_date($this->post('start_date'));
        $today = new DateTimeImmutable('today');

        if (!isset(MEMBERSHIP_PLANS[$plan])) {
            flash_set('error', 'Выберите вид абонемента.');
        } elseif (!$start || $start < $today) {
            flash_set('error', 'Дата начала - корректная, не раньше сегодняшнего дня.');
        } else {
            $end = calc_end_date($start, $plan);
            $model = new Membership();
            if ($model->overlaps((int)$client['id'], $start->format('Y-m-d'), $end->format('Y-m-d'))) {
                flash_set('error', 'Период пересекается с уже оформленным абонементом клиента.');
            } else {
                $price = (float)MEMBERSHIP_PLANS[$plan][2];
                $model->create((int)$client['id'], $plan, $start->format('Y-m-d'), $end->format('Y-m-d'), $price);
                flash_set('success', 'Абонемент «' . plan_label($plan) . '» оформлен: ' . $start->format('d.m.Y')
                    . ' - ' . $end->format('d.m.Y') . ', ' . money($price) . '.');
            }
        }
        $this->redirect($back);
    }
}
