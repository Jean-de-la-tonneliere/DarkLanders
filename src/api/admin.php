<?php
// $ADMIN_PASSWORD_HASH = "KAKA";
header("Content-Type: application/json; charset=UTF-8");

session_start();

function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

$file = __DIR__ . "/../../assets/dataset.json";

if (!file_exists($file) || !is_readable($file) || !is_writable($file)) {
    respond(500, ["error" => "JSON file unavailable"]);
}

$method = $_SERVER["REQUEST_METHOD"];
// ADMIN LOGIN
if ($method === "POST" && isset($_POST["password"])) {

    $password = $_POST["password"];
    $adminPasswordHash = password_hash("KAKA", PASSWORD_BCRYPT); //TODO : getenv("ADMIN_PASSWORD_HASH");

    if (
        !$adminPasswordHash ||
        !password_verify($password, $adminPasswordHash)
    ) {
        header("Location: ../pages/dashboard.php?error=1");
        exit;
    }

    session_regenerate_id(true);

    $_SESSION["admin_authenticated"] = true;

    header("Location: ../pages/dashboard.php");
    exit;
}

// READ JSON
function readData(): array
{
    global $file;
    $handle = fopen($file, "r");
    if (!$handle) {
        respond(500, ["error" => "Unable to open JSON file"]);
    }

    if (!flock($handle, LOCK_SH)) {
        fclose($handle);
        respond(500, ["error" => "Unable to lock JSON file"]);
    }

    $content = stream_get_contents($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
    $data = json_decode($content, true);

    if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) {
        respond(500, ["error" => "Invalid JSON data"]);
    }
    return $data;
}

// WRITE JSON
function writeData(array $data): void
{
    global $file;
    $json = json_encode(
        $data,
        JSON_PRETTY_PRINT |
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES
    );

    if ($json === false) {
        respond(500, ["error" => "JSON encoding failed"]);
    }

    $handle = fopen($file, "c+");
    if (!$handle) {
        respond(500, ["error" => "Unable to open JSON file"]);
    }

    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        respond(500, ["error" => "Unable to lock JSON file"]);
    }

    rewind($handle);
    if (!ftruncate($handle, 0)) {
        flock($handle, LOCK_UN);
        fclose($handle);
        respond(500, ["error" => "Unable to truncate JSON file"]);
    }

    $written = fwrite($handle, $json);
    if ($written !== strlen($json)) {
        flock($handle, LOCK_UN);
        fclose($handle);
        respond(500, ["error" => "Unable to write JSON file"]);
    }

    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
}

// VALIDATION
function validateMusic(array $item): array
{
    $title = trim($item["title"] ?? "");
    $artist = trim($item["artist"] ?? "");
    if ($title === "" || $artist === "") {
        respond(400, ["error" => "Title and artist are required"]);
    }

    return [
        "title" => $title,
        "artist" => $artist
    ];
}

function validateConcert(array $item): array
{
    $required = [
        "title",
        "description",
        "url",
        "alt_url",
        "time",
        "location"
    ];

    foreach ($required as $field) {
        if (!isset($item[$field]) || !is_string($item[$field])) {
            respond(400, ["error" => "Invalid field: " . $field]);
        }
    }

    $title = trim($item["title"]);
    $description = trim($item["description"]);
    $location = trim($item["location"]);

    if ($title === "" || $description === "" || $location === "") {
        respond(400, ["error" => "Title, description and location are required"]);
    }

    return [
        "title" => $title,
        "description" => $description,
        "url" => trim($item["url"]),
        "alt_url" => trim($item["alt_url"]),
        "time" => trim($item["time"]),
        "location" => $location
    ];  
}

function validDate(string $date): bool
{

    $parsed = DateTime::createFromFormat("!Y-m-d", $date);

    return $parsed !== false &&
        $parsed->format("Y-m-d") === $date;
}

// REQUEST BODY
$input = json_decode(
    file_get_contents("php://input"),
    true
);

