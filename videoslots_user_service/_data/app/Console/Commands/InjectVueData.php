<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class InjectVueData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vs:inject';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Injects the scripts for injecting preload data and tags for filling with SEO data';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $fileName = __DIR__.'/../../../resources/views/VueApp/index.blade.php';
        $injectionsFileName = __DIR__.'/../../../resources/views/VueApp/headerInjections.php';
        // Read File
        $this->info("Reading file: ".$fileName);
        $oldBuidFile = file_get_contents($fileName);

        $this->info("Reading file: ".$injectionsFileName);
        $scriptToInject = file_get_contents($injectionsFileName);

        if ( $oldBuidFile  == false || $scriptToInject == false) {
            $this->info( "Couldn't read the file" );
            $this->info($oldBuidFile);
            return;
        }
        // Search for header <head>        
        $injectionPoint = '<head>';
        $position = strpos( $oldBuidFile, $injectionPoint );

        if ($position) {
            $this->info("Injecting injections into head...");

            // search for replace just in case we already ran the command
            if (strpos( $oldBuidFile, $scriptToInject ) ){
                $this->info("You already injected the script. Aborting...");
                return;
            }       

            $newBuildFile = substr_replace($oldBuidFile, $scriptToInject, $position + strlen($injectionPoint), 0); // 0 for inserting string

            $this->info("Saving to file...");
            if (!file_put_contents($fileName, $newBuildFile)) {
                $this->info("Error");    
            }
            $this->info("Ok");
            $this->info("Finish");
        } else {
            $this->info("Couldn't find the header");
        }

    }
}
