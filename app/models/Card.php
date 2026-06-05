<?php
// app/models/Card.php
class Card extends Model
{
    protected $table = 'card';

    public function findByUid($uid)
    {
        $sql = "SELECT * FROM `card` WHERE `uid` = :uid LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $uid]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function issue($uid, $userId = null, $note = null)
    {
        $sql = "REPLACE INTO `card` (`uid`,`user_ptr_id`,`issued_at`,`revoked`,`note`) VALUES (:uid,:uid2,NOW(),0,:note)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':uid' => $uid, ':uid2' => $userId, ':note' => $note]);
    }

    public function isAssigned($uid)
    {
        $c = $this->findByUid($uid);
        return $c && !empty($c['user_ptr_id']);
    }

    /**
     * Assign a UID to a user. If $force is false and UID is already assigned to another user, returns false.
     */
    public function assignToUser($uid, $userId, $note = null, $force = false)
    {
        $existing = $this->findByUid($uid);
        if ($existing && $existing['user_ptr_id'] && !$force && $existing['user_ptr_id'] != $userId) {
            return false; // already assigned to different user
        }
        // Upsert
        $sql = "INSERT INTO `card` (`uid`,`user_ptr_id`,`issued_at`,`revoked`,`note`) VALUES (:uid,:user,NOW(),0,:note) ON DUPLICATE KEY UPDATE user_ptr_id = VALUES(user_ptr_id), revoked = 0, issued_at = VALUES(issued_at), note = VALUES(note)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':uid' => $uid, ':user' => $userId, ':note' => $note]);
    }

    public function revoke($uid)
    {
        $sql = "UPDATE `card` SET `revoked` = 1 WHERE `uid` = :uid";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':uid' => $uid]);
    }
}
