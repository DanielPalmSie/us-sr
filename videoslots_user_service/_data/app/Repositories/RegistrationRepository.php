<?php
/**
 * Created by PhpStorm.
 * User: dev
 * Date: 23/08/17
 * Time: 16:57
 */

namespace App\Repositories;

use App\Models\UsersSessions;
use Illuminate\Database\Query\Builder;
use App\Models\UsersGamesFavs;
use Carbon\Carbon;

class RegistrationRepository extends WebPhiveRepository
{

    public static function step1($args) {

        $step1 = self::getDataStep1($args);

        $step1 = json_decode(json_encode($step1), FALSE);

        $step1->result->countries->data_object->common = $step1->result->countries->data[0];
        $step1->result->countries->data_object->all = $step1->result->countries->data[1];
        $step1->result->banners->image_object = $step1->result->banners->data;

        $step1->result->countries->selected_object->value = empty($_SESSION['session_lang']) ? cuLanguage() : $_SESSION['session_lang'];
        $step1->result->countries->selected_object->label = $step1->result->countries->selected->label;

        foreach($step1->result->banners->image_object as $i=>$obj){
            $step1->result->banners->image_objects[$i]->image_name = $obj;
        }

        return $step1;
    }


    public static function step2($args) {

        $step2 = self::getDataStep2($args);

        $step2 = json_decode(json_encode($step2), FALSE);

        $step2->result->languages->language_object = $step2->result->languages->data;
        $step2->result->currency->selected_object = $step2->result->currency->selected;

        return $step2;
    }



    public static function getDataStep1($args)
    {
        /*
         * language
         */

        $cashier = phive('Cashier');
        $config = phive('Config');
        $ih = phive('ImageHandler');

        $country = !empty($_SESSION['rstep1']['country']) ? $_SESSION['rstep1']['country'] : phive('IpBlock')->getCountry();

        $lang = strtolower($country);

        // banners
        $fspin = $config->getByTagValues('freespins');
        $can_do = function($key) use ($country, $fspin){
            return in_array(strtolower($country), explode(',', strtolower($fspin[$key])));
        };
        $can_netent = $can_do('netent-reg-bonus-countries');

        $freespins_all_image_alias = '';
        $freespins_exceptions_image_alias = '';
        $freecash_image_alias = '';
        $welcomebonus_image_alias = '';

        // check if we have a bonus code, and if so get the image aliases
        if(!empty(phive('Bonuses')->getBonusCode())) {
            $freespins_all_image_alias          = $ih->getImageAliasForBonusCode('banner.registration.freespins.all.');
            $freespins_exceptions_image_alias   = $ih->getImageAliasForBonusCode('banner.registration.freespins.exceptions.');
            $freecash_image_alias               = $ih->getImageAliasForBonusCode('banner.registration.freecash.');
            $welcomebonus_image_alias           = $ih->getImageAliasForBonusCode('banner.registration.welcomebonus.');
        }


        $banners = [];

        ob_start();
        if($can_netent) {
            img($freespins_all_image_alias, 362, 180, 'banner.registration.freespins.all.default');
        } else {
            img($freespins_exceptions_image_alias, 362, 180, 'banner.registration.freespins.exceptions.default');
        }
        $banners[] = trim(ob_get_contents(), " \n");
        ob_end_clean();

        ob_start();
        img($freecash_image_alias, 362, 180, 'banner.registration.freecash.default');
        $banners[] = trim(ob_get_contents(), " \n");
        ob_end_clean();

        ob_start();
        img($welcomebonus_image_alias, 362, 180, 'banner.registration.welcomebonus.default');
        $banners[] = trim(ob_get_contents(), " \n");
        ob_end_clean();

        // get link to terms and conditions
        $overlay_link = phive('SQL')->getValue("SELECT attribute_value FROM boxes_attributes WHERE box_id = '893' AND attribute_name = 'overlay_link'");

        // end of banners

        $countries = $cashier->getBankCountries('', true);
        $countries = array_diff_key(phive('Cashier')->displayBankCountries($countries), $config->valAsArray('countries', 'block'));
        $js_array_countries = function($data) {
            $result = [];
            $cnt = $grp_id = 0;
            foreach($data as $val => $label) {
                if (!empty($label['type'])) {
                    $grp_id = $cnt;
                    $result[$cnt] = [
                        'type' => $label['type'],
                        'label' => $val,
                        'options' => []
                    ];
                    $cnt++;
                }
                else {
                    $result[$grp_id]['options'][] = [
                        'label' => $label,
                        'value' => empty($label['type']) ? $val : $val
                    ];
                }
            }
            return $result;
        };

        return [
            'success' => true,
            'result' => [
                'header' => [
                    'title' => 'register.step1.infoheader',
                    'info' => 'register.step1.infotext',
                    'chat_url' => phive()->getSetting('kayako_url'),
                    'step' => 'register.step1.top'
                ],
                'username' => [
                    'title' => 'register.username.nostar',
                    'message' => 'register.username.error.message',
                    'value' => !empty($_SESSION['rstep1']['username']) ? $_SESSION['rstep1']['username'] : ''
                ],
                'password' => [
                    'title' => 'register.password.nostar',
                    'title2' => 'register.secpassword.nostar',
                    'message' => 'register.password.error.message',
                    'value' => !empty($_SESSION['rstep1']['password']) ? $_SESSION['rstep1']['password'] : '',
                    'value2' => !empty($_SESSION['rstep1']['secpassword']) ? $_SESSION['rstep1']['secpassword'] : ''
                ],
                'email' => [
                    'title' => 'register.email.nostar',
                    'title2' => 'register.email2.nostar',
                    'value' => !empty($_SESSION['rstep1']['email']) ? $_SESSION['rstep1']['email'] : '',
                    'value2' => !empty($_SESSION['rstep1']['secemail']) ? $_SESSION['rstep1']['secemail'] : ''
                ],
                'mobile' => [
                    'title' => 'register.mobile.nostar',
                    'prefix' => $cashier->phoneFromIso($country),
                    'value' => !empty($_SESSION['rstep1']['mobile']) ? $_SESSION['rstep1']['mobile'] : ''
                ],
                'register_refer' => [
                    'show' => phive('UserHandler')->getSetting('refer_in_reg'),
                    'info' => 'register.step1.refer.info.html',
                    'value' => ''
                ],
                'tac' => [
                    'title' => 'register.toc1',
                    'link_title' => 'register.toc2',
                    'link' => llink(phive('Config')->getValue('registration', 'tco_link')),
                    'value' => !empty($_SESSION['rstep1']['conditions']) ? $_SESSION['rstep1']['conditions'] : ''
                ],
                'register_btn' => 'register',
                'countries' => [
                    'placeholder' => 'choose.country',
                    'data' => $js_array_countries($countries),
                    'selected' => [
                        'label' => isset($countries[$country]) ? $countries[$country] : '',
                        'value' => $country
                    ]
                ],
                'banners' => [
                    'header' => 'register.welcome.bonus.header',
                    'data' => $banners,
                    'tac' => [
                        'title' => 'box893.overlay.link',
                        'link' => $overlay_link
                    ]
                ]
            ]
        ];
    }


