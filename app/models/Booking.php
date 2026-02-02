<?php
// app/models/Booking.php
declare(strict_types=1);

class Booking extends Model {
    public function isAvailable(int $vehicleId, string $start, string $end): bool {
        // overlap check: NOT (existing_end < start OR existing_start > end)
        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS c
            FROM bookings
            WHERE vehicle_id = :vid
              AND NOT (end_date < :s OR start_date > :e)
        ");
        $stmt->execute(['vid'=>$vehicleId,'s'=>$start,'e'=>$end]);
        $row = $stmt->fetch();
        return ((int)$row['c']) === 0;
    }

    public function create(int $userId, int $vehicleId, string $start, string $end, ?string $notes): bool {
        $stmt = $this->db->prepare("
            INSERT INTO bookings(user_id, vehicle_id, start_date, end_date, notes)
            VALUES(:uid,:vid,:s,:e,:n)
        ");
        return $stmt->execute(['uid'=>$userId,'vid'=>$vehicleId,'s'=>$start,'e'=>$end,'n'=>$notes]);
    }

    public function forUser(int $userId): array {
        $stmt = $this->db->prepare("
            SELECT b.*, v.name AS vehicle_name, v.plate_no
            FROM bookings b
            JOIN vehicles v ON v.id = b.vehicle_id
            WHERE b.user_id=:uid
            ORDER BY b.id DESC
        ");
        $stmt->execute(['uid'=>$userId]);
        return $stmt->fetchAll();
    }

    public function delete(int $bookingId, int $userId): bool {
        $stmt = $this->db->prepare("DELETE FROM bookings WHERE id=:id AND user_id=:uid");
        return $stmt->execute(['id'=>$bookingId,'uid'=>$userId]);
    }
}
