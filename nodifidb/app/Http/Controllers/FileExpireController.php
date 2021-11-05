<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Carbon\Carbon;

class FileExpireController extends Controller
{
    
   // * Add the folders here
   private const FOLDERS = [
       'bids',
       'quote-pdf',
       'application-pdf'
   ];
    
   public static function moveExpireFiles()
   {
        $tenants = tenancy()->all();

        Log::debug("Start moving expired files." , array('Folders' => self::FOLDERS));
        
        foreach (self::FOLDERS as $folder) {
            
            foreach ($tenants as $tenant) {

                $folderPath = base_path("public/tenant/".$tenant->id."/files/".$folder);
                
                // Log::debug("folderPath:",array('folder' => $folderPath));
                
                if(file_exists($folderPath)){

                    $expireFilePath = base_path("public/tenant/".$tenant->id."/expired-files");
                    
                    self::moveFiles($folderPath,$expireFilePath,$folder);
                    
                    Log::debug('Files successfully moved to '.$expireFilePath.' folder. Date: ' . Carbon::now()->format('d-m-Y'));
                }
            }
            
        }
        
   }
   
   public static function moveFiles($src,$dst, $folder='') 
   {
        $dir = opendir($src);
        
        if(!file_exists($dst)) 
            mkdir($dst);
            
        if ($folder!='') {
            if(!file_exists($dst.'/'.$folder))
                mkdir($dst.'/'.$folder);
                
            while(false !== ( $file = readdir($dir)) ) { 
                if (( $file != '.' ) && ( $file != '..' )) { 
                    if ( is_dir($src . '/' . $file) ) { 
                        self::moveFiles($src . '/' . $file , $dst.'/'.$folder . '/' . $file); 
                    }
                } 
            }
        }else{
            while(false !== ( $file = readdir($dir)) ) { 
                if (( $file != '.' ) && ( $file != '..' )) { 
                    if ( is_dir($src . '/' . $file) ) { 
                        self::moveFiles($src . '/' . $file , $dst . '/' . $file); 
                    } else { 
                        if(preg_match("/^.*\.(pdf)$/i", $file)){
                            $fpath = $src.'/'.$file;
                            $filelastmodified = filemtime($fpath);
                            
                            if(Carbon::parse($filelastmodified)->addSeconds((config('files.default.minutes_until_expiry')*60))->isPast()){
                                rename($src . '/' . $file, $dst.'/'. $file);
                                file_put_contents($dst.'/.htaccess',"Options -Indexes\nRewriteRule ^ *.pdf [L]");  
                                if(self::is_dir_empty($src))
                                    rmdir( $src );
                            } 
                        }
                            
                    }  
                } 
            } 
        }
        
        closedir($dir); 
    }
   
    public static function is_dir_empty($dir) 
    {
        $handle = opendir($dir);
        while (false !== ($entry = readdir($handle))) {
          if ($entry != "." && $entry != "..") {
            closedir($handle);
            return false;
          }
        }
        closedir($handle);
        return true;
    }
       
}
