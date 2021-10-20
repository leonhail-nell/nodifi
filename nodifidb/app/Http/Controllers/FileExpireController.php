<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Carbon\Carbon;

class FileExpireController extends Controller
{
    
   public static function moveExpireFiles($folders)
   {
        $tenants = tenancy()->all();

        Log::debug("Start moving expired files." , array('Folders' => $folders));
        
        foreach ($folders as $folder) {
            
            foreach ($tenants as $tenant) {

                $folderPath = base_path("public/tenant/".$tenant->id."/files/".$folder);
                
                // Log::debug("folderPath:",array('folder' => $folderPath));
                
                if(file_exists($folderPath)){

                    $expireFilePath = base_path("public/tenant/".$tenant->id."/expired-files");
                    
                    self::recurseCopy($folderPath,$expireFilePath,$folder);
                    
                    Log::debug('Files successfully moved to '.$expireFilePath.' folder. Date: ' . Carbon::now()->format('d-m-Y'));
                }
            }
            
        }
        
   }
   
   
   public static function recurseCopy($src,$dst, $childFolder='') 
   {
        $dir = opendir($src);
        
        if(!file_exists($dst)) 
            mkdir($dst);
            
        if ($childFolder!='') {
            if(!file_exists($dst.'/'.$childFolder))
                mkdir($dst.'/'.$childFolder);
                
            while(false !== ( $file = readdir($dir)) ) { 
                if (( $file != '.' ) && ( $file != '..' )) { 
                    if ( is_dir($src . '/' . $file) ) { 
                        self::recurseCopy($src . '/' . $file , $dst.'/'.$childFolder . '/' . $file); 
                    } 
                    else { 
                        if(preg_match("/^.*\.(pdf)$/i", $file)){
                            $fpath = $src.'/'.$file;
                            $filelastmodified = filemtime($fpath);
                            
                            if(Carbon::parse($filelastmodified)->addSeconds((config('files.default.minutes_until_expiry')*60))->isPast()){
                                
                                copy($src . '/' . $file, $dst.'/'.$childFolder . '/' . $file);
                                file_put_contents($dst.'/.htaccess',"Options -Indexes\nRewriteRule ^ *.pdf [L]");
                                unlink($src . '/' . $file);
                                if(self::is_dir_empty($src))
                                    rmdir( $src );
                            } else {
                                if(file_exists($dst)){
                                    if(file_exists(($dst . "/.htaccess")))
                                        unlink($dst . "/.htaccess");
                                    rmdir($dst);
                                } 
                            }
                        }
                        
                    }  
                } 
            }
        }else{
            while(false !== ( $file = readdir($dir)) ) { 
                if (( $file != '.' ) && ( $file != '..' )) { 
                    if ( is_dir($src . '/' . $file) ) { 
                        self::recurseCopy($src . '/' . $file , $dst . '/' . $file); 
                    } 
                    else { 
                        if(preg_match("/^.*\.(pdf)$/i", $file)){
                            $fpath = $src.'/'.$file;
                            $filelastmodified = filemtime($fpath);
                            
                            if(Carbon::parse($filelastmodified)->addSeconds((config('files.default.minutes_until_expiry')*60))->isPast()){
                                
                                copy($src . '/' . $file, $dst.'/'.$childFolder . '/' . $file);
                                file_put_contents($dst.'/.htaccess',"Options -Indexes\nRewriteRule ^ *.pdf [L]");
                                unlink($src . '/' . $file);
                                if(self::is_dir_empty($src))
                                    rmdir( $src );
                            } else {
                                if(file_exists($dst)){
                                    if(file_exists(($dst . "/.htaccess")))
                                        unlink($dst . "/.htaccess");
                                    if(self::is_dir_empty($dst))
                                        rmdir( $dst );
                                } 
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
