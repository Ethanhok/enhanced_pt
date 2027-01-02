<?php

require_once 'models/dashboardmodel.php';

class DashboardController {
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['staff']) || $_SESSION['staff']['fld_staff_role'] !== 'Admin') {
            header("Location: " . BASE_URL . "index.php");
            exit();
        }
        $this->model = new DashboardModel();
    }

    public function index() {
        $bestSellingProducts = $this->model->getBestSellingProducts();
        $salesByStaff        = $this->model->getSalesByStaff();

        $productAnalysis = $this->askGemini("Best-Selling Products", $bestSellingProducts);
        $staffAnalysis   = $this->askGemini("Sales by Staff", $salesByStaff);

        include 'views/dashboard.php';
    }

    private function askGemini($title, $data) {
      require_once __DIR__ . '/../config.php';
        $apiKey = GEMINI_API_KEY;
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key=" . $apiKey;

      $prompt = "Analyze {$title} in 3 short bullet points based ONLY on this data (do not fabricate numbers). Use RM (not $). Do not use markdown bolding (**):\n" . json_encode($data);
        

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            "contents" => [["parts" => [["text" => $prompt]]]]
        ]));

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);
        return $result['candidates'][0]['content']['parts'][0]['text'] ?? ($result['error']['message'] ?? curl_error($ch));
    }
}