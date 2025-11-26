<?php

namespace LaraFlux\CmsCore\Lib;

use LaraFlux\CmsCore\Models\File;
use Exception;
use Illuminate\Support\Str;

class FileHandler{

	/*
	*	Start file uploading
	*/
    public function uploadFile($type, $data)
    {   
        try {
            $uploadedFile = $data['file'];
            $path = $data['path'];

            $fullPath = base_path($path);
            if (!file_exists($fullPath)) {
                mkdir($fullPath, 0755, true);
            }

            $originalName = $uploadedFile->getClientOriginalName();
            $extension = $uploadedFile->getClientOriginalExtension();
            $filename = pathinfo($originalName, PATHINFO_FILENAME);
            $filename = \Illuminate\Support\Str::slug($filename) . '-' . time() . '.' . $extension;

            $uploadedFile->move($fullPath, $filename);

            $existingFilePath = $path . '/' . $data['prevFile'];
            $file = File::where('file_path', $existingFilePath)->first();
            if (!$file) {
                $file = new File();
            }

            $file->file_path = $path . '/' . $filename;
            $file->save();

            return $file->id;
        } catch(Exception $e) {
            info($e->getMessage());
        }
    }


    /*
    * File upload process
    */
	private function fileUploadProcess($data,$oldFile){
		$path = $this->createFolder($data['path']);
    	if (!$path) throw new Exception('Path not found');
    	if ($oldFile) {
    		$this->deleteFile($oldFile->file_path);
    	}
    	return $this->getFileName($data['file']);
	}


	/*
	* Make directory if not exist
	*/
	private function createFolder($locat){
		if (!file_exists($locat)){
    		return mkdir($locat, 0755, true);
		}else{
			return true;
		}
	}


	/*
	* Delete file if exist
	*/
	public function deleteFile($locat){
		if(file_exists($locat) && is_file($locat)){
       		@unlink($locat);
	    }
	}

    /**
     * @param $dirPath
     * @return bool
     */
    public function deleteDirectory($dirPath): bool
    {
        if (!is_dir($dirPath)) {
            return false;
        }

        $files = array_diff(scandir($dirPath), ['.', '..']);

        foreach ($files as $file) {
            $fullPath = $dirPath . DIRECTORY_SEPARATOR . $file;

            if (is_dir($fullPath)) {
                $this->deleteDirectory($fullPath);
            } else {
                @unlink($fullPath);
            }
        }

        return @rmdir($dirPath);
    }


    /*
    * Generate filename
    */
	private function getFileName($file){
		return $filename = uniqid() . time() . '.' . $file->getClientOriginalExtension();
	}
}
