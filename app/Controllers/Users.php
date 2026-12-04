<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Myth\Auth\Entities\User;
use Myth\Auth\Authorization\GroupModel;
use Myth\Auth\Models\UserModel;

class Users extends BaseController
{
    protected $auth;
    protected $config;
    protected $userModel;
    protected $groupModel;

    public function __construct()
    {
        $this->config     = config('Auth');
        $this->auth       = service('authentication');
        $this->userModel  = new UserModel();
        $this->groupModel = new GroupModel();
    }

    /**
     * Menampilkan daftar semua user
     */
    public function index()
    {
        $users = $this->userModel->findAll();
        $groups = $this->groupModel->findAll();

        $userList = [];
        foreach ($users as $user) {
            $userGroups = $this->groupModel->getGroupsForUser($user->id);
            $groupName = !empty($userGroups) ? $userGroups[0]['name'] : '-';
            $groupId   = !empty($userGroups) ? $userGroups[0]['group_id'] : null;

            $userList[] = [
                'user'       => $user,
                'group_name' => $groupName,
                'group_id'   => $groupId,
            ];
        }

        $data = [
            'title'    => 'User Management',
            'userList' => $userList,
            'groups'   => $groups,
        ];

        return view('users/index', $data);
    }

    /**
     * Form tambah user baru
     */
    public function add()
    {
        $data = [
            'title'  => 'Tambah Pengguna Baru',
            'config' => $this->config,
            'groups' => $this->groupModel->findAll(),
        ];

        return view('users/add', $data);
    }

    /**
     * Memproses penyimpanan user baru
     */
    public function store()
    {
        $rules = [
            'username'     => 'required|alpha_numeric_punct|min_length[3]|max_length[30]|is_unique[users.username]',
            'email'        => 'required|valid_email|is_unique[users.email]',
            'password'     => 'required|strong_password',
            'pass_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = new User([
            'email'      => $this->request->getPost('email'),
            'username'   => $this->request->getPost('username'),
            'fullname'   => $this->request->getPost('fullname') ?: null,
            'password'   => $this->request->getPost('password'),
            'user_image' => 'default.svg',
            'active'     => 1, // Langsung aktif saat dibuat admin
        ]);

        if (! $this->userModel->save($user)) {
            return redirect()->back()->withInput()->with('errors', $this->userModel->errors());
        }

        $userId = $this->userModel->getInsertID();
        $groupId = $this->request->getPost('group');

        if ($groupId) {
            $this->groupModel->addUserToGroup($userId, $groupId);
        } else {
            // Default user group jika tidak dipilih
            $defaultGroup = $this->groupModel->where('name', 'user')->first();
            if ($defaultGroup) {
                $this->groupModel->addUserToGroup($userId, $defaultGroup->id);
            }
        }

        return redirect()->to(site_url('users'))->with('message', 'User berhasil ditambahkan dan langsung aktif.');
    }

    /**
     * Mengubah status aktif / non-aktif akun user
     */
    public function activate()
    {
        $id = $this->request->getVar('id');
        $currentActive = $this->request->getVar('active');
        $newActive = ($currentActive == '1') ? 0 : 1;

        $this->userModel->update($id, [
            'active'        => $newActive,
            'activate_hash' => null,
        ]);

        $statusText = $newActive ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->to(site_url('users'))->with('message', "Status akun berhasil $statusText.");
    }

    /**
     * Form ubah password user oleh admin
     */
    public function changePassword($id = null)
    {
        if ($id === null) {
            return redirect()->to(site_url('users'));
        }

        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to(site_url('users'))->with('error', 'User tidak ditemukan.');
        }

        $data = [
            'title' => 'Ubah Password Pengguna',
            'user'  => $user,
        ];

        return view('users/set_password', $data);
    }

    /**
     * Memproses update password baru
     */
    public function setPassword()
    {
        $id = $this->request->getPost('id');
        $rules = [
            'password'     => 'required|strong_password',
            'pass_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to(site_url('users'))->with('error', 'User tidak ditemukan.');
        }

        $user->password = $this->request->getPost('password');
        $this->userModel->save($user);

        return redirect()->to(site_url('users'))->with('message', 'Password user berhasil diperbarui.');
    }

    /**
     * Mengubah hak akses / role grup user
     */
    public function changeGroup()
    {
        $userId  = $this->request->getPost('id');
        $groupId = $this->request->getPost('group');

        if (!empty($userId)) {
            $this->groupModel->removeUserFromAllGroups((int)$userId);
            if (!empty($groupId)) {
                $this->groupModel->addUserToGroup((int)$userId, (int)$groupId);
            }
        }

        return redirect()->to(site_url('users'))->with('message', 'Grup / Role user berhasil diperbarui.');
    }
}
