<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Carbon\Carbon;

class FileExpireController extends Controller
{
   public static function moveExpireFiles($path)
   {
        $tenant_id = array();
        $tenants = tenancy()->all();
        
        Log::info("moveExpireFiles:",$tenants->toArray());
        
        foreach ($tenants as $tenant) {
            $folder = base_path("public/tenant/".$tenant->id."/files/".$path);
            
            Log::info("folder:",array('folder' => $folder));
            
            if(file_exists($folder)){
                $expire_file_path = base_path("public/tenant/".$tenant->id."/expired-files");
                
                self::recurseCopy($folder,$expire_file_path,$path);
                
                Log::info('Files has been moved to '.$expire_file_path.' folder. Date: ' . Carbon::now()->format('d-m-Y'));
            }
        }
   }
   
   
   public static function recurseCopy($src,$dst, $childFolder='') { 

        $dir = opendir($src);
        
        if(!file_exists($dst)) 
            mkdir($dst);
            
        file_put_contents($dst.'/.htaccess',"Deny from all");
            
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
                                unlink($src . '/' . $file);
                                if(self::is_dir_empty($src))
                                    rmdir( $src );
                            } else {
                                if(file_exists($dst)){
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
                                unlink($src . '/' . $file);
                                if(self::is_dir_empty($src))
                                    rmdir( $src );
                            } else {
                                if(file_exists($dst)){
                                    unlink($dst . "/.htaccess");
                                    rmdir($dst);
                                } 
                            }
                        }
                            
                    }  
                } 
            } 
        }
        
        closedir($dir); 
    }
    
    public static function is_dir_empty($dir) {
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
