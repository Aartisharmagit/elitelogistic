<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>
<?php
class Home extends MX_Controller
{
    function error()
    {
        $this->oldurl_to_newurl();
        // Real 404 status so Google doesn't index missing pages as soft-404s
        $this->output->set_status_header(404);
        $data['title'] = "Page Not Found | " . $this->comp['company3'];
        $data['description'] = "The requested page was not found at " . $this->comp['company3'] . ".";
        $data['module'] = "home";
        $data['view_file'] = "error";
        echo Modules::run('template/layout2', $data);
    }
    function index()
    {

        $data['title'] = "Best Packers and Movers in Hyderabad | Elite Logistics";
        $data['description'] = "Reliable IBA-approved packers and movers in India. Elite Logistics offers safe home shifting, office relocation, & vehicle transport.";

        $data['hero_h1'] = 'Best Logistics Packers and Movers: <span class="hero-title-accent">Secure and Reliable Moving Services</span> <span class="hero-title-underline">across India</span>';
        $data['hero_subtitle'] = "";

        $data['module'] = "home";
        $data['view_file'] = "home";
        echo Modules::run('template/layout1', $data);
    }

    public function oldurl_to_newurl()
    {
        $url = trim($this->uri->uri_string(), '/');

        if ($url === "packers-and-movers-in-hafeezpet") {
            redirect("hafeezpet-packers-movers-hyderabad", 'location', 301);
        } else if ($url === "complete-home-shifting-checklist-before-moving") {
            redirect(site_url(), 'location', 301);
        } else if($url === "packers-and-movers-in-kerala") {
            redirect("kerala", 'location', 301);
        } else if($url === "packers-and-movers-in-bihar") {
            redirect(site_url(), 'location', 301);
        } else if($url === "packers-and-movers-in-delhi") {
            redirect(site_url(), 'location', 301);
        } else if($url === "packers-and-movers-in-ramanthapur") {
            redirect("ramanthapur-packers-movers-hyderabad", 'location', 301);
        } else if($url === "packers-and-movers-in-kukatpally") {
            redirect("kukatpally-packers-movers-hyderabad", 'location', 301);
        } else if($url === "packers-and-movers-in-manipur") {
            redirect(site_url(), 'location', 301);
        } else if($url === "packers-and-movers-in-uttarakhand") {
            redirect(site_url(), 'location', 301);
        } else if($url === "packers-and-movers-in-nagaland") {
            redirect(site_url(), 'location', 301);
        } else if($url === "packers-and-movers-in-madhapur") {
            redirect("madhapur-packers-movers-hyderabad", 'location', 301);
        } else if($url === "packers-and-movers-in-chandanagar") {
            redirect("chandanagar-packers-movers-hyderabad", 'location', 301);
        } else if($url === "packers-and-movers-in-bowenpally") {
            redirect("bowenpally-packers-movers-hyderabad", 'location', 301);
        } else if($url === "packers-and-movers-in-manikonda") {
            redirect("manikonda-packers-movers-hyderabad", 'location', 301);
        } else if($url === "manikonda-packers-movers-chennai") {
            redirect("manikonda-packers-movers-hyderabad", 'location', 301);
        } else if($url === "secunderabad-packers-movers-telangana") {
            redirect("secunderabad-packers-movers-hyderabad", 'location', 301);
        } else if($url === "packers-and-movers-in-rajasthan") {
            redirect(site_url(), 'location', 301);
        } else if($url === "packers-and-movers-in-chhattisgarh") {
            redirect(site_url(), 'location', 301);
        } else if($url === "packers-and-movers-in-haryana") {
            redirect(site_url(), 'location', 301);
        } else if($url === "packers-and-movers-in-himachal-pradesh") {
            redirect(site_url(), 'location', 301);
        } else if($url === "packers-and-movers-in-madhya-pradesh") {
            redirect(site_url(), 'location', 301);
        } else if($url === "packers-and-movers-hyderabad-to-bangalore") {
            redirect("bangalore-packers-movers-karnataka", 'location', 301);
        } else if($url === "complete-home-shifting-checklist-before-moving") {
            redirect(site_url(), 'location', 301);
        } else if($url === "packers-and-movers-hyderabad-to-chennai") {
            redirect("chennai-packers-movers-tamil-nadu", 'location', 301);
        } else if($url === "packers-and-movers-in-tamil-nadu") {
            redirect(site_url(), 'location', 301);
        } else if($url === "local-and-long-distance-moving-in-hyderabad") {
            redirect(site_url(), 'location', 301);
        }

        $this->legacy_redirects($url);
    }

    /**
     * 301 redirect old WordPress-era URLs (reported as Soft 404 in Search Console)
     * to the closest live page, instead of serving a thin 200 page.
     */
    private function legacy_redirects($url)
    {
        $data_dir = APPPATH . 'modules/packers_movers/views/data/';

        // Old WP service pages -> new city service pages
        $services = array(
            'loading-unloading-services-in-hyderabad'       => 'loading-unloading-in-hyderabad',
            'office-shifting-services-in-hyderabad'         => 'office-shifting-in-hyderabad',
            'home-shifting-services-in-hyderabad'           => 'home-shifting-in-hyderabad',
            'residential-commercial-moving-in-hyderabad'    => 'home-shifting-in-hyderabad',
            'car-bike-transportation-in-hyderabad'          => 'car-transport-in-hyderabad',
            'packing-unpacking-services-in-hyderabad'       => 'packing-moving-in-hyderabad',
            'transportation-services-in-hyderabad'          => 'packing-moving-in-hyderabad',
            'tracking/track'                                => 'track-shipment',
            'about'                                         => 'about-us',  
            'contact'                                       => 'contact-us',
            'areas'                                         => 'our-branches',
            'bangalore'                                     => 'bangalore-packers-movers-karnataka',
            'bengaluru-packers-movers-karnataka'            => 'bangalore-packers-movers-karnataka',
            'chennai'                                       => 'chennai-packers-movers-tamil-nadu',
            'nayaranguda-packers-movers-hyderabad'          => 'narayanguda-packers-movers-hyderabad',
            'chanda-nagar-packers-movers-hyderabad'         => 'chandanagar-packers-movers-hyderabad',    
        );
        if (isset($services[$url])) {
            redirect($services[$url], 'location', 301);
        }

        // Bare state slugs (/bihar, /maharashtra ...) -> state page
        if (preg_match('/^[a-z-]+$/', $url) && $url !== 'hyderabad' && is_file($data_dir . $url . '.php')
            && !in_array($url, array('cities', 'states', 'america', 'agra', 'bangalore', 'delhi'))) {
            redirect("packers-movers-$url-india", 'location', 301);
        }

        // /packers-and-movers-in-{state|area}
        if (preg_match('/^packers-and-movers-in-([a-z0-9-]+)$/', $url, $m)) {
            $slug = $m[1];
            if ($slug !== 'hyderabad' && is_file($data_dir . $slug . '.php')
                && !in_array($slug, array('cities', 'states', 'america', 'agra'))) {
                redirect("packers-movers-$slug-india", 'location', 301);
            }
            $hyd = $data_dir . 'hyderabad.php';
            if (is_file($hyd)) {
                $cities = array();
                include $hyd;
                foreach ($cities as $c) {
                    if (!empty($c['nm']) && trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($c['nm'])), '-') === $slug) {
                        redirect("$slug-packers-movers-hyderabad", 'location', 301);
                    }
                }
            }
            redirect(site_url(), 'location', 301);
        }
    }
}
