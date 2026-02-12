<?php
class AdminController {

    public function handle($page) {
        require "../app/views/admin/$page.php";
    }
}
