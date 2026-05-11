<?php

class Auth extends CI_Controller{

    public function __construct(){
        parent::__construct();

        $this->load->model('User_model');
    }

    public function register(){

        $data["message"] = "";

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $username = strtolower(trim($this->input->post("username")));
            $password = trim($this->input->post("password"));

            if(empty($username) || empty($password)){
                $data["message"] = "Username and Password required!";
            }else{
                $userRows = $this->User_model->checkUserExists($username);

                if($userRows > 0){
                    $data["message"] = "User already exists!!";
                }else{
                    $insertData = array(
                        "username" => $username,
                        "password" => $password
                    );

                    $insertResult = $this->User_model->insertUser($insertData);

                    if($insertResult){
                        redirect("login");
                    }else
                    {
                        $data["message"] = "Registration failed!!!";
                    }
                }
            }
        }

        $this->load->view("register_view", $data);
    }

    public function login(){

        $data["message"] = "";

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $username = strtolower(trim($this->input->post("username")));
            $password = trim($this->input->post("password"));

            if(empty($username) || empty($password)){
                $data["message"] = "Username and Password required!";
            }else{
                $user = $this->User_model->getUserByUsername($username);

                if($user){

                    if($user->password == $password){
                        redirect("home");
                    }else{
                        $data["message"] = "Login failed. Incorrect password!";
                    }
                }else{
                    $data["message"] = "Login failed. Invalid user!!";
                }
            }
        }

        $this->load->view("login_view", $data);
    }
}