if ($method !== "GET" && !is_array($input)) {
    respond(400, ["error" => "Invalid request body"]);
}

// GET
if ($method === "GET") {
    respond(200, readData());
}

// POST / PUT / DELETE: administrator access required
if (empty($_SESSION["admin_authenticated"])) {
    respond(401, ["error" => "Unauthorized"]);
}

// POST / PUT / DELETE
$data = readData();

$resource = $input["resource"] ?? "";
$key = (string)($input["key"] ?? "");
$category = $input["category"] ?? "";
$item = $input["data"] ?? [];


// MUSIC
if ($resource === "music") {
    if (!isset($data["music-set"]) || !is_array($data["music-set"])) {
        respond(500, ["error" => "Music collection unavailable"]);
    }

    // POST: ADD MUSIC
    if ($method === "POST") {
        $music = validateMusic($item);
        $ids = array_filter(
            array_map("intval", array_keys($data["music-set"])),
            fn($id) => $id >= 0
        );
        $newId = (string)(
            empty($ids) ? 0 : max($ids) + 1
        );

        $data["music-set"][$newId] = $music;
        writeData($data);
        respond(201, [
            "message" => "Music added successfully",
            "id" => $newId
        ]);
    }

    // PUT: EDIT MUSIC
    if ($method === "PUT") {
        if (!array_key_exists($key, $data["music-set"])) {
            respond(404, ["error" => "Music not found"]);
        }

        $data["music-set"][$key] = validateMusic($item);
        writeData($data);
        respond(200, [
            "message" => "Music updated successfully"
        ]);
    }

    // DELETE: REMOVE MUSIC
    if ($method === "DELETE") {
        if (!array_key_exists($key, $data["music-set"])) {
            respond(404, ["error" => "Music not found"]);
        }

        unset($data["music-set"][$key]);
        writeData($data);
        respond(200, [
            "message" => "Music deleted successfully"
        ]);
    }
}

// CONCERTS
if ($resource === "concert") {
    if (!in_array($category, ["past", "tocome"], true)) {
        respond(400, ["error" => "Invalid concert category"]);
    }

    if (
        !isset($data["concerts"][$category]) ||
        !is_array($data["concerts"][$category])
    ) {
        respond(500, ["error" => "Concert collection unavailable"]);
    }

    // POST: ADD CONCERT
    if ($method === "POST") {
        $date = $input["date"] ?? "";

        if (!is_string($date) || !validDate($date)) {
            respond(400, ["error" => "Invalid concert date"]);
        }

        if (isset($data["concerts"][$category][$date])) {
            respond(409, ["error" => "A concert already exists on this date"]);
        }

        $data["concerts"][$category][$date] = validateConcert($item);
        writeData($data);
        respond(201, [
            "message" => "Concert added successfully"
        ]);
    }

    // PUT: EDIT CONCERT
    if ($method === "PUT") {
        $newDate = $input["date"] ?? $key;

        if (
            !is_string($newDate) ||
            !validDate($newDate) ||
            !isset($data["concerts"][$category][$key])
        ) {

            respond(404, ["error" => "Concert not found or invalid date"]);
        }

        if (
            $newDate !== $key &&
            isset($data["concerts"][$category][$newDate])
        ) {
            respond(409, ["error" => "Another concert already uses this date"]);
        }

        $concert = validateConcert($item);
        unset($data["concerts"][$category][$key]);
        $data["concerts"][$category][$newDate] = $concert;
        writeData($data);

        respond(200, [
            "message" => "Concert updated successfully"
        ]);
    }

    // DELETE: REMOVE CONCERT
    if ($method === "DELETE") {
        if (!isset($data["concerts"][$category][$key])) {
            respond(404, ["error" => "Concert not found"]);
        }

        unset($data["concerts"][$category][$key]);
        writeData($data);
        respond(200, [
            "message" => "Concert deleted successfully"
        ]);
    }
}

respond(400, ["error" => "Invalid resource or HTTP method"]);