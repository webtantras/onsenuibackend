<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminProfileModel;
use CodeIgniter\Shield\Entities\User;

class DashboardController extends BaseController
{
    public function index()
    {
        /** @var User $user */
        $user = auth()->user();

        return view('admin/dashboard', [
            'pageTitle' => 'Dashboard',
            'user'      => $user,
        ]);
    }

    public function profile()
    {
        /** @var User $user */
        $user = auth()->user();

        $profiles = new AdminProfileModel();
        $profile  = $profiles->where('user_id', $user->id)->first();

        return view('admin/profile', [
            'pageTitle' => 'Profile',
            'user'      => $user,
            'profile'   => $profile,
        ]);
    }

    public function updateProfile()
    {
        /** @var User $user */
        $user = auth()->user();

        $rules = [
            'full_name'   => 'required|min_length[2]|max_length[150]',
            'designation' => 'permit_empty|max_length[120]',
            'phone'       => 'permit_empty|max_length[30]',
            'bio'         => 'permit_empty|max_length[2000]',
        ];

        if (! $this->validateData($this->request->getPost(), $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $profiles = new AdminProfileModel();
        $profile  = $profiles->where('user_id', $user->id)->first();
        $data     = [
            'user_id'      => $user->id,
            'full_name'    => (string) $this->request->getPost('full_name'),
            'designation'  => (string) $this->request->getPost('designation'),
            'phone'        => (string) $this->request->getPost('phone'),
            'bio'          => (string) $this->request->getPost('bio'),
        ];

        if ($profile === null) {
            $profiles->insert($data);
        } else {
            $profiles->update($profile['id'], $data);
        }

        return redirect()->to(site_url('secure-admin-panel/profile'))->with('message', 'Profile updated successfully.');
    }
}

