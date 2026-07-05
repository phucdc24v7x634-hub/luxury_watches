<?php

namespace App\Controllers;

use App\Core\Controller;

class ContactController extends Controller
{
    public function index()
    {
        echo $this->views->render('contact', [
    'title' => 'Liên Hệ - Luxury Watches'
    ]);
    }

    public function send()
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (
            empty($name) ||
            empty($email) ||
            empty($message)
        ) {
            $_SESSION['error'] =
                'Vui lòng nhập đầy đủ thông tin.';

            return $this->redirect('/contact');
        }

        $stmt = $this->db->prepare("
            INSERT INTO contacts
            (name,email,subject,message)
            VALUES (?,?,?,?)
        ");

        $stmt->execute([
            $name,
            $email,
            $subject,
            $message
        ]);

        $_SESSION['success'] =
            'Gửi liên hệ thành công. Chúng tôi sẽ phản hồi sớm nhất.';

        return $this->redirect('/contact');
    }
}