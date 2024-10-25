<?php
class Louis_Zip extends ZipArchive
{
    //@author louis
    public function __construct($a=false, $b=false) {

        $this->create_func($a, $b);  }

    public function create_func($input_folder=false, $output_zip_file=false)
    {
        if($input_folder && $output_zip_file)
        {
            $res = $this->open($output_zip_file, ZipArchive::CREATE);
            if($res === TRUE) 	{
                $this->addDir($input_folder, basename($input_folder));
                $this->close(); }
            else
            { echo 'Could not create a zip archive. Contact Admin.'; }
        }
    }


    public function addDir($location, $name) {
        $this->addEmptyDir($name);
        $this->addDirDo($location, $name);
    }


    private function addDirDo($location, $name) {
        $name .= '/';         $location .= '/';

        $dir = opendir ($location);
        while ($file = readdir($dir))    {
            if ($file == '.' || $file == '..') continue;

            $do = (filetype( $location . $file) == 'dir') ? 'addDir' : 'addFile';
            $this->$do($location . $file, $name . $file);
        }
    }
}