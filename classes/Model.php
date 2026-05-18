<?php
/**
 * classes/Model.php
 * Abstract base model — provides CRUD helpers using the Database singleton.
 */

abstract class Model
{
    /** Child classes must define the table name */
    protected static string $table = '';

    // ------------------------------------------------------------------
    // READ
    // ------------------------------------------------------------------

    /**
     * Fetch all rows, ordered by sort_order then id.
     */
    public static function all(): array
    {
        $t = static::$table;
        return Database::query("SELECT * FROM `{$t}` ORDER BY sort_order ASC, id ASC")->fetchAll();
    }

    /**
     * Fetch a single row by primary key.
     */
    public static function find(int $id): ?array
    {
        $t   = static::$table;
        $row = Database::query("SELECT * FROM `{$t}` WHERE id = ? LIMIT 1", [$id])->fetch();
        return $row ?: null;
    }

    /**
     * Fetch rows matching a set of WHERE conditions (ANDed together).
     * $conditions = ['tab_id' => 3]
     */
    public static function where(array $conditions, string $orderBy = 'sort_order ASC, id ASC'): array
    {
        $t      = static::$table;
        $wheres = [];
        $params = [];
        foreach ($conditions as $col => $val) {
            $wheres[] = "`{$col}` = ?";
            $params[] = $val;
        }
        $whereClause = implode(' AND ', $wheres);
        return Database::query("SELECT * FROM `{$t}` WHERE {$whereClause} ORDER BY {$orderBy}", $params)->fetchAll();
    }

    // ------------------------------------------------------------------
    // CREATE
    // ------------------------------------------------------------------

    /**
     * Insert a row and return the new auto-increment ID.
     * $data = ['column' => value, ...]   (no id / timestamps needed)
     */
    public static function create(array $data): int
    {
        $t       = static::$table;
        $cols    = array_keys($data);
        $holders = array_fill(0, count($cols), '?');
        $sql     = sprintf(
            'INSERT INTO `%s` (`%s`) VALUES (%s)',
            $t,
            implode('`, `', $cols),
            implode(', ', $holders)
        );
        Database::query($sql, array_values($data));
        return (int) Database::getInstance()->lastInsertId();
    }

    // ------------------------------------------------------------------
    // UPDATE
    // ------------------------------------------------------------------

    /**
     * Update a row by primary key.
     * Returns number of affected rows.
     */
    public static function update(int $id, array $data): int
    {
        $t      = static::$table;
        $sets   = [];
        $params = [];
        foreach ($data as $col => $val) {
            $sets[]   = "`{$col}` = ?";
            $params[] = $val;
        }
        $params[] = $id;
        $sql = sprintf('UPDATE `%s` SET %s WHERE id = ?', $t, implode(', ', $sets));
        return Database::query($sql, $params)->rowCount();
    }

    // ------------------------------------------------------------------
    // DELETE
    // ------------------------------------------------------------------

    /**
     * Delete a row by primary key.
     * Returns number of affected rows.
     */
    public static function delete(int $id): int
    {
        $t = static::$table;
        return Database::query("DELETE FROM `{$t}` WHERE id = ?", [$id])->rowCount();
    }

    // ------------------------------------------------------------------
    // HELPERS
    // ------------------------------------------------------------------

    /**
     * Count all rows in the table.
     */
    public static function count(): int
    {
        $t = static::$table;
        return (int) Database::query("SELECT COUNT(*) FROM `{$t}`")->fetchColumn();
    }

    /**
     * Check existence by primary key.
     */
    public static function exists(int $id): bool
    {
        $t = static::$table;
        return (bool) Database::query("SELECT 1 FROM `{$t}` WHERE id = ? LIMIT 1", [$id])->fetchColumn();
    }
}
