<?php

namespace Doctors\Plugin;

use Doctors\Plugin\RegisterEntities;
use Doctors\Plugin\DoctorsMeta;
use Doctors\Plugin\Filter;
use Doctors\Plugin\TemplateLoader;
use Doctors\Plugin\Assets;
use Doctors\Plugin\Admin\DemoImporter;

class Init
{
    public function run(): void
    {
        new RegisterEntities();
        new DoctorsMeta();
        new DemoImporter();
        new Filter();
        new Assets();
        new TemplateLoader();
    }
}
