<?php

class User_model extends CI_Model {

    public function insertUser($data){
        return $this->db->insert('users', $data);
    }

    public function checkUserExists($username){
        $this->db->where('username', $username);
        $query = $this->db->get('users');

        return $query->num_rows();
    }

    public function getUserByUsername($username){
        $this->db->where("username", $username);
        $query = $this->db->get("users");

        return $query->row();
    }

}