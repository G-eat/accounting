<?php
namespace App\Services;

class FilterValidationService
{
    public function validateFilters(array $input, int $userId): array
    {
        $categoryId = isset($input['category_id']) ? (int) $input['category_id'] : null;
        $dateFrom   = !empty($input['date_from']) ? $this->validateDate($input['date_from']) : null;
        $dateTo     = !empty($input['date_to']) ? $this->validateDate($input['date_to']) : null;
        $amountMin  = isset($input['amount_min']) && is_numeric($input['amount_min']) ? (float) $input['amount_min'] : null;
        $amountMax  = isset($input['amount_max']) && is_numeric($input['amount_max']) ? (float) $input['amount_max'] : null;

        return [
            'user_id'    => $userId,
            'category_id'=> $categoryId,
            'date_from'  => $dateFrom,
            'date_to'    => $dateTo,
            'amount_min' => $amountMin,
            'amount_max' => $amountMax,
        ];
    }

    private function validateDate(string $date): ?string
    {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return ($d && $d->format('Y-m-d') === $date) ? $date : null;
    }
}
