<?php

require_once "../models/ContactModel.php";
require_once "../db.php";

class ContactController
{
    private $model;

    public function __construct($conn)
    {
        $this->model = new ContactModel($conn);
    }

    public function save()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $first_name = $_POST["first_name"];
            $last_name = $_POST["last_name"];
            $subject = $_POST["subject"];
            $message = $_POST["message"];

            $this->model->saveContact(
                $first_name,
                $last_name,
                $subject,
                $message
            );

            header("Location: ContactController.php?action=view");
            exit;
        }
    }

    public function viewContacts()
    {
        $result = $this->model->getContacts();

        require "../views/contact_list.php";
    }
}

$controller = new ContactController($conn);

if (isset($_GET["action"]) && $_GET["action"] == "view") {

    $controller->viewContacts();

} else {

    $controller->save();

}

?>