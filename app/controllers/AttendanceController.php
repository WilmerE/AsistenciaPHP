<?php
// app/controllers/AttendanceController.php
class AttendanceController extends Controller
{
    protected $cardModel;
    protected $logModel;
    protected $nfcConfig;

    public function __construct()
    {
        parent::__construct();
        $this->cardModel = $this->loadModel('Card');
        $this->logModel = $this->loadModel('AttendanceLog');
        $this->nfcConfig = require __DIR__ . '/../config/nfc.php';
    }

    // POST /attendance/scan
    // body: { uid, reader_id, api_key }
    public function scan()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['uid'])) {
            http_response_code(400);
            echo json_encode(['error' => 'missing uid']);
            return;
        }

        // simple api_key check (configurable)
        $apiKey = isset($this->nfcConfig['api_key']) ? $this->nfcConfig['api_key'] : null;
        if (empty($input['api_key']) || $input['api_key'] !== $apiKey) {
            http_response_code(403);
            echo json_encode(['error' => 'invalid api_key']);
            return;
        }

        $uid = $input['uid'];
        $reader = isset($input['reader_id']) ? $input['reader_id'] : null;
        $card = $this->cardModel->findByUid($uid);
        $userId = $card ? $card['user_ptr_id'] : null;

        // record attendance regardless (helps auditing)
        $this->logModel->record($uid, $userId, $reader, json_encode($input));

        echo json_encode(['ok' => true, 'user_ptr_id' => $userId, 'revoked' => $card ? (bool)$card['revoked'] : false]);
    }

    // POST /attendance/issue
    // body: { uid, user_ptr_id, note, api_key }
    public function issue()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $apiKey = isset($this->nfcConfig['api_key']) ? $this->nfcConfig['api_key'] : null;
        if (empty($input['api_key']) || $input['api_key'] !== $apiKey) {
            http_response_code(403);
            echo json_encode(['error' => 'invalid api_key']);
            return;
        }
        if (empty($input['uid'])) {
            http_response_code(400);
            echo json_encode(['error' => 'missing uid']);
            return;
        }
        $this->cardModel->issue($input['uid'], isset($input['user_ptr_id']) ? $input['user_ptr_id'] : null, isset($input['note']) ? $input['note'] : null);
        echo json_encode(['ok' => true]);
    }

    // POST /attendance/revoke
    // body: { uid, api_key }
    public function revoke()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $apiKey = isset($this->nfcConfig['api_key']) ? $this->nfcConfig['api_key'] : null;
        if (empty($input['api_key']) || $input['api_key'] !== $apiKey) {
            http_response_code(403);
            echo json_encode(['error' => 'invalid api_key']);
            return;
        }
        if (empty($input['uid'])) {
            http_response_code(400);
            echo json_encode(['error' => 'missing uid']);
            return;
        }
        $this->cardModel->revoke($input['uid']);
        echo json_encode(['ok' => true]);
    }
}
