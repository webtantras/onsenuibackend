<?php

namespace App\Database\Seeds;

use App\Models\AdminProfileModel;
use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Models\UserModel;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        /** @var UserModel $users */
        $users = model(setting('Auth.userProvider'));

        $email = 'admin@example.com';
        $user  = $users->findByCredentials(['email' => $email]);

        if ($user === null) {
            $newUser = $users->createNewUser([
                'username' => 'admin',
                'email'    => $email,
                'password' => 'Admin@12345',
            ]);

            $users->save($newUser);
            $user = $users->findById($users->getInsertID());
            $users->addToDefaultGroup($user);
        }

        $user->activate();
        $user->syncGroups('admin');

        $profiles = new AdminProfileModel();
        $existing = $profiles->where('user_id', $user->id)->first();

        $data = [
            'user_id'      => $user->id,
            'full_name'    => 'Dummy Admin',
            'designation'  => 'Content Manager',
            'phone'        => '+91-9000000000',
            'bio'          => 'Default admin profile for managing detached frontend content.',
        ];

        if ($existing === null) {
            $profiles->insert($data);
        } else {
            $profiles->update($existing['id'], $data);
        }
    }
}

