<?php

declare(strict_types=1);

namespace App;

/**
 * Data-access for `complaints` (blotter). Optionally linked to a
 * resident via resident_id (nullable -> residents.id).
 */
final class Complaint
{
    /** Valid statuses. @return array<int,string> */
    public static function statuses(): array
    {
        return ['open', 'in_progress', 'resolved', 'dismissed'];
    }

    /**
     * List complaints with the linked resident name (if any).
     * @return array<int,array<string,mixed>>
     */
    public static function all(string $search = ''): array
    {
        $sql = 'SELECT c.*, CONCAT(r.last_name, ", ", r.first_name) AS resident_name
                FROM complaints c
                LEFT JOIN residents r ON r.id = c.resident_id';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE c.complainant_name LIKE :s OR c.respondent_name LIKE :s OR c.complaint_type LIKE :s';
            $params[':s'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY c.filed_at DESC';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** @return array<string,mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM complaints WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** @param array<string,mixed> $data */
    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO complaints
                (resident_id, complainant_name, respondent_name, complaint_type, description, status)
             VALUES
                (:resident_id, :complainant_name, :respondent_name, :complaint_type, :description, :status)'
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
            'UPDATE complaints SET
                resident_id = :resident_id, complainant_name = :complainant_name,
                respondent_name = :respondent_name, complaint_type = :complaint_type,
                description = :description, status = :status
             WHERE id = :id'
        );
        $stmt->execute($params);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM complaints WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public static function count(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM complaints')->fetchColumn();
    }

    public static function openCount(): int
    {
        return (int) Database::connection()
            ->query("SELECT COUNT(*) FROM complaints WHERE status IN ('open','in_progress')")
            ->fetchColumn();
    }

    /**
     * @param array<string,mixed> $data
     * @return array<string,mixed>
     */
    private static function bind(array $data): array
    {
        $residentId = (int) ($data['resident_id'] ?? 0);
        return [
            ':resident_id'      => $residentId > 0 ? $residentId : null,
            ':complainant_name' => trim((string) ($data['complainant_name'] ?? '')),
            ':respondent_name'  => trim((string) ($data['respondent_name'] ?? '')) ?: null,
            ':complaint_type'   => trim((string) ($data['complaint_type'] ?? '')),
            ':description'      => trim((string) ($data['description'] ?? '')) ?: null,
            ':status'           => $data['status'] ?? 'open',
        ];
    }
}
