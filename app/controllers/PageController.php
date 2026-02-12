<?php
class PageController {

    public function handle($page) {

        $file = "../app/views/pages/$page.php";

        if (file_exists($file)) {
            require $file;
        } else {
            echo "404 Page not found";
        }
    }
}
