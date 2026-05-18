<?php
/**
 * classes/Tab.php
 * Tab model — extends Model for the `tabs` table.
 */

require_once ROOT_PATH . 'classes/Model.php';

class Tab extends Model
{
    protected static string $table = 'tabs';

    /**
     * Single-query load: all tabs with all their slides.
     * Pivots the JOIN result into a nested PHP array.
     * Tabs with zero slides are excluded from the result.
     *
     * @return array<int, array{id:int, title:string, icon:string, sort_order:int, slides:array}>
     */
    public static function allWithAllSlides(): array
    {
        $sql = '
            SELECT
                t.id         AS tab_id,
                t.title      AS tab_title,
                t.icon,
                t.sort_order AS tab_sort,
                t.created_at AS tab_created_at,
                t.updated_at AS tab_updated_at,
                s.id         AS slide_id,
                s.badge_text,
                s.title      AS slide_title,
                s.description,
                s.cta_text,
                s.cta_link,
                s.image_path,
                s.sort_order AS slide_sort
            FROM tabs t
            LEFT JOIN slides s ON s.tab_id = t.id
            ORDER BY t.sort_order ASC, t.id ASC, s.sort_order ASC, s.id ASC
        ';

        $rows = Database::query($sql)->fetchAll();
        $tabs = [];

        foreach ($rows as $row) {
            $tid = (int) $row['tab_id'];
            if (!isset($tabs[$tid])) {
                $tabs[$tid] = [
                    'id'         => $tid,
                    'title'      => $row['tab_title'],
                    'icon'       => $row['icon'],
                    'sort_order' => (int) $row['tab_sort'],
                    'created_at' => $row['tab_created_at'],
                    'updated_at' => $row['tab_updated_at'],
                    'slides'     => [],
                ];
            }
            if ($row['slide_id'] !== null) {
                $tabs[$tid]['slides'][] = [
                    'id'          => (int) $row['slide_id'],
                    'tab_id'      => $tid,
                    'badge_text'  => $row['badge_text'],
                    'title'       => $row['slide_title'],
                    'description' => $row['description'],
                    'cta_text'    => $row['cta_text'],
                    'cta_link'    => $row['cta_link'],
                    'image_path'  => $row['image_path'],
                    'sort_order'  => (int) $row['slide_sort'],
                ];
            }
        }

        // Return only tabs that have at least one slide, re-indexed
        return array_values(array_filter($tabs, fn($t) => !empty($t['slides'])));
    }

    /**
     * Fetch a single tab with all its slides (used by API).
     */
    public static function withSlides(int $tabId): ?array
    {
        $tab = static::find($tabId);
        if (!$tab) return null;

        $tab['slides'] = Database::query(
            'SELECT * FROM slides WHERE tab_id = ? ORDER BY sort_order ASC, id ASC',
            [$tabId]
        )->fetchAll();

        return $tab;
    }

    /**
     * Validate tab input data.
     * Returns array of error messages (empty = valid).
     */
    public static function validate(array $data): array
    {
        $errors = [];
        if (empty(trim($data['title'] ?? ''))) {
            $errors[] = 'Title is required.';
        }
        if (strlen($data['title'] ?? '') > 120) {
            $errors[] = 'Title must be 120 characters or fewer.';
        }
        return $errors;
    }
}
