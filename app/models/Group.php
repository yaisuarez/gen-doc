<?php
class Group extends Model {
    protected $table = 'tbl_group';
    
    public function getMemberCount($groupId) {
        $userModel = new User();
        $users = $userModel->where(['group_id' => $groupId]);
        return count($users);
    }
    
    public function getAllWithMemberCount() {
        $groups = $this->all();
        
        $userModel = new User();
        foreach ($groups as &$group) {
            $group['member_count'] = count($userModel->where(['group_id' => $group['id']]));
        }
        
        return $groups;
    }
}
?>