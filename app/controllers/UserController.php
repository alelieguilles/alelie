<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class UserController extends Controller {

    public function __construct()
    {
        parent::__construct();
        $this->call->database();
        $this->call->model('UserModel');
        $this->call->library('Session');
        $this->call->library('Pagination'); // Ensure pagination is loaded
    }

    /** Show paginated list of users */
    public function show()
    {
        $page = $this->io->get('page') ?? 1;
        $q = trim($this->io->get('q') ?? '');

        $records_per_page = 10;
        $all = $this->UserModel->page($q, $records_per_page, $page);
        $data['user'] = $all['records'];
        $total_rows = $all['total_rows'];

        $this->pagination->set_options([
            'first_link'     => '⏮ First',
            'last_link'      => 'Last ⏭',
            'next_link'      => 'Next →',
            'prev_link'      => '← Prev',
            'page_delimiter' => '&page='
        ]);

        $this->pagination->set_theme('tailwind');
        $this->pagination->initialize($total_rows, $records_per_page, $page, site_url('user/show').'?q='.$q);

        $data['page'] = $this->pagination->paginate();
        $data['current_role'] = $this->session->userdata('role') ?? 'user';

        $this->call->view('students/show', $data);
    }

    /** Create new user */
    public function create()
    {
        if ($this->io->method() === 'post') {
            $username = trim($this->io->post('username') ?? '');
            $email    = trim($this->io->post('email') ?? '');
            $password = trim($this->io->post('password') ?? '');
            $role     = $this->io->post('role') ?? 'user';

            if (empty($username) || empty($email) || empty($password) || empty($role)) {
                show_error('⚠️ All fields are required.');
                return;
            }

            $data = [
                'username' => $username,
                'email'    => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role'     => $role
            ];

            if ($this->UserModel->insert($data)) {
                redirect('user/show');
            } else {
                show_error('❌ Failed to create user.');
            }
        } else {
            $this->call->view('students/create');
        }
    }

    /** Update user info */
    public function update($id)
    {
        $data['user'] = $this->UserModel->find($id);

        if ($this->io->method() === 'post') {
            $username = trim($this->io->post('username') ?? '');
            $email    = trim($this->io->post('email') ?? '');
            $role     = $this->io->post('role') ?? 'user';

            if (empty($username) || empty($email)) {
                show_error('⚠️ Username and Email are required.');
                return;
            }

            $update_data = [
                'username' => $username,
                'email'    => $email,
                'role'     => $role
            ];

            if ($this->UserModel->update($id, $update_data)) {
                redirect('user/show');
            } else {
                show_error('❌ Update failed.');
            }
        } else {
            $this->call->view('students/update', $data);
        }
    }

    /** Delete user */
    public function delete($id)
    {
        if ($this->UserModel->delete($id)) {
            redirect('user/show');
        } else {
            show_error('❌ Delete failed.');
        }
    }

    /** Handle login */
    public function login()
    {
        if ($this->io->method() === 'post') {
            $username = trim($this->io->post('username') ?? '');
            $password = trim($this->io->post('password') ?? '');

            if (empty($username) || empty($password)) {
                $data['error'] = '⚠️ Username and password are required.';
                $this->call->view('user_auth/login', $data);
                return;
            }

            $user = $this->UserModel->login($username, $password);

            if ($user) {
                $this->session->set_userdata('user_id', $user['id']);
                $this->session->set_userdata('username', $user['username']);
                $this->session->set_userdata('role', $user['role']);
                redirect('user/show');
            } else {
                $data['error'] = '❌ Invalid username or password.';
                $this->call->view('user_auth/login', $data);
            }
        } else {
            $this->call->view('user_auth/login');
        }
    }

    /** Register new account */
    public function register()
    {
        if ($this->io->method() === 'post') {
            $username = trim($this->io->post('username') ?? '');
            $email    = trim($this->io->post('email') ?? '');
            $password = trim($this->io->post('password') ?? '');
            $role     = $this->io->post('role') ?? 'user';

            if (empty($username) || empty($email) || empty($password)) {
                $data['error'] = '⚠️ Please fill all fields.';
                $this->call->view('user_auth/register', $data);
                return;
            }

            $data = [
                'username' => $username,
                'email'    => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role'     => $role
            ];

            if ($this->UserModel->register($data)) {
                redirect('login');
            } else {
                $data['error'] = '❌ Registration failed. Try again.';
                $this->call->view('user_auth/register', $data);
            }
        } else {
            $this->call->view('user_auth/register');
        }
    }

    /** Logout */
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}
