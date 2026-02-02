<?php
// app/models/Vehicle.php
declare(strict_types=1);

class Vehicle extends Model {
    public function all(array $filters = []): array {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = "(name LIKE :q OR brand LIKE :q OR model LIKE :q OR plate_no LIKE :q)";
            $params['q'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['type'])) {
            $where[] = "type = :type";
            $params['type'] = $filters['type'];
        }
        if (!empty($filters['availability']) && in_array($filters['availability'], ['available','maintenance'], true)) {
            $where[] = "status = :status";
            $params['status'] = $filters['availability'];
        }
        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $where[] = "price_per_day <= :max_price";
            $params['max_price'] = (float)$filters['max_price'];
        }

        $sql = "SELECT * FROM vehicles";
        if ($where) $sql .= " WHERE " . implode(" AND ", $where);
        $sql .= " ORDER BY id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM vehicles WHERE id=:id");
        $stmt->execute(['id'=>$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO vehicles(type,name,brand,model,plate_no,price_per_day,status)
            VALUES(:type,:name,:brand,:model,:plate,:price,:status)
        ");
        return $stmt->execute([
            'type'=>$data['type'],
            'name'=>$data['name'],
            'brand'=>$data['brand'],
            'model'=>$data['model'],
            'plate'=>$data['plate_no'],
            'price'=>(float)$data['price_per_day'],
            'status'=>$data['status'],
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE vehicles SET type=:type,name=:name,brand=:brand,model=:model,plate_no=:plate,
                price_per_day=:price,status=:status
            WHERE id=:id
        ");
        return $stmt->execute([
            'id'=>$id,
            'type'=>$data['type'],
            'name'=>$data['name'],
            'brand'=>$data['brand'],
            'model'=>$data['model'],
            'plate'=>$data['plate_no'],
            'price'=>(float)$data['price_per_day'],
            'status'=>$data['status'],
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM vehicles WHERE id=:id");
        return $stmt->execute(['id'=>$id]);
    }

    public function autocomplete(string $term): array {
        $stmt = $this->db->prepare("
            SELECT id, name, brand, model, plate_no
            FROM vehicles
            WHERE name LIKE :t OR brand LIKE :t OR model LIKE :t OR plate_no LIKE :t
            ORDER BY id DESC LIMIT 10
        ");
        $stmt->execute(['t' => "%$term%"]);
        return $stmt->fetchAll();
    }
}
