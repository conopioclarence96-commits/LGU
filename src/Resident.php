<?php

declare(strict_types=1);

namespace App;

/**
 * Data-access for the `residents` table.
 */
final class Resident
{
    /** @return array<int,array<string,mixed>> */
    public static function all(string $search = ''): array
    {
        $sql = 'SELECT * FROM residents';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE first_name LIKE :s OR last_name LIKE :s OR barangay LIKE :s';
            $params[':s'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY last_name, first_name';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** @return array<string,mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM residents WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Options list for dropdowns: [id => "Last, First"]. @return array<int,string> */
    public static function options(): array
    {
        $rows = self::all();
        $out = [];
        foreach ($rows as $r) {
            $out[(int) $r['id']] = $r['last_name'] . ', ' . $r['first_name'];
        }
        return $out;
    }

    /** @param array<string,mixed> $data */
    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO residents
                (first_name, middle_name, last_name, gender, birthdate, civil_status,
                 address, barangay, contact_number, email)
             VALUES
                (:first_name, :middle_name, :last_name, :gender, :birthdate, :civil_status,
                 :address, :barangay, :contact_number, :email)'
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
            'UPDATE residents SET
                first_name = :first_name, middle_name = :middle_name, last_name = :last_name,
                gender = :gender, birthdate = :birthdate, civil_status = :civil_status,
                address = :address, barangay = :barangay, contact_number = :contact_number,
                email = :email
             WHERE id = :id'
        );
        $stmt->execute($params);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM residents WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public static function count(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM residents')->fetchColumn();
    }

    /**
     * Normalise a raw input array into bound parameters.
     * @param array<string,mixed> $data
     * @return array<string,mixed>
     */
    private static function bind(array $data): array
    {
        return [
            ':first_name'     => trim((string) ($data['first_name'] ?? '')),
            ':middle_name'    => self::nullable($data['middle_name'] ?? null),
            ':last_name'      => trim((string) ($data['last_name'] ?? '')),
            ':gender'         => $data['gender'] ?? 'male',
            ':birthdate'      => self::nullable($data['birthdate'] ?? null),
            ':civil_status'   => $data['civil_status'] ?? 'single',
            ':address'        => self::nullable($data['address'] ?? null),
            ':barangay'       => self::nullable($data['barangay'] ?? null),
            ':contact_number' => self::nullable($data['contact_number'] ?? null),
            ':email'          => self::nullable($data['email'] ?? null),
        ];
    }

    private static function nullable(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : $value;
        return ($value === '' || $value === null) ? null : (string) $value;
    }
}
