<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Controller_Maintenance extends Admin_Controller
{
    // ── Configure sender identity ─────────────────────────────────────────
    private $mail_from      = 'noreply@yourdomain.com'; // <- change
    private $mail_from_name = 'Maintenance System';      // <- change
    // ─────────────────────────────────────────────────────────────────────

    public function __construct()
    {
        parent::__construct();
        $this->not_logged_in();
        $this->load->model('maintenance_model');
        $this->data['page_title'] = 'Maintenance Report';
    }

    public function index()
    {
        $this->render_template('maintenance/index', $this->data);
    }

    // ── AJAX: getData ────────────────────────────────────────────────────
    // POST: start_date, end_date
    // Returns: { data: [...], csrf_hash: '...' }  |  { error: '...' }
    public function getData()
    {
        $start_date = $this->input->post('start_date', TRUE);
        $end_date   = $this->input->post('end_date',   TRUE);

        if (empty($start_date) || empty($end_date)) {
            echo json_encode($this->_err('Both start date and end date are required'));
            return;
        }

        if (!$this->_valid_date($start_date) || !$this->_valid_date($end_date)) {
            echo json_encode($this->_err('Invalid date format. Use YYYY-MM-DD'));
            return;
        }

        if (strtotime($start_date) > strtotime($end_date)) {
            echo json_encode($this->_err('Start date must be before or equal to end date'));
            return;
        }

        $records = $this->maintenance_model->get_by_date_range($start_date, $end_date);

        $data = [];
        foreach ($records as $row) {
            $data[] = [
                'id'          => (int)  $row['id'],
                'client'      => htmlspecialchars($row['client'],      ENT_QUOTES, 'UTF-8'),
                'address'     => htmlspecialchars($row['address'],     ENT_QUOTES, 'UTF-8'),
                'maintenance' => htmlspecialchars($row['maintenance'], ENT_QUOTES, 'UTF-8'),
                'target_date' => date('d/m/Y', strtotime($row['target_date'])),
                'email_sent'  => (bool) $row['email_sent'],
            ];
        }

        echo json_encode([
            'data'      => $data,
            'csrf_hash' => $this->security->get_csrf_hash(),
        ]);
    }

    // ── AJAX: sendEmails ─────────────────────────────────────────────────
    // POST: ids[] (array of sep_septic_task_dates.id)
    // Returns: { success, sent, skipped, failed[], csrf_hash }
    public function sendEmails()
    {
        $ids_raw = $this->input->post('ids');

        if (empty($ids_raw) || !is_array($ids_raw)) {
            echo json_encode($this->_err('No records selected'));
            return;
        }

        $ids = array_values(array_filter(array_map('intval', $ids_raw), function ($id) {
            return $id > 0;
        }));

        if (empty($ids)) {
            echo json_encode($this->_err('Invalid IDs provided'));
            return;
        }

        // Single query for all selected records
        $records = $this->maintenance_model->get_records_by_ids($ids);

        if (empty($records)) {
            echo json_encode($this->_err('No matching records found'));
            return;
        }

        $this->load->library('email');

        $sent    = 0;
        $skipped = 0;
        $failed  = [];

        foreach ($records as $row) {
            $task_dates_id = (int) $row['id'];

            // Skip if already sent (UNIQUE key in email_logs prevents duplicates at DB level too)
            if ($this->maintenance_model->email_already_sent($task_dates_id)) {
                $skipped++;
                continue;
            }

            if (empty($row['email'])) {
                $failed[] = "ID {$task_dates_id}: no email address on record";
                continue;
            }

            if ($this->_send_reminder_email($row)) {
                $this->maintenance_model->save_email_log([
                    'sep_septic_task_dates_id' => $task_dates_id,
                    'email'                    => $row['email'],
                    'sent_at'                  => date('Y-m-d H:i:s'),
                ]);
                $sent++;
            } else {
                // Do NOT stop the loop — log the failure and continue
                $failed[] = "ID {$task_dates_id}: failed sending to {$row['email']}";
            }
        }

        echo json_encode([
            'success'   => true,
            'sent'      => $sent,
            'skipped'   => $skipped,
            'failed'    => $failed,
            'csrf_hash' => $this->security->get_csrf_hash(),
        ]);
    }

    // ── Private helpers ──────────────────────────────────────────────────

    private function _send_reminder_email(array $row)
    {
        $client      = htmlspecialchars($row['client'],      ENT_QUOTES, 'UTF-8');
        $maintenance = htmlspecialchars($row['maintenance'], ENT_QUOTES, 'UTF-8');
        $address     = htmlspecialchars($row['address'],     ENT_QUOTES, 'UTF-8');
        $target_date = date('d/m/Y', strtotime($row['target_date']));

        $body = "
            <p>Dear <strong>{$client}</strong>,</p>
            <p>This is a reminder for your upcoming scheduled maintenance:</p>
            <table border='1' cellpadding='8' cellspacing='0'
                   style='border-collapse:collapse;width:100%;max-width:520px;font-family:Arial,sans-serif;font-size:14px;'>
                <tr>
                    <th style='background:#f0f0f0;text-align:left;width:40%;'>Maintenance Type</th>
                    <td>{$maintenance}</td>
                </tr>
                <tr>
                    <th style='background:#f0f0f0;text-align:left;'>Target Date</th>
                    <td>{$target_date}</td>
                </tr>
                <tr>
                    <th style='background:#f0f0f0;text-align:left;'>Address</th>
                    <td>{$address}</td>
                </tr>
            </table>
            <p>Please contact us if you have any questions.</p>
        ";

        $this->email->clear();
        $this->email->from($this->mail_from, $this->mail_from_name);
        $this->email->to($row['email']);
        $this->email->subject("Maintenance Reminder: {$row['maintenance']}");
        $this->email->message($body);

        return (bool) $this->email->send();
    }

    private function _valid_date($date)
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    private function _err($message)
    {
        return [
            'error'     => $message,
            'csrf_hash' => $this->security->get_csrf_hash(),
        ];
    }
}
