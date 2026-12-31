<?php
/**
 * Simpan pinjaman dan tolak baki dalam SATU transaksi
 * Save the loan and reduce the balance in ONE transaction
 *
 * @param array<int, int> $items [equipment_id => quantity]
 */
function createLoan(PDO $pdo, string $borrower, array $items): int
{
    $pdo->beginTransaction();
    try {
        $pdo->prepare('INSERT INTO loans (borrower_name, loan_date) VALUES (?, CURDATE())')
            ->execute([$borrower]);
        $loanId = (int) $pdo->lastInsertId();

        $addItem = $pdo->prepare(
            'INSERT INTO loan_items (loan_id, equipment_id, quantity) VALUES (?, ?, ?)'
        );
        $reduce = $pdo->prepare(
            'UPDATE equipment SET quantity = quantity - ? WHERE id = ? AND quantity >= ?'
        );

        foreach ($items as $equipmentId => $quantity) {
            $reduce->execute([$quantity, $equipmentId, $quantity]);
            if ($reduce->rowCount() === 0) {
                throw new DomainException('Baki peralatan tidak mencukupi.');
            }
            $addItem->execute([$loanId, $equipmentId, $quantity]);
        }

        $pdo->commit();
        return $loanId;
    } catch (Throwable $error) {
        $pdo->rollBack();
        throw $error;
    }
}