<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class UserModel extends Model {
    protected $table = 'user';
    protected $primary_key = 'id';

    public function __construct()
    {
        parent::__construct();
    }

    public function page($q = '', $records_per_page = null, $page = null)
    {
        $query = $this->db->table($this->table);

        // ✅ FIXED: Removed non-existent columns (first_name, last_name)
        if (!empty($q)) {
            $query->like('id', '%'.$q.'%')
                  ->or_like('username', '%'.$q.'%')
                  ->or_like('email', '%'.$q.'%')
                  ->or_like('role', '%'.$q.'%');
        }

        if (is_null($page)) {
            return $query->get_all();
        }

        $countQuery = clone $query;
        $data['total_rows'] = $countQuery->select_count('*', 'count')->get()['count'];
        $data['records'] = $query->pagination($records_per_page, $page)->get_all();

        return $data;
    }

    public function insert($data)
    {
        return $this->db->table($this->table)->insert($data);
    }

    public function find($id, $with_deleted = false)
    {
        $query = $this->db->table($this->table)
                          ->where($this->primary_key, $id);

        return $query->get();
    }

    public function update($id, $data)
    {
        return $this->db->table($this->table)
                        ->where($this->primary_key, $id)
                        ->update($data);
    }

    public function delete($id)
    {
        return $this->db->table($this->table)
                        ->where($this->primary_key, $id)
                        ->delete();
    }

    public function register($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->db->table($this->table)->insert($data);
    }

    public function login($username, $password)
    {
        $user = $this->db->table($this->table)
                         ->where('username', $username)
                         ->or_where('email', $username)
                         ->get();

        if ($user && isset($user['password']) && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }
}
