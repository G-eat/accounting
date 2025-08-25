<?php
namespace App\Controllers;

use App\Models\Expense;
use Core\Controller;
use App\Services\FilterValidationService;
use Mpdf\Mpdf;

class ReportController extends Controller
{
    protected Expense $expense;
    private string $userEmail;
    private FilterValidationService $filterService;

    public function __construct()
    {
        $this->expense = new Expense();
        $this->auth();
        $this->userEmail = $_SESSION['user_email'];
        $this->filterService = new FilterValidationService();
    }

    public function index()
    {
        try {
            $userId = $this->getUserId();
            $filters = $this->filterService->validateFilters($_GET, $userId);
            $data = $this->expense->getReport($filters);
            $this->view('reports/index', $data);
        } catch (\Throwable $e) {
            $this->view('reports/index', ['error' => 'Failed to load report.']);
        }
    }

    public function downloadPdf()
    {
        try {
            $userId = $this->getUserId();
            $filters = $this->filterService->validateFilters($_GET, $userId);
            $data = $this->expense->getReport($filters);
            $html = $this->buildHtml($data);

            $mpdf = new Mpdf();
            $mpdf->WriteHTML($html);

            $mpdf->Output('expense_report.pdf', 'D');
            exit;
        } catch (\Throwable $e) {
            $this->view('reports/index', ['error' => 'Failed to generate PDF.']);
        }
    }

    private function buildHtml($data)
    {
        $html = '<h1>Expense Report</h1>';
        foreach ($data['expensesByCategory'] as $category => $expenses) {
            $html .= '<h2>' . htmlspecialchars($category) . '</h2>';
            $html .= '<table border="1" cellpadding="5" width="100%">';
            $html .= '<tr><th>Date</th><th>Description</th><th>Amount</th></tr>';
            foreach ($expenses as $expense) {
                $html .= '<tr>';
                $html .= '<td>' . htmlspecialchars($expense['date']) . '</td>';
                $html .= '<td>' . htmlspecialchars($expense['description']) . '</td>';
                $html .= '<td>' . number_format($expense['amount'], 2) . '</td>';
                $html .= '</tr>';
            }
            $html .= '<tr style="background:#f0f0f0;"><th colspan="3">Total: ' . number_format(array_sum(array_column($expenses, 'amount')), 2) . '</th></tr>';
            $html .= '</table><br>';
        }
        $html .= '<h3>Overall Total: ' . number_format($data['overallTotal'], 2) . '</h3>';

        return $html;
    }

    private function getUserId() {
        try {
            $userModel = new \App\Models\User();
            $user = $userModel->findByEmail($this->userEmail);
            if (!$user || !isset($user['id'])) {
                throw new \Exception('User not found');
            }
            return $user['id'];
        } catch (\Throwable $e) {
            // Handle as needed, e.g. logout or redirect
            header('Location: /login');
            exit;
        }
    }
}
