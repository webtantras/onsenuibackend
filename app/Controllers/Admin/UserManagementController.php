<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\UserModel;

class UserManagementController extends BaseController
{
    public function index()
    {
        $userModel = $this->users();
        $users = $userModel
            ->withIdentities()
            ->withGroups()
            ->orderBy('id', 'DESC')
            ->paginate(20);

        return view('admin/users/index', [
            'pageTitle' => 'User Management',
            'users'     => $users,
            'pager'     => $userModel->pager,
            'actor'     => $this->currentUser(),
        ]);
    }

    public function edit(int $id)
    {
        $user = $this->users()->withIdentities()->withGroups()->findById($id);
        if ($user === null) {
            return redirect()->to(site_url('secure-admin-panel/users'))->with('error', 'User not found.');
        }

        if (! $this->canManageUser($this->currentUser(), $user)) {
            return redirect()->to(site_url('secure-admin-panel/users'))->with('error', 'You are not allowed to manage this user.');
        }

        return view('admin/users/edit', [
            'pageTitle' => 'Edit User',
            'user'      => $user,
            'groups'    => $this->assignableGroups($this->currentUser()),
            'actor'     => $this->currentUser(),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $user = $this->users()->withIdentities()->withGroups()->findById($id);
        if ($user === null) {
            return redirect()->to(site_url('secure-admin-panel/users'))->with('error', 'User not found.');
        }

        $actor = $this->currentUser();
        if (! $this->canManageUser($actor, $user)) {
            return redirect()->to(site_url('secure-admin-panel/users'))->with('error', 'You are not allowed to manage this user.');
        }

        $rules = [
            'group'  => 'required|string',
            'active' => 'required|in_list[0,1]',
        ];

        if (! $this->validateData($this->request->getPost(), $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $group = strtolower((string) $this->request->getPost('group'));
        if (! in_array($group, $this->assignableGroups($actor), true)) {
            return redirect()->back()->withInput()->with('error', 'Invalid role selected.');
        }

        $user->syncGroups($group);

        if ((string) $this->request->getPost('active') === '1') {
            $user->activate();
        } else {
            if ($user->id === $actor->id) {
                return redirect()->back()->withInput()->with('error', 'You cannot deactivate your own account.');
            }
            $user->deactivate();
        }

        return redirect()->to(site_url('secure-admin-panel/users/edit/' . $user->id))
            ->with('message', 'User access updated successfully.');
    }

    public function ban(int $id): RedirectResponse
    {
        $user = $this->users()->withIdentities()->withGroups()->findById($id);
        if ($user === null) {
            return redirect()->to(site_url('secure-admin-panel/users'))->with('error', 'User not found.');
        }

        $actor = $this->currentUser();
        if (! $this->canManageUser($actor, $user)) {
            return redirect()->to(site_url('secure-admin-panel/users'))->with('error', 'You are not allowed to manage this user.');
        }
        if ($user->id === $actor->id) {
            return redirect()->back()->with('error', 'You cannot ban your own account.');
        }

        $reason = trim((string) $this->request->getPost('reason'));
        $user->ban($reason !== '' ? $reason : 'Restricted by admin.');

        return redirect()->back()->with('message', 'User has been banned.');
    }

    public function unban(int $id): RedirectResponse
    {
        $user = $this->users()->withIdentities()->withGroups()->findById($id);
        if ($user === null) {
            return redirect()->to(site_url('secure-admin-panel/users'))->with('error', 'User not found.');
        }

        if (! $this->canManageUser($this->currentUser(), $user)) {
            return redirect()->to(site_url('secure-admin-panel/users'))->with('error', 'You are not allowed to manage this user.');
        }

        $user->unBan();

        return redirect()->back()->with('message', 'User has been unbanned.');
    }

    protected function users(): UserModel
    {
        $provider = model(setting('Auth.userProvider'));
        assert($provider instanceof UserModel);

        return $provider;
    }

    protected function currentUser(): User
    {
        /** @var User $user */
        $user = auth()->user();

        return $user;
    }

    protected function canManageUser(User $actor, User $target): bool
    {
        if ($actor->inGroup('superadmin')) {
            return true;
        }

        // Admin cannot manage superadmins.
        if ($target->inGroup('superadmin')) {
            return false;
        }

        // Admin can manage everyone else.
        return $actor->inGroup('admin');
    }

    /**
     * @return list<string>
     */
    protected function assignableGroups(User $actor): array
    {
        $all = array_keys(setting('AuthGroups.groups'));
        if ($actor->inGroup('superadmin')) {
            return $all;
        }

        return array_values(array_diff($all, ['superadmin', 'admin']));
    }
}
