<?php

declare(strict_types=1);

namespace App;

/**
 * Data-access for the `officials` table.
 */
final class Official
{
    /** @return array<int,array<string,mixed>> */
    public static function all(string $search = ''): array
    {
        $sql = 'SELECT * FROM officials';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE full_name LIKE :s OR position LIKE :s OR barangay LIKE :s';
            $params[':s'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY status, full_name';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** @return array<string,mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM officials WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** @param array<string,mixed> $data */
    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO officials
                (full_name, position, barangay, term_start, term_end, contact_number, status)
             VALUES
                (:full_name, :position, :barangay, :term_start, :term_end, :contact_number, :status)'
        );
        $stmt->execute(self::bind($data));
        return (int) Database::connection()->lastInsertId();
    }

    /** @param array<string,mixed> $data */
    public static function update(int $id, array $data): void
    {
        $params = self::bind($data);
        $params[':id'] = $id;
        $stmt = Database::connection()->prepare(
            'UPDATE officials SET
                full_name = :full_name, position = :position, barangay = :barangay,
                term_start = :term_start, term_end = :term_end,
                contact_number = :contact_number, status = :status
             WHERE id = :id'
        );
        $stmt->execute($params);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM officials WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public static function count(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM officials')->fetchColumn();
    }

    /**
     * @param array<string,mixed> $data
     * @return array<string,mixed>
     */
    private static function bind(array $data): array
    {
        return [
            ':full_name'      => trim((string) ($data['full_name'] ?? '')),
            ':position'       => trim((string) ($data['position'] ?? '')),
            ':barangay'       => self::nullable($data['barangay'] ?? null),
            ':term_start'     => self::nullable($data['term_start'] ?? null),
            ':term_end'       => self::nullable($data['term_end'] ?? null),
            ':contact_number' => self::nullable($data['contact_number'] ?? null),
            ':status'         => $data['status'] ?? 'active',
        ];
    }

    private static function nullable(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : $value;
        return ($value === '' || $value === null) ? null : (string) $value;
    }
}
