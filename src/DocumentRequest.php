<?php

declare(strict_types=1);

namespace App;

/**
 * Data-access for `document_requests`. Each request is linked to a
 * resident (resident_id -> residents.id).
 */
final class DocumentRequest
{
    /** Valid document types -> human label. @return array<string,string> */
    public static function types(): array
    {
        return [
            'barangay_clearance'        => 'Barangay Clearance',
            'certificate_of_residency'  => 'Certificate of Residency',
            'certificate_of_indigency'  => 'Certificate of Indigency',
            'business_permit'           => 'Business Permit',
            'other'                     => 'Other',
        ];
    }

    /** Valid statuses. @return array<int,string> */
    public static function statuses(): array
    {
        return ['pending', 'processing', 'released', 'rejected'];
    }

    /**
     * List requests joined with the resident's name.
     * @return array<int,array<string,mixed>>
     */
    public static function all(string $search = ''): array
    {
        $sql = 'SELECT dr.*, CONCAT(r.last_name, ", ", r.first_name) AS resident_name
                FROM document_requests dr
                JOIN residents r ON r.id = dr.resident_id';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE r.last_name LIKE :s OR r.first_name LIKE :s OR dr.document_type LIKE :s';
            $params[':s'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY dr.requested_at DESC';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** @return array<string,mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM document_requests WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** @param array<string,mixed> $data */
    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO document_requests (resident_id, document_type, purpose, status)
             VALUES (:resident_id, :document_type, :purpose, :status)'
        );
        $stmt->execute(self::bind($data));
        return (int) Database::connection()->lastInsertId();
    }

    /** @param array<string,mixed> $data */
    public static function update(int $id, array $data): void
    {
        $params = self::bind($data);
        $params[':id'] = $id;
        // Stamp release time when status becomes "released".
        $released = ($data['status'] ?? '') === 'released' ? date('Y-m-d H:i:s') : null;
        $params[':released_at'] = $released;
        $stmt = Database::connection()->prepare(
            'UPDATE document_requests SET
                resident_id = :resident_id, document_type = :document_type,
                purpose = :purpose, status = :status, released_at = :released_at
             WHERE id = :id'
        );
        $stmt->execute($params);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM document_requests WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public static function count(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM document_requests')->fetchColumn();
    }

    public static function pendingCount(): int
    {
        return (int) Database::connection()
            ->query("SELECT COUNT(*) FROM document_requests WHERE status IN ('pending','processing')")
            ->fetchColumn();
    }

    /**
     * @param array<string,mixed> $data
     * @return array<string,mixed>
     */
    private static function bind(array $data): array
    {
        return [
            ':resident_id'   => (int) ($data['resident_id'] ?? 0),
            ':document_type' => $data['document_type'] ?? 'barangay_clearance',
            ':purpose'       => trim((string) ($data['purpose'] ?? '')) ?: null,
            ':status'        => $data['status'] ?? 'pending',
        ];
    }
}
