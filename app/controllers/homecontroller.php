
<?php

class HomeController
{
    public function index()
    {
        $announcements = [];

        // Load announcements from the database here.
        // Example:
        // $announcementModel = new Announcement();
        // $announcements = $announcementModel->getLatest();

        require __DIR__ . '/../Views/layouts/main.php';
    }
}
