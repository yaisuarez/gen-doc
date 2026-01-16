<?php
class DashboardController extends BaseController
{

    public function __construct()
    {
        parent::__construct();
        Session::requireLogin();
        $this->initModels();
    }

    protected function initModels()
    {
        // โหลด models ที่จำเป็น
        $this->loadModel('User');
        $this->loadModel('Group');
    }

    public function index()
    {
        $userModel = new User();
        $groupModel = new Group();

        // ดึงสถิติ
        $totalUsers = count($userModel->all());
        $activeUsers = count($userModel->where(['status' => 1]));
        $totalGroups = count($groupModel->all());

        // ดึงผู้ใช้ล่าสุด (5 คน)
        $latestUsers = $userModel->all();
        usort($latestUsers, function ($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        $latestUsers = array_slice($latestUsers, 0, 5);

        $data = [
            'title' => 'แดชบอร์ด',
            'active_menu' => 'dashboard',
            'username' => Session::get('username'),
            'fullname' => Session::get('fullname'),
            'email' => Session::get('email'),
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'totalGroups' => $totalGroups,
            'latestUsers' => $latestUsers
        ];

        $this->view('dashboard/index', $data);
    }
}
