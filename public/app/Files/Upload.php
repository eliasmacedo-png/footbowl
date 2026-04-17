<?php

namespace App\File;

class Upload
{
    private $name;
    private $extension;
    private $type;
    private $tmpname;
    private $error;
    private $size;
    public function __construct($file)
    {
        $this->type = $file["type"];
        $this->tmpname = $file["tmp_name"];
        $this->error = $file["error"];
        $this->size = $file["size"];

        $info = pathinfo($file['name']);
        $this->name = $info["filename"];
        $this->extension = $info["extension"];
    }
    public function getBasename()
    {
        $extension = strlen($this->extension) ? '.' . $this->extension : '';
        return $this->name . $extension;
    }
    public function upload($dir)
    {
        if ($this->error != 0) return false;
        $path = $dir . '/' . $this->getBasename();

        /*echo '<pre>';
        print_r($path);
        echo '</pre>';
        exit;*/
        return move_uploaded_file($this->tmpname, $path);
    }
}
