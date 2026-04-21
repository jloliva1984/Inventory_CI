<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Maintenance_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * JOIN sep_septic_task + sep_septic_task_dates filtered by date_plan.
     * LEFT JOIN email_logs to detect already-sent records in one query.
     */
    public function get_by_date_range($start_date, $end_date)
    {
        $sql = "
            SELECT
                d.id,
                t.client,
                t.address,
                t.email,
                d.name      AS maintenance,
                d.date_plan AS target_date,
                CASE WHEN l.id IS NOT NULL THEN 1 ELSE 0 END AS email_sent
            FROM  sep_septic_task_dates d
            INNER JOIN sep_septic_task t ON t.septic_task_id     = d.sep_septic_task_id
            LEFT  JOIN email_logs      l ON l.sep_septic_task_dates_id = d.id
            WHERE d.date_plan BETWEEN ? AND ?
            ORDER BY d.date_plan ASC
        ";

        return $this->db->query($sql, [$start_date, $end_date])->result_array();
    }

    /**
     * Fetch full records for a set of IDs in one query (used by sendEmails).
     */
    public function get_records_by_ids(array $ids)
    {
        if (empty($ids)) {
            return [];
        }

        $this->db->select('d.id, t.client, t.address, t.email, d.name AS maintenance, d.date_plan AS target_date');
        $this->db->from('sep_septic_task_dates d');
        $this->db->join('sep_septic_task t', 't.septic_task_id = d.sep_septic_task_id', 'inner');
        $this->db->where_in('d.id', array_map('intval', $ids));

        return $this->db->get()->result_array();
    }

    /**
     * Returns TRUE if an email was already sent for this task_dates id.
     */
    public function email_already_sent($sep_septic_task_dates_id)
    {
        $this->db->where('sep_septic_task_dates_id', (int) $sep_septic_task_dates_id);
        return $this->db->count_all_results('email_logs') > 0;
    }

    /**
     * Insert a row into email_logs.
     * $data = ['sep_septic_task_dates_id' => int, 'email' => str, 'sent_at' => str]
     */
    public function save_email_log($data)
    {
        return $this->db->insert('email_logs', $data);
    }
}
