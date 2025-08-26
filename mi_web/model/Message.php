<?php

class Message {
    private $name;
    private $email;
    private $content;

    public function __construct($name, $email, $content) {
        $this->name = $name;
        $this->email = $email;
        $this->content = $content;
    }

    public function validate() {
        if (empty($this->name) || empty($this->email) || empty($this->content)) {
            return false;
        }
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        return true;
    }

    public function save($db) {
        if ($this->validate()) {
            $stmt = $db->prepare("INSERT INTO messages (name, email, content) VALUES (?, ?, ?)");
            return $stmt->execute([$this->name, $this->email, $this->content]);
        }
        return false;
    }
}