    public static function getDataStep2($args)
    {
        /*
         * language
         */

        $cur_langs = phive("Localizer")->getLangSelect("WHERE selectable = 1");

        $fc = new \FormerCommon();

        // the user was saved in step 1, so we can get the user object from the database
        // we either have the user_id in a GET param, or we have it in the session
        if(!empty($_SESSION['rstep1']['user_id'])) {
            $user_id = $_SESSION['rstep1']['user_id'];
        } elseif(!empty($_GET['uid'])) {
            $user_id = $_GET['uid'];
        } else {
            // cannot get the user object
            return ['success' => false, 'result' => ['user_not_found', 'go_to_step1']];
        }

        $user = cu($user_id);

        // Player is now considered registered for all intents and purposes with regards to the affiliate so we delete the cookie.
        unset($_COOKIE["referral_id"]);

        $country_prefix = phive('Cashier')->phoneFromIso($user->data['country']);
        $mobile = str_replace($country_prefix, '', $user->data['mobile']);

        // populate session with necessary info
        $_SESSION['rstep1']['email']            = $user->data['email'];
        $_SESSION['rstep1']['username']         = $user->data['username'];
        $_SESSION['rstep1']['country']          = $user->data['country'];
        $_SESSION['rstep1']['mobile']           = $mobile;
        $_SESSION['rstep1']['country_prefix']   = $country_prefix;
        $_SESSION['rstep1']['secemail']         = $user->data['email'];
        $_SESSION['rstep1']['conditions']       = "on"; // supposed to be selected on step1 // isset($user->data['conditions']) ? $user->data['conditions'] : '';
        $_SESSION['rstep1']['referring_friend'] = '';
        $_SESSION['rstep1']['user_id']          = $user->data['id'];

        if (!empty($_SESSION['rstep2']['preferred_lang'])) {
            $preselect_language = $_SESSION['rstep2']['preferred_lang'];
        } else {
            $preselect_language = 'en';
            if(isset($_SESSION['rstep1']['country'])){
                $preselect_language = strtolower($_SESSION['rstep1']['country']);
            }
        }

        $bonus_code = phive('Bonuses')->getBonusCode();
        if (!empty($_SESSION['rstep2']['bonus_code'])) {
            $bonus_code = $_SESSION['rstep2']['bonus_code'];
        }

        $required_age = phive('SQL')->getValue("SELECT reg_age FROM bank_countries WHERE iso = '{$_SESSION['rstep1']['country']}'");

        // currency
        if(!empty($_SESSION['rstep2']['currency'])) {
            $preselect_currency = $_SESSION['rstep2']['currency'];
        }
        else {
            if (!empty($_SESSION['cc'])) {
                $preselect_currency = $_SESSION['cc'];
                if (is_array($preselect_currency) && !empty($preselect_currency['code'])) {
                    $preselect_currency = $preselect_currency['code'];
                }
                else {
                    $preselect_currency = 'EUR';
                }
            } else {
                $currencies = ['AU' => 'AUD', 'CA' => 'CAD', 'GB' => 'GBP', 'NO' => 'NOK', 'SE' => 'SEK', 'US' => 'USD'];
                $preselect_currency = (!empty($_SESSION['rstep1']['country']) && isset($currencies[$_SESSION['rstep1']['country']])) ? $currencies[$_SESSION['rstep1']['country']] : 'EUR';
            }
        }
        $js_array_currency = function() {
            $data = cisos(false, false, false);
            $result = [];
            foreach ($data as $item) {
                $result[] = [
                    'label' => $item['code'],
                    'value' => $item['code']
                ];
            }
            return $result;
        };
        // end of currency

        $js_array_definer = function($data) {
            $result = [];
            foreach($data as $val => $label) {
                $result[] = [
                    'label' => $label,
                    'value' => $val
                ];
            }
            return $result;
        };

        $result = [
            'success' => true,
            'result' => [
                'header' => [
                    'info' => 'register.step2.infotext',
                    'chat_url' => phive()->getSetting('kayako_url'),
                    'step' => 'register.step2.top'
                ],
                'firstname' => [
                    'title' => 'register.firstname.nostar',
                    'value' => !empty($_SESSION['local_usr']['firstname']) ? $_SESSION['local_usr']['firstname'] : ''
                ],
                'lastname' => [
                    'title' => 'register.lastname.nostar',
                    'value' => !empty($_SESSION['local_usr']['lastname']) ? $_SESSION['local_usr']['lastname'] : ''
                ],
                'address' => [
                    'title' => 'register.address.nostar',
                    'value' => !empty($_SESSION['local_usr']['address']) ? $_SESSION['local_usr']['address'] : ''
                ],
                'zipcode' => [
                    'title' => 'register.zipcode.nostar',
                    'value' => !empty($_SESSION['local_usr']['zipcode']) ? $_SESSION['local_usr']['zipcode'] : ''
                ],
                'city' => [
                    'title' => 'register.city.nostar',
                    'value' => !empty($_SESSION['local_usr']['city']) ? $_SESSION['local_usr']['city'] : ''
                ],
                'languages' => [
                    'placeholder' => 'register.chooselang.nostar',
                    'data' => $js_array_definer($cur_langs),
                    'value' => $preselect_language
                ],
                'bonuscode' => [
                    'click' => 'register.click.bonus.code',
                    'title' => 'register.bonus_code.nostar',
                    'value' => $bonus_code
                ],
                'dob' => [
                    'label' => 'register.birthdate.nostar',
                    'value' => !empty($_SESSION['local_usr']['dob']) ? $_SESSION['local_usr']['dob'] : ''
                ],
                'currency' => [
                    'label' => 'register.currency.nostar',
                    'show' => phive("Currencer")->getSetting('multi_currency'),
                    'data' => $js_array_currency(),
                    'selected' => [
                        'label' => $preselect_currency,
                        'value' => $preselect_currency
                    ]
                ],
                'sex' => [
                    'label' => 'register.gender.nostar',
                    'male' => 'register.male',
                    'female' => 'register.female',
                    'value' => !empty($_SESSION['local_usr']['sex']) ? $_SESSION['local_usr']['sex'] : ''
                ],
                'validation_code' => [
                    'label' => 'enter.validation.code',
                    'email' => [
                        'label' => 'enter.email',
                        'value' => $user->getAttribute('email')
                    ],
                    'change_email_mobile' => 'register.change.email.mobile',
                    'mobile' => [
                        'label' => 'account.mobile',
                        'value' => $user->getAttribute('mobile')
                    ],
                    'email_code' => [
                        'placeholder' => 'validation.code.nostar',
                        'value' => !empty($_SESSION['rstep2']['email_code']) ? $_SESSION['rstep2']['email_code'] : ''
                    ],
                    'resend' => 'resend.code'
                ],
                'newsletter' => [
                    'label' => 'register.newsletter.label',
                    'value' => !empty($_SESSION['rstep2']['newsletter']) ? $_SESSION['rstep2']['newsletter'] : '',
                ],
                'age' => [
                    'required' => $required_age,
                    'label' => ($required_age > 18) ? 'register.iamabove21' : 'register.iamabove18',
                    'value' => !empty($_SESSION['rstep2']['over18']) ? $_SESSION['rstep2']['over18'] : ''
                ],
                'register' => [
                    'label' => 'register'
                ]
            ]
        ];


        return $result;
    }
}
