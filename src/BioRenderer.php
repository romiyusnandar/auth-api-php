<?php

declare(strict_types=1);

namespace App;

use Smarty;

final class BioRenderer
{
    public static function render(string $bio): string
    {
        $smarty = new Smarty();
        $smarty->setTemplateDir(BASE_PATH . '/storage/bio-templates');
        $smarty->setCompileDir(BASE_PATH . '/storage/bio-cache');

        if (!is_dir(BASE_PATH . '/storage/bio-templates')) {
            mkdir(BASE_PATH . '/storage/bio-templates', 0755, true);
        }
        if (!is_dir(BASE_PATH . '/storage/bio-cache')) {
            mkdir(BASE_PATH . '/storage/bio-cache', 0755, true);
        }

        return $smarty->fetch('string:' . $bio);
    }
}
