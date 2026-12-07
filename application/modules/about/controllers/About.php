<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class About extends MX_Controller
{
    function index()
    {
        $data['title'] = "About Us - Trusted Packers and Movers | " . $this->comp['company3'];
        $data['description'] = "Learn about " . $this->comp['company3'] . ", IBA-approved packers and movers with 18+ years of experience. Safe packing, transparent pricing and stress-free relocation across India.";
        $data['module'] = "about";
        $data['view_file'] = "about";
        echo Modules::run('template/layout2', $data);
    }

    function choose()
    {
        $data['title'] = "Why Choose Us - Best Packers and Movers | " . $this->comp['company3'];
        $data['description'] = "See why customers choose " . $this->comp['company3'] . ": careful packing, transparent pricing, trained crew, GPS tracking and damage-free home and vehicle shifting across India.";
        $data['module'] = "about";
        $data['view_file'] = "choose";
        echo Modules::run('template/layout2', $data);
    }

    function faqs()
    {
        $data['title'] = "Frequently Asked Questions | " . $this->comp['company3'];
        $data['description'] = "Find clear answers to frequently asked questions about " . $this->comp['company3'] . ", pricing, packing materials, IBA approval, tracking, and relocation services across India.";
        $data['module'] = "about";
        $data['view_file'] = "faqs";
        echo Modules::run('template/layout2', $data);
    }

    function testimonials()
    {
        redirect('reviews', 'location', 301);
    }

    function reviews()
    {
        // Redirect to main reviews module
        redirect('reviews');
    }

    function privacy()
    {
        $data['title'] = "Privacy Policy | " . $this->comp['company3'];
        $data['description'] = "How " . $this->comp['company3'] . " handles and protects your personal data during your relocation.";
        $data['module'] = "about";
        $data['view_file'] = "privacy";
        echo Modules::run('template/layout2', $data);
    }

    function terms()
    {
        $data['title'] = "Terms & Conditions | " . $this->comp['company3'];
        $data['description'] = "The terms and conditions governing our relocation services at " . $this->comp['company3'] . ".";
        $data['module'] = "about";
        $data['view_file'] = "terms";
        echo Modules::run('template/layout2', $data);
    }
}

