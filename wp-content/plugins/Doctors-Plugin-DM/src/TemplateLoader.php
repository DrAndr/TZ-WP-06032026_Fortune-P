<?php

namespace Doctors\Plugin;

class TemplateLoader
{
    protected string $template_path;

    public function __construct()
    {
        $this->template_path = plugin_dir_path(__DIR__ .'/src/'). 'templates/';
        add_filter('template_include', [$this, 'loadTemplates']);
    }

    public function loadTemplates(string $template): string
    {
        if (is_singular('doctor')) {
            $custom = $this->template_path . 'single-doctor.php';
            if (file_exists($custom)) {
                return $custom;
            }
        }

        if (is_post_type_archive('doctor')) {
            $custom = $this->template_path . 'archive-doctor.php';
            // $custom = $this->template_path . 'taxonomy-city.php';
            if (file_exists($custom)) {
                return $custom;
            }
        }

        return $template;
    }
}
