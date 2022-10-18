<?php
     
/**
 * 
 * ATTENTION!
 * This class has been disabled because this potentially destructive command was found in it:
 * Artisan::call('config:clear'); 
 * 
 * This command can break the application if run on production. 
 * If you need this class, refactor it so you 
 * don't need to run operations on artisan's config cache
 * 
 */

namespace App\Console\Commands;


use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Exception\InvalidArgumentException;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;

use App\Http\Helpers\CommonHelpers;

class AddLender extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'add:lender {--name= : Lender name} {--type= : Loan type}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new lender';
    
    /**
     * The filesystem instance.
     *
     * @var \Illuminate\Filesystem\Filesystem
     */
    protected $files;
    
    /**
     * The list of loan types.
     *
     * @var array
     */
    private $loanTypes = ['asset','personal'];
    
    const CONFIG_PATH_WINDOWS = 'App\Nodifi\Lenders\\';
    const CONFIG_PATH_LINUX = 'app/Nodifi/Lenders/';
    
    /**
     * Create a new controller creator command instance.
     *
     * @param  \Illuminate\Filesystem\Filesystem  $files
     * @return void
     */
    public function __construct(Filesystem $files)
    {
        parent::__construct();
        
        $this->files = $files;
    }
    
    /**
     * Execute the console command.
     *
     * @return bool|null
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function handle()
    {
        
        /**
         * 
         * ATTENTION!
         * This class has been disabled because this potentially destructive command was found in it:
         * Artisan::call('config:clear'); 
         * 
         * This command can break the application if run on production. 
         * If you need this class, refactor it so you 
         * don't need to run operations on artisan's config cache
         * 
         */

        // $this->checkArgsOpt();
        
        // $name = $this->getDefaultNamespace();
        
        // $this->buildClass('RunQuote',$name);
        // $this->buildClass('SubmitApplication',$name);
        // $this->buildTrait($name);
        // $this->buildEnum($name);
        // $this->appendConfig();
    }
    
    /**
     * Build the class.
     *
     * @param  string  $className
     * @param  string  $name
     * @return string
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    private function buildClass($className, $name)
    {
        
        $stub = $this->files->get($this->getStub($className));
        
        $stub = $this->replaceNamespace($stub,$name)->replaceClass($stub, $className)->replaceTrait($stub);
        
        $slash = CommonHelpers::isWindows() ? "\\" : "/";
        
        $path = $this->getNamespace($name).$slash.$this->getNameInput().$slash.$className.".php";
        
        if(class_exists(str_replace('.php','',$path))){
            $this->error('Lender '.$className.' Class already exists!');
            return false;
        }
        
        $this->makeDirectory($path);
        
        $this->files->put($path, $stub);
        $this->info('Lender '.$className.' Class created successfully.');
    }
    
    /**
     * Build the trait with the given name.
     *
     * @param  string  $name
     * @return string
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    private function buildTrait($name)
    {
        $slash = CommonHelpers::isWindows() ? "\\" : "/";
        $stub = $this->files->get($this->getStub());
        $stub = $this->replaceTrait($stub);
        $path = $this->getNamespace($name).$slash."Traits".$slash.$this->getNameInput().".php";
        
        if(trait_exists(str_replace('.php','',$path))){
            $this->error('Lender Trait already exists!');
            return false;
        }
        
        $this->makeDirectory($path);
        
        $this->files->put($path, $stub);
        $this->info('Lender Trait created successfully.');
    }
    
    /**
     * Build the enum with the given name.
     *
     * @return string
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    private function buildEnum()
    {
        $stub = $this->files->get($this->getStub('enum'));
        $path = CommonHelpers::isWindows() ? "resources\\files\lookup\lenders\\".$this->getNameInput()."\\enum.php" : "resources/files/lookup/lenders/".$this->getNameInput()."/enum.php";
        
        $path = base_path($path);
        
        if(file_exists($path)){
            $this->error('Lender Enum already exists!');
            return false;
        }
        
        $this->makeDirectory($path);
        
        $this->files->put($path, $stub);
        $this->info('Lender Enum created successfully.');
    }
    
    /**
     * Append the lender key in the config/lenders.php.
     *
     * @return string
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    private function appendConfig()
    {
        $configPath = CommonHelpers::isWindows() ? 'config\lenders.php' : 'config/lenders.php';
        $path = base_path($configPath);
        
        $lenderKey = strtolower(str_replace(" ","-",$this->option('name')));
        $lenderLogo = strtolower($this->getNameInput());
        $lenderName = $this->option('name');
        
        if(strpos($this->files->get($path),$lenderKey) !== false) {
            $this->error('Lender key already exists!');
            return false;
        }
        
        $loanType = trim($this->option('type'));
        
        $seekNumber = CommonHelpers::isWindows() ? 5 : 4;
        
        $fp = fopen($path,'c');
        fseek($fp, -($seekNumber), SEEK_END);
        fwrite($fp,"    'api-$loanType-$lenderKey'  => ['lender-logo-$lenderLogo', '$lenderName', 'SubmitApplication'],\r\n];\r\n");
        fclose($fp);
        
        $this->info('Lender Config updated successfully.');
        
        // Artisan::call('config:clear'); !!! - DO NOT EVER CALL THIS IN A CLASS
        
    }
    
    /**
     * 
     * Get the stub file for the generator.
     *
     * @param  string  $type
     * @return string
     */
    private function getStub($type='trait')
    {
        $path = CommonHelpers::isWindows() ? 'Console\Commands\Stubs\lenders\create-'.Str::kebab($type).'.stub' : 'Console/Commands/Stubs/lenders/create-'.Str::kebab($type).'.stub';
        return  app_path($path);
    }
    
    /**
     * Replace the namespace for the given stub.
     *
     * @param  string  $stub
     * @param  string  $name
     * @return $this
     */
    protected function replaceNamespace(&$stub, $name)
    {
        if(CommonHelpers::isWindows()){
            $namespace = $this->getNamespace($name);
        } else {
            $namespace = str_replace(["app","/"],["App","\\"],$this->getNamespace($name));
        }
        
        $stub = str_replace('DummyNamespace', $namespace."\\".$this->getNameInput(), $stub);

        return $this;
    }
    
    /**
     * Replace the class name for the given stub.
     *
     * @param  string  $stub
     * @param  string  $className
     * @return $this
     */
    protected function replaceClass(&$stub, $className)
    {
        $stub = str_replace('DummyClass', $className, $stub);

        return $this;
    }
    
    /**
     * Replace the trait name for the given stub.
     *
     * @param  string  $stub
     * @return string
     */
    protected function replaceTrait($stub)
    {
        return str_replace('DummyTrait', $this->getNameInput(), $stub);
    }

    /**
     * Get the default namespace for the class.
     *
     * @return string
     */
    private function getDefaultNamespace()
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS : self::CONFIG_PATH_LINUX;
        return $path . $this->getNameInput();
    }
    
    /**
     * Get the desired class name from the input.
     *
     * @return string
     */
    private function getNameInput()
    {
        return str_replace(" ","",$this->option('name'));
    }
    
    /**
     * Get the full namespace for a given class, without the class name.
     *
     * @param  string  $name
     * @return string
     */
    private function getNamespace($name)
    {
        $slash = CommonHelpers::isWindows() ? "\\" : "/";
        return trim(implode($slash, array_slice(explode($slash, $name), 0, -1)), $slash);
    }
    
    /**
     * Build the directory for the class if necessary.
     *
     * @param  string  $path
     * @return string
     */
    private function makeDirectory($path)
    {
        if (! $this->files->isDirectory(dirname($path))) {
            $this->files->makeDirectory(dirname($path), 0777, true, true);
        }

        return $path;
    }
    
    /**
     * Checks the options and arguments.
     *
     * @throws \Symfony\Component\Console\Exception\InvalidArgumentException
     */
    private function checkArgsOpt()
    {
        $command = $this->argument('command');
        
        if($command != $this->name){
            throw new InvalidArgumentException("The command ".$command." does not exist.");
        }
        
        if(empty($this->option('name'))){
            throw new InvalidArgumentException("Not enough options (missing: --name=).");
        }
        
        if(empty($this->option('type'))){
            throw new InvalidArgumentException("Not enough options (missing: --type=).");
        }
        
        if(!in_array($this->option('type'),$this->loanTypes)){
            throw new InvalidArgumentException("Invalid loan type. It must be asset or personal only.");
        }
        
    }
    
}
