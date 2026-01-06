<?php

class Controller {
public function view($view, $data = [], $return = false)
{
    // Jika ingin return sebagai string
    if ($return) {
        ob_start();
        extract($data);
        require "../app/views/" . $view . ".php";
        return ob_get_clean();
    }

    // Jika hanya render biasa - pass data ke view tanpa extract
    extract($data);
    require "../app/views/" . $view . ".php";
}
  public function model($model) {
      require_once '../app/models/' . $model . '.php';
      return new $model();
  }

  public function checkLogin()
{
    // Cek apakah session sudah dimulai
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
    if (!isset($_SESSION['login'])) {
        header("Location: " . BASEURL . "/auth/login");
        exit;
    }
}

public function isActive($route)
{
    $current = strtok($_SERVER['REQUEST_URI'], '?'); 
    return (strpos($current, $route) !== false) ? 'active-menu' : '';
}



}
