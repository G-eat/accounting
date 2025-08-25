<?php
namespace App\Services;

class ExpenseValidationService
{
    public static function validate(array $data): array
    {
        $errors = [];

        if (empty($data['category_id']) || !is_numeric($data['category_id'])) {
            $errors[] = "Category is required.";
        }

        if (empty($data['description'])) {
            $errors[] = "Description is required.";
        } elseif (strlen($data['description']) < 3) {
            $errors[] = "Description must be at least 3 characters.";
        }

        if (!isset($data['amount']) || !is_numeric($data['amount'])) {
            $errors[] = "Amount must be a number.";
        } elseif ($data['amount'] <= 0) {
            $errors[] = "Amount must be greater than zero.";
        }

        if (empty($data['date'])) {
            $errors[] = "Date is required.";
        } elseif (!self::isValidDate($data['date'])) {
            $errors[] = "Invalid date format. Use YYYY-MM-DD.";
        }

        return $errors;
    }

    private static function isValidDate(string $date): bool
    {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
}
