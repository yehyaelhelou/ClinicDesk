<?php
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';

class DashboardController {
    private $appointmentModel;
    private $userModel;
    private $doctorModel;

    public function __construct() {
        Auth::requireRole('admin', 'doctor', 'patient');
        $this->appointmentModel = new AppointmentModel();
        $this->userModel = new UserModel();
        $this->doctorModel = new DoctorModel();
    }

    public function index() {
        $role = Auth::role();
        $user = Auth::currentUser();

        if ($role === 'admin') {
            $userStats = $this->userModel->getRoleStats();
            $apptStats = $this->appointmentModel->getAdminDashboardStats();
            $recentAppointments = $this->appointmentModel->getRecentAppointments(5);
            
            $stats = [
                'total_users' => $this->userModel->countAll(),
                'users_by_role' => $userStats,
                'appointments_today' => $apptStats['today']
            ];
            require_once __DIR__ . '/../views/dashboard/admin.php';

        } elseif ($role === 'doctor') {
            $doctorInfo = $this->doctorModel->findByUserId($user['id']);
            $doctorId = $doctorInfo['id'] ?? 0;
            
            $stats = $this->appointmentModel->getDoctorDashboardStats($doctorId);
            $todayAppointments = $this->appointmentModel->getDoctorToday($doctorId);
            $upcomingAppointments = $this->appointmentModel->getDoctorUpcoming($doctorId, 5);
            
            require_once __DIR__ . '/../views/dashboard/doctor.php';

        } elseif ($role === 'patient') {
            $stats = $this->appointmentModel->getPatientDashboardStats($user['id']);
            $nextAppointment = $this->appointmentModel->getPatientUpcoming($user['id']);
            
            require_once __DIR__ . '/../views/dashboard/patient.php';
        }
    }
}