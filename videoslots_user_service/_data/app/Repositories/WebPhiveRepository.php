<?php
namespace App\Repositories;

class WebPhiveRepository
{
    protected $localizer;

    public function __construct()
    {
        $this->localizer = phive('Localizer');
        $this->setLanguageOnLocalizer();
    }

    /**
     * Will check if in the URL from which the request is coming from contains a language and set it to the phive Localizer (logic from /videoslots/index.php + Pager.php).
     * If a $path is specified i'll check on that, otherwise i will use the referer for standard graphQL query
     *
     * Special case: on PagerRepository the language is already set by "getPageFromDir", so no need to call this.
     *
     * Behind the scene this is needed on different scenarios
     * (Ex. "lic()" calling "getLicCountry()" for not logged user use the language from Localizer)
     */
    protected function setLanguageOnLocalizer($path = null) {
        if(!$path) {
            // determine if the request come graphql or we are preloading data directly from laravel
            $referer = request()->getPathInfo() === '/graphql' ? request()->headers->get('referer') : request()->getUri();
            $urlParam = parse_url($referer);
            $path = $urlParam['path'];
        }
        // If the url contain the language ['sv','newsite','somepage'] else just ['newsite','somepage']
        $pathAsArray = explode('/',trim($path,'/'));

        // If language is found i'll remove that from the $pathAsArray array so i just have the cleaned path back.
        if ($this->localizer->languageExists($pathAsArray[0])) {
            $language = array_shift($pathAsArray);
        } else {
            $language = $this->localizer->getDefaultLanguage();
        }
        $this->localizer->setLanguage($language);

        return $pathAsArray;
    }
}

