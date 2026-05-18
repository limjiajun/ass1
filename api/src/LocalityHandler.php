<?php
/**
 * LocalityHandler.php — CRUD for LY_DBKU_Locality
 *
 * Endpoints:
 *   GET    /api/locality              – list all (paginated, filterable)
 *   GET    /api/locality/{id}         – single record
 *   POST   /api/locality              – create
 *   PUT    /api/locality/{id}         – update
 *   DELETE /api/locality/{id}         – delete
 */
class LocalityHandler {

    private PDO    $db;
    private string $table  = 'LY_DBKU_LOCALITY';
    private string $schema = 'public';

    // Columns allowed for filtering (use actual DB column names)
    private array $allowedFilters = [
        'id',
        'Locality_C',
        'Locality_N',
        'Road_Name',
    ];

    // Columns allowed for insert / update (use actual DB column names)
    private array $writableCols = [
        'Locality_C',
        'Locality_N',
        'Road_Name',
    ];

    public function __construct(PDO $db) { $this->db = $db; }

    /* ── Helpers ─────────────────────────────────────────────────── */

    private function tbl(): string {
        return '"' . $this->schema . '"."' . $this->table . '"';
    }

    private function geoSelect(): string {
        return "ST_AsGeoJSON(geom) AS geometry";
    }

    private function toFeature(array $row): array {
        $geometry = null;
        if (!empty($row['geometry'])) {
            $geometry = json_decode($row['geometry'], true);
        }
        unset($row['geometry']);
        return [
            'type'       => 'Feature',
            'geometry'   => $geometry,
            'properties' => $row,
        ];
    }

    /* ── READ ALL ────────────────────────────────────────────────── */
    public function getAll(array $params): void {
        $where  = [];
        $binds  = [];
        $limit  = min((int)($params['limit']  ?? 50), 200);
        $offset = max((int)($params['offset'] ?? 0),  0);

        foreach ($this->allowedFilters as $col) {
            $paramKey = strtolower(str_replace([' ', '.'], '_', $col));
            $value    = $params[$col] ?? $params[$paramKey] ?? null;
            if (isset($value) && $value !== '') {
                $bindKey         = ':f_' . $paramKey;
                // Locality_N supports partial case-insensitive search
                if ($col === 'Locality_N') {
                    $where[]         = "\"$col\" ILIKE $bindKey";
                    $binds[$bindKey] = '%' . Validator::sanitise($value) . '%';
                } else {
                    $where[]         = "\"$col\" = $bindKey";
                    $binds[$bindKey] = Validator::sanitise($value);
                }
            }
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $hasGeom  = $this->hasGeomColumn();
        $geoCol   = $hasGeom ? ', ' . $this->geoSelect() : '';

        $sql  = "SELECT *{$geoCol} FROM {$this->tbl()} $whereSql
                 ORDER BY id LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($binds as $k => $v) { $stmt->bindValue($k, $v); }
        $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $cntStmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->tbl()} $whereSql");
        foreach ($binds as $k => $v) { $cntStmt->bindValue($k, $v); }
        $cntStmt->execute();
        $total = (int)$cntStmt->fetchColumn();

        $features = $hasGeom ? array_map([$this, 'toFeature'], $rows) : $rows;

        Response::success([
            'type'     => 'FeatureCollection',
            'total'    => $total,
            'limit'    => $limit,
            'offset'   => $offset,
            'count'    => count($features),
            'features' => $features,
        ]);
    }

    /* ── READ ONE ────────────────────────────────────────────────── */
    public function getOne(int $id): void {
        $hasGeom = $this->hasGeomColumn();
        $geoCol  = $hasGeom ? ', ' . $this->geoSelect() : '';
        $stmt    = $this->db->prepare(
            "SELECT * $geoCol FROM {$this->tbl()} WHERE id = :id"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) { Response::error('Record not found.', 404); }
        Response::success($hasGeom ? $this->toFeature($row) : $row);
    }

    /* ── CREATE ──────────────────────────────────────────────────── */
    public function create(array $body): void {
        $v = new Validator($body);
        $v->required('Locality_C')->maxLength('Locality_C', 50)
          ->required('Locality_N')->maxLength('Locality_N', 255);
        if (!$v->passes()) { Response::error('Validation failed.', 422, $v->errors()); }

        $cols = $vals = $binds = [];
        foreach ($this->writableCols as $col) {
            if (array_key_exists($col, $body)) {
                $bindKey         = ':c_' . preg_replace('/[^a-zA-Z0-9]/', '_', $col);
                $cols[]          = "\"$col\"";
                $vals[]          = $bindKey;
                $binds[$bindKey] = $v->get($col);
            }
        }

        if (!empty($body['geometry'])) {
            $cols[]         = '"geom"';
            $vals[]         = 'ST_SetSRID(ST_GeomFromGeoJSON(:geom), 4326)';
            $binds[':geom'] = json_encode($body['geometry']);
        }

        if (empty($cols)) { Response::error('No valid fields provided.', 422); }

        $sql  = "INSERT INTO {$this->tbl()} (" . implode(',', $cols) . ")
                 VALUES (" . implode(',', $vals) . ") RETURNING id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($binds);
        $this->getOne((int)$stmt->fetchColumn());
    }

    /* ── UPDATE ──────────────────────────────────────────────────── */
    public function update(int $id, array $body): void {
        $chk = $this->db->prepare("SELECT id FROM {$this->tbl()} WHERE id = :id");
        $chk->execute([':id' => $id]);
        if (!$chk->fetch()) { Response::error('Record not found.', 404); }

        $sets = $binds = [];
        $vld  = new Validator($body);
        foreach ($this->writableCols as $col) {
            if (array_key_exists($col, $body)) {
                $bindKey         = ':u_' . preg_replace('/[^a-zA-Z0-9]/', '_', $col);
                $sets[]          = "\"$col\" = $bindKey";
                $binds[$bindKey] = $vld->get($col);
            }
        }

        if (!empty($body['geometry'])) {
            $sets[]         = '"geom" = ST_SetSRID(ST_GeomFromGeoJSON(:geom), 4326)';
            $binds[':geom'] = json_encode($body['geometry']);
        }

        if (empty($sets)) { Response::error('No valid fields to update.', 422); }

        $binds[':id'] = $id;
        $this->db->prepare(
            "UPDATE {$this->tbl()} SET " . implode(', ', $sets) . " WHERE id = :id"
        )->execute($binds);
        $this->getOne($id);
    }

    /* ── DELETE ──────────────────────────────────────────────────── */
    public function delete(int $id): void {
        $chk = $this->db->prepare("SELECT id FROM {$this->tbl()} WHERE id = :id");
        $chk->execute([':id' => $id]);
        if (!$chk->fetch()) { Response::error('Record not found.', 404); }
        $this->db->prepare("DELETE FROM {$this->tbl()} WHERE id = :id")->execute([':id' => $id]);
        Response::success(null, 200, "Locality $id deleted successfully.");
    }

    /* ── Utility ─────────────────────────────────────────────────── */
    private function hasGeomColumn(): bool {
        try {
            $stmt = $this->db->prepare(
                "SELECT column_name FROM information_schema.columns
                 WHERE table_schema = :s AND table_name = :t AND column_name = 'geom'"
            );
            $stmt->execute([':s' => $this->schema, ':t' => $this->table]);
            return (bool)$stmt->fetch();
        } catch (Exception $e) { return false; }
    }
}