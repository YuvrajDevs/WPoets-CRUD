<?php
/**
 * api/slides.php
 * Lightweight JSON API for slides resource.
 *
 * GET    /api/slides.php              → all slides (with tab_title)
 * GET    /api/slides.php?tab_id=N     → slides for a specific tab
 * GET    /api/slides.php?id=N         → single slide
 * POST   /api/slides.php              → create slide (JSON body, no image)
 * PUT    /api/slides.php?id=N         → update slide (JSON body, no image)
 * DELETE /api/slides.php?id=N         → delete slide
 *
 * Note: image upload is handled via the admin HTML form (multipart). The API
 * accepts an image_path string for pre-uploaded paths.
 */
define('ROOT_PATH', dirname(__DIR__) . '/');
require_once ROOT_PATH . 'bootstrap.php';
require_once ROOT_PATH . 'classes/Tab.php';
require_once ROOT_PATH . 'classes/Slide.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$method   = $_SERVER['REQUEST_METHOD'];
$id       = isset($_GET['id'])     ? (int)$_GET['id']     : 0;
$tabId    = isset($_GET['tab_id']) ? (int)$_GET['tab_id'] : 0;

try {
    switch ($method) {

        // ── GET ─────────────────────────────────────────────
        case 'GET':
            if ($id > 0) {
                $slide = Slide::find($id);
                if (!$slide) { jsonResponse(['error' => 'Not found.'], 404); }
                jsonResponse(['data' => $slide]);
            }
            if ($tabId > 0) {
                jsonResponse(['data' => Slide::byTab($tabId)]);
            }
            jsonResponse(['data' => Slide::allWithTab()]);
            break;

        // ── POST (create) ────────────────────────────────────
        case 'POST':
            $body   = json_decode(file_get_contents('php://input'), true) ?? [];
            $errors = Slide::validate($body);
            if ($errors) { jsonResponse(['errors' => $errors], 422); }
            if (!Tab::exists((int)$body['tab_id'])) {
                jsonResponse(['errors' => ['Invalid tab_id.']], 422);
            }

            $newId = Slide::create([
                'tab_id'      => (int)$body['tab_id'],
                'badge_text'  => trim($body['badge_text']  ?? ''),
                'title'       => trim($body['title']),
                'description' => trim($body['description']),
                'cta_text'    => trim($body['cta_text']    ?? 'Learn More'),
                'cta_link'    => trim($body['cta_link']    ?? '#'),
                'image_path'  => trim($body['image_path']  ?? ''),
                'sort_order'  => (int)($body['sort_order'] ?? 0),
            ]);
            jsonResponse(['data' => Slide::find($newId), 'message' => 'Slide created.'], 201);
            break;

        // ── PUT (update) ─────────────────────────────────────
        case 'PUT':
            if ($id < 1) { jsonResponse(['error' => 'id required.'], 400); }
            if (!Slide::exists($id)) { jsonResponse(['error' => 'Not found.'], 404); }

            $body   = json_decode(file_get_contents('php://input'), true) ?? [];
            $errors = Slide::validate($body);
            if ($errors) { jsonResponse(['errors' => $errors], 422); }

            Slide::update($id, [
                'tab_id'      => (int)$body['tab_id'],
                'badge_text'  => trim($body['badge_text']  ?? ''),
                'title'       => trim($body['title']),
                'description' => trim($body['description']),
                'cta_text'    => trim($body['cta_text']    ?? 'Learn More'),
                'cta_link'    => trim($body['cta_link']    ?? '#'),
                'image_path'  => trim($body['image_path']  ?? ''),
                'sort_order'  => (int)($body['sort_order'] ?? 0),
            ]);
            jsonResponse(['data' => Slide::find($id), 'message' => 'Slide updated.']);
            break;

        // ── DELETE ───────────────────────────────────────────
        case 'DELETE':
            if ($id < 1) { jsonResponse(['error' => 'id required.'], 400); }
            $slide = Slide::find($id);
            if (!$slide) { jsonResponse(['error' => 'Not found.'], 404); }

            // Delete file (path-traversal safe)
            if (!empty($slide['image_path'])) {
                $realPath   = realpath(ROOT_PATH . $slide['image_path']);
                $uploadsDir = realpath(ROOT_PATH . 'uploads/');
                if ($realPath && $uploadsDir && str_starts_with($realPath, $uploadsDir)) {
                    @unlink($realPath);
                }
            }

            Slide::delete($id);
            jsonResponse(['message' => 'Slide deleted.']);
            break;

        default:
            jsonResponse(['error' => 'Method not allowed.'], 405);
    }

} catch (Throwable $e) {
    $status = APP_ENV === 'development' ? ['debug' => $e->getMessage()] : [];
    jsonResponse(array_merge(['error' => 'Internal server error.'], $status), 500);
}
