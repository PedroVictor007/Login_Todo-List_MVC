<?php
class DatabaseTodoList
{
    private $host   = "localhost";
    private $usuario = "root";
    private $senha  = "";
    private $banco  = "todo_list";
    public  $conn;

    public function conectar()
    {
        $this->conn = new mysqli($this->host, $this->usuario, $this->senha, $this->banco);

        if ($this->conn->connect_error) {
            die("Erro na conexão do todo_list: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
        return $this->conn;
    }
}
