<?php

namespace App\Controllers;
use App\Models\UsersModel;
use App\Models\AdvertisementModel;

class DashboardController extends BaseController
{   
    public function index()
    {   
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userModel = new UsersModel();
        $advertisementModel = new AdvertisementModel();

        $data = [
            'totalMale' => $userModel->where('gender', 'male')->countAllResults(),
            'totalFemale' => $userModel->where('gender', 'female')->countAllResults(),
            'inactiveUsers' => $userModel->where('status', 'inactive')->countAllResults(),
            'advertisement' => $advertisementModel->select('*')->countAllResults(),
        ];

        return view('dashboard' , $data);
    }
}
