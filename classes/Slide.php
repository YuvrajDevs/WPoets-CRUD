<?php
/**
 * classes/Slide.php
 * Slide model — extends Model for the `slides` table.
 */

require_once ROOT_PATH . 'classes/Model.php';

class Slide extends Model
{
    protected static string $table = 'slides';

    /**
     * Fetch all slides for a given tab_id.
     */
    public static function byTab(int $tabId): array
    {
        return static::where(['tab_id' => $tabId], 'sort_order ASC, id ASC');
    }

    /**
     * Fetch all slides joined with their parent tab title.
     */
    public static function allWithTab(): array
    {
        return Database::query("
            SELECT s.*, t.title AS tab_title
            FROM slides s
            JOIN tabs t ON t.id = s.tab_id
            ORDER BY t.sort_order ASC, s.sort_order ASC
        ")->fetchAll();
    }

    /**
     * Validate slide input data.
     * Returns array of error messages (empty = valid).
     */
    public static function validate(array $data): array
    {
        $errors = [];

        if (empty(trim($data['title'] ?? ''))) {
            $errors[] = 'Title is required.';
        }
        if (strlen($data['title'] ?? '') > 255) {
            $errors[] = 'Title must be 255 characters or fewer.';
        }
        if (empty(trim($data['description'] ?? ''))) {
            $errors[] = 'Description is required.';
        }
        if (empty($data['tab_id']) || !is_numeric($data['tab_id'])) {
            $errors[] = 'A valid Tab must be selected.';
        }
        if (!empty($data['cta_link']) && !filter_var($data['cta_link'], FILTER_VALIDATE_URL) && $data['cta_link'] !== '#') {
            $errors[] = 'CTA Link must be a valid URL or "#".';
        }

        return $errors;
    }

    /**
     * Handle uploaded image file.
     * Returns relative path on success, throws RuntimeException on failure.
     */
    public static function handleImageUpload(array $file): string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errorMessages = [
                UPLOAD_ERR_INI_SIZE   => 'File exceeds server upload limit.',
                UPLOAD_ERR_FORM_SIZE  => 'File exceeds form upload limit.',
                UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
                UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
                UPLOAD_ERR_NO_TMP_DIR => 'Server temporary directory missing.',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
            ];
            throw new RuntimeException(
                $errorMessages[$file['error']] ?? 'Image upload failed (error ' . $file['error'] . ').'
            );
        }

        if ($file['size'] > IMG_MAX_SIZE) {
            throw new RuntimeException('Image exceeds the maximum allowed size of 5 MB.');
        }

        // Use finfo (more reliable than mime_content_type)
        $finfo    = new \finfo(FILEINFO_MIME_TYPE);
        $mime     = $finfo->file($file['tmp_name']);
        $allowed  = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ];

        if (!array_key_exists($mime, $allowed)) {
            throw new RuntimeException('Only JPEG, PNG, WebP, and GIF images are allowed.');
        }

        // Use MIME-derived extension (not client-supplied) to prevent extension spoofing
        $ext      = $allowed[$mime];
        $filename = bin2hex(random_bytes(12)) . '.' . $ext;
        $destDir  = UPLOAD_PATH;

        if (!is_dir($destDir) && !mkdir($destDir, 0755, true)) {
            throw new RuntimeException('Could not create uploads directory.');
        }

        if (!move_uploaded_file($file['tmp_name'], $destDir . $filename)) {
            throw new RuntimeException('Could not save uploaded file.');
        }

        return 'uploads/' . $filename;
    }
}
