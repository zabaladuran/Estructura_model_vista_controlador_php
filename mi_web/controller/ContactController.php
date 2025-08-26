<?php

class ContactController {
    
    public function showContactForm() {
        include 'view/contact.view.php';
    }

    public function sendMessage() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $messageContent = $_POST['message'];

            // Aquí se puede agregar la lógica para validar y guardar el mensaje
            $message = new Message($name, $email, $messageContent);
            if ($message->validate()) {
                $database = new Database();
                $database->saveMessage($message);
                // Redirigir o mostrar un mensaje de éxito
            } else {
                // Manejar errores de validación
            }
        }
    }
}