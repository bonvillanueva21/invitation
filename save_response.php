<?php

/**
 * save_response.php
 * Handles reading and writing to data/final_god_parent.json
 *
 * GET  ?action=check&firstName=Ramon&lastName=Flores
 *      → returns { found: true/false, entry: {...} or null }
 *
 * POST (JSON body) { firstName, lastName, accepted }
 *      → saves/updates the entry in data/final_god_parent.json
 *      → returns { success: true }
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
   http_response_code(204);
   exit;
}

/* ── Points to data/ subfolder ── */
define('DATA_FILE', __DIR__ . '/data/final_god_parent.json');

/* ── Helper: read the JSON file safely ── */
function readList(): array
{
   if (!file_exists(DATA_FILE)) {
      file_put_contents(DATA_FILE, '[]');
      return [];
   }
   $raw     = file_get_contents(DATA_FILE);
   $decoded = json_decode($raw, true);
   return is_array($decoded) ? $decoded : [];
}

/* ── Helper: write the JSON file ── */
function writeList(array $list): void
{
   file_put_contents(DATA_FILE, json_encode($list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/* ── Helper: case-insensitive name match ── */
function matchEntry(array $entry, string $firstName, string $lastName): bool
{
   return strtolower($entry['firstName']) === strtolower($firstName)
      && strtolower($entry['lastName'])  === strtolower($lastName);
}

/* ══════════════════════
   GET — check if already answered
══════════════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
   $firstName = trim($_GET['firstName'] ?? '');
   $lastName  = trim($_GET['lastName']  ?? '');

   if ($firstName === '' || $lastName === '') {
      echo json_encode(['error' => 'firstName and lastName are required']);
      exit;
   }

   $list  = readList();
   $found = null;
   foreach ($list as $entry) {
      if (matchEntry($entry, $firstName, $lastName)) {
         $found = $entry;
         break;
      }
   }

   echo json_encode([
      'found' => $found !== null,
      'entry' => $found,
   ]);
   exit;
}

/* ══════════════════════
   POST — save response
══════════════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   $body = json_decode(file_get_contents('php://input'), true);

   $firstName = trim($body['firstName'] ?? '');
   $lastName  = trim($body['lastName']  ?? '');
   $accepted  = isset($body['accepted']) ? (bool) $body['accepted'] : null;

   if ($firstName === '' || $lastName === '' || $accepted === null) {
      http_response_code(400);
      echo json_encode(['error' => 'firstName, lastName, and accepted are required']);
      exit;
   }

   $list     = readList();
   $newEntry = [
      'firstName'   => $firstName,
      'lastName'    => $lastName,
      'accepted'    => $accepted,
      'respondedAt' => date('c'), // ISO 8601
   ];

   $updated = false;
   foreach ($list as &$entry) {
      if (matchEntry($entry, $firstName, $lastName)) {
         $entry   = $newEntry;
         $updated = true;
         break;
      }
   }
   unset($entry);

   if (!$updated) {
      $list[] = $newEntry;
   }

   writeList($list);

   echo json_encode(['success' => true]);
   exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
