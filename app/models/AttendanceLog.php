<?php
// app/models/AttendanceLog.php
class AttendanceLog extends Model
{
    protected $table = 'attendance_log';

    public function record($uid, $userId = null, $readerId = null, $raw = null)
    {
        $sql = "INSERT INTO `attendance_log` (`user_ptr_id`,`uid`,`reader_id`,`ts`,`raw_payload`) VALUES (:user,:uid,:reader,NOW(),:raw)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':user' => $userId, ':uid' => $uid, ':reader' => $readerId, ':raw' => $raw]);
    }

    public function getRecent($limit = 20)
    {
        $sql = "SELECT * FROM `attendance_log` ORDER BY ts DESC LIMIT " . (int)$limit;
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
