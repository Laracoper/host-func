<?

$data = json_decode(file_get_contents('php://input'), true);

// $data = json_decode(file_get_contents('https://jsonplaceholder.typicode.com/posts'), true);

// echo($data['title']);

$title = $data['title'] ?? 'hello';
// print_r($title);




http_response_code(200);
header('Content-Type: application/json');

header("Access-Control-Allow-Origin: *"); // Или конкретный домен
// header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

print json_encode(['msg' => true, 'data' => $data]);
