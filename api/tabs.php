<?php
/**
 * api/tabs.php
 * Lightweight JSON API for tabs resource.
 *
 * GET    /api/tabs.php            → all tabs
 * GET    /api/tabs.php?id=N       → single tab with its slides
 * POST   /api/tabs.php            → create tab   (JSON body)
 * PUT    /api/tabs.php?id=N       → update tab   (JSON body)
 * DELETE /api/tabs.php?id=N       → delete tab
 */
define('ROOT_PATH', dirname(__DIR__) . '/');
require_once ROOT_PATH . 'bootstrap.php';
require_once ROOT_PATH . 'classes/Tab.php';

// Accept CORS pre-flights from same origin in development
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    switch ($method) {

        // ── GET ─────────────────────────────────────────────
        case 'GET':
            if ($id > 0) {
                $tab = Tab::withSlides($id);
                if (!$tab) { jsonResponse(['error' => 'Not found.'], 404); }
                jsonResponse(['data' => $tab]);
            }
            jsonResponse(['data' => Tab::all()]);
            break;

        // ── POST (create) ────────────────────────────────────
        case 'POST':
            $body   = json_decode(file_get_contents('php://input'), true) ?? [];
            $errors = Tab::validate($body);
            if ($errors) { jsonResponse(['errors' => $errors], 422); }

            $newId = Tab::create([
                'title'      => trim($body['title']),
                'icon'       => trim($body['icon']       ?? ''),
                'sort_order' => (int)($body['sort_order'] ?? 0),
            ]);
            jsonResponse(['data' => Tab::find($newId), 'message' => 'Tab created.'], 201);
            break;

        // ── PUT (update) ─────────────────────────────────────
        case 'PUT':
            if ($id < 1) { jsonResponse(['error' => 'id required.'], 400); }
            if (!Tab::exists($id)) { jsonResponse(['error' => 'Not found.'], 404); }

            $body   = json_decode(file_get_contents('php://input'), true) ?? [];
            $errors = Tab::validate($body);
            if ($errors) { jsonResponse(['errors' => $errors], 422); }

            Tab::update($id, [
                'title'      => trim($body['title']),
                'icon'       => trim($body['icon']       ?? ''),
                'sort_order' => (int)($body['sort_order'] ?? 0),
            ]);
            jsonResponse(['data' => Tab::find($id), 'message' => 'Tab updated.']);
            break;

        // ── DELETE ───────────────────────────────────────────
        case 'DELETE':
            if ($id < 1) { jsonResponse(['error' => 'id required.'], 400); }
            if (!Tab::exists($id)) { jsonResponse(['error' => 'Not found.'], 404); }

            Tab::delete($id);
            jsonResponse(['message' => 'Tab deleted.']);
            break;

        default:
            jsonResponse(['error' => 'Method not allowed.'], 405);
    }

} catch (Throwable $e) {
    $status  = APP_ENV === 'development' ? ['debug' => $e->getMessage()] : [];
    jsonResponse(array_merge(['error' => 'Internal server error.'], $status), 500);
}
