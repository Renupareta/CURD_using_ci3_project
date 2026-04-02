<?php

class user_model extends CI_Model
{

    public function signup_insert($data)
    {
        return $this->db->insert('signup', $data);
    }


    public function getUserByEmail($email)
    {
      
        return $this->db->where('email',$email)->get('signup')->row();
    }

    public function add_new_user($data)
    {
        //echo "data model me aara hai";
        return $this->db->insert('dashboard', $data);
    }


    public function delete_user($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('dashboard');
    }


    public function show()
    {
        return $this->db->get('dashboard')->result_array();
        // here dashboard is table name   // result ko array me store karaya hai
    }


    public function update_student_record($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('dashboard', $data); // 'users' aapki table ka naam hai
    }

    public function get_student_by_id($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('dashboard');
        return $query->row();
    } 
}
?>