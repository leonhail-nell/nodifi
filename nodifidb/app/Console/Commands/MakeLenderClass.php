<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Exception\InvalidArgumentException;
use Illuminate\Support\Facades\Artisan;

use App\Http\Helpers\Tests\CommonHelpers;

class MakeLenderClass extends GeneratorCommand
{
     /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:lender-class {name : The name of the class} {--lender= : Lender name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new lender class';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Lender Class';

    /**
     * The name of lender being generated.
     *
     * @var string
     */
    private $lenderName;
    
    /**
     * The prefix names of lender class being generated.
     *
     * @var string
     */
    private $prefixArray = [
        'Run'    => 'run-quote',
        'Submit' => 'submit-application'
    ];
    
    const CONFIG_PATH_WINDOWS = '\Nodifi\Lenders';
    const CONFIG_PATH_LINUX = '/Nodifi/Lenders';
    
    /**
     * Build the class with the given name.
     *
     * @param  string  $name
     * @return string
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    protected function buildClass($name)
    {
        $this->setLenderName();
        
        $stub = $this->files->get($this->getStub());
        $stub = $this->replaceNamespace($stub, $name)->replaceClass($stub, $name);
        
        return str_replace('DummyTrait', $this->lenderName, $stub);
    }
    
    /**
     * Set lender name
     *
     * @return  void
     */
    private function setLenderName()
    {
        $this->lenderName = ucwords(strtolower($this->option('lender')));
    }
    
    /**
     * Replace the class name for the given stub.
     *
     * @param  string  $stub
     * @param  string  $name
     * @return string
     */
    protected function replaceClass($stub, $name)
    {
        if(!$this->argument('name')){
            throw new InvalidArgumentException("Missing required argument model name");
        }
        
        $slash = CommonHelpers::isWindows() ? "\\" : "/";
        $class = str_replace($this->getNamespace($name).$slash, '', $name);
        
        return str_replace('DummyClass', $class, $stub);
    }

    /**
     * 
     * Get the stub file for the generator.
     *
     * @return string
     */
    protected function getStub()
    {
        $classNameRun = substr($this->getNameInput(),0,3);
        $classNameSubmit = substr($this->getNameInput(),0,6);
        
        $path = CommonHelpers::isWindows() ? 'Console\Commands\Stubs\lenders\create-'.$this->prefixArray[$classNameRun].'.stub' : 'Console/Commands/Stubs/lenders/create-'.$this->prefixArray[$classNameRun].'.stub';
        
        if(isset($this->prefixArray[$classNameRun])){
            
            $path = CommonHelpers::isWindows() ? 'Console\Commands\Stubs\lenders\create-'.$this->prefixArray[$classNameRun].'.stub' : 'Console/Commands/Stubs/lenders/create-'.$this->prefixArray[$classNameRun].'.stub';
            return  app_path($path);
            
        } else if (isset($this->prefixArray[$classNameSubmit])) {
            
            $path = CommonHelpers::isWindows() ? 'Console\Commands\Stubs\lenders\create-'.$this->prefixArray[$classNameSubmit].'.stub' : 'Console/Commands/Stubs/lenders/create-'.$this->prefixArray[$classNameSubmit].'.stub';
            return  app_path($path);
            
        } else {
            throw new InvalidArgumentException("Class name should have prefixes like Run or Submit.");
        }
        
    }
   
    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        $this->setLenderName();
        
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS : self::CONFIG_PATH_LINUX;
        $pathWSlush = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS."\\" : self::CONFIG_PATH_LINUX."/";
        
        if($this->lenderName!=null){
            return $rootNamespace . $pathWSlush . $this->lenderName;
        }
        
        return $rootNamespace . $path;
    }
    
    /**
     * Build the directory for the class if necessary.
     *
     * @param  string  $path
     * @return string
     */
    protected function makeDirectory($path)
    {
        if (! $this->files->isDirectory(dirname($path))) {
            throw new InvalidArgumentException("Lender does not exist. Kindly add the lender by calling the below command.\r\n   add:lender");
        }

        return $path;
    }
}
