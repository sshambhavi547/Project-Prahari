<?php
/**
 * Central bilingual string table.
 * Fixes Ref 5.4.6 (simultaneous multi-language update) and
 * Ref 5.4.10 (bilingual with Unicode) by making every page pull
 * from one source instead of separate hard-coded HTML per language.
 */

$STRINGS = [
    'en' => [
        'site_title'        => 'Prahari - Public Works Department, UP',
        'skip_link'         => 'Skip to main content',
        'nav_home'          => 'Home',
        'nav_about'         => 'About Us',
        'nav_help'          => 'Help',
        'nav_contact'       => 'Contact Us',
        'nav_sitemap'       => 'Sitemap',
        'nav_feedback'      => 'Feedback',
        'nav_national'      => 'National Portal',
        'login_title'       => 'Prahari Login',
        'username'          => 'Username',
        'password'          => 'Password',
        'user_type'         => 'User Type',
        'user_type_contractor' => 'Contractor',
        'user_type_pwd'     => 'PWD',
        'login_btn'         => 'Login',
        'help_link'         => 'Help and Videos for Prahari',
        'lang_switch_notice'=> 'You are switching the page language to Hindi. Content will reload.',
        'external_link_notice' => 'This link will take you to an external, non-government website.',
        'last_updated'      => 'Last Updated / Reviewed',
        'footer_copyright'  => 'Content owned and maintained by Public Works Department, Government of Uttar Pradesh',
        'footer_designed'   => 'Designed & developed to meet GIGW 3.0 guidelines',
        'about_heading'     => 'About Us',
        'contact_heading'   => 'Contact Us',
        'feedback_heading'  => 'Feedback',
        'sitemap_heading'   => 'Sitemap',
        'wim_heading'       => 'Web Information Manager',
        'login_error'       => 'Invalid username or password. Please check your credentials and try again.',
    ],
    'hi' => [
        'site_title'        => 'प्रहरी - लोक निर्माण विभाग, उत्तर प्रदेश',
        'skip_link'         => 'मुख्य सामग्री पर जाएँ',
        'nav_home'          => 'मुख्य पृष्ठ',
        'nav_about'         => 'हमारे बारे में',
        'nav_help'          => 'सहायता',
        'nav_contact'       => 'संपर्क करें',
        'nav_sitemap'       => 'साइटमैप',
        'nav_feedback'      => 'प्रतिक्रिया',
        'nav_national'      => 'राष्ट्रीय पोर्टल',
        'login_title'       => 'प्रहरी लॉग इन',
        'username'          => 'उपयोगकर्ता नाम',
        'password'          => 'पासवर्ड',
        'user_type'         => 'उपयोगकर्ता का प्रकार',
        'user_type_contractor' => 'ठेकेदार',
        'user_type_pwd'     => 'लोक निर्माण विभाग',
        'login_btn'         => 'लॉग इन करें',
        'help_link'         => 'सहायता और वीडियो प्रहरी के लिए',
        'lang_switch_notice'=> 'आप पृष्ठ की भाषा हिंदी में बदल रहे हैं। सामग्री पुनः लोड होगी।',
        'external_link_notice' => 'यह लिंक आपको एक बाहरी, गैर-सरकारी वेबसाइट पर ले जाएगा।',
        'last_updated'      => 'अंतिम अद्यतन / समीक्षा',
        'footer_copyright'  => 'सामग्री का स्वामित्व एवं रखरखाव लोक निर्माण विभाग, उत्तर प्रदेश सरकार द्वारा',
        'footer_designed'   => 'GIGW 3.0 दिशानिर्देशों के अनुरूप डिज़ाइन और विकसित',
        'about_heading'     => 'हमारे बारे में',
        'contact_heading'   => 'संपर्क करें',
        'feedback_heading'  => 'प्रतिक्रिया',
        'sitemap_heading'   => 'साइटमैप',
        'wim_heading'       => 'वेब सूचना प्रबंधक',
        'login_error'       => 'अमान्य उपयोगकर्ता नाम या पासवर्ड। कृपया अपने विवरण जांचें और पुनः प्रयास करें।',
    ],
];

function t($key) {
    global $STRINGS;
    $lang = current_lang();
    return $STRINGS[$lang][$key] ?? $STRINGS['en'][$key] ?? $key;
}
