<?php

/**
 * @brief staticCache, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Franck Paul and contributors
 *
 * @copyright Franck Paul contact@open-time.net
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */
declare(strict_types=1);

namespace Dotclear\Plugin\staticCache;

use Dotclear\App;
use Dotclear\Helper\Process\TraitProcess;

class Prepend
{
    use TraitProcess;

    public static function init(): bool
    {
        if (!defined('DC_SC_CACHE_ENABLE')) {
            define('DC_SC_CACHE_ENABLE', false);
        }

        if (!defined('DC_SC_CACHE_DIR')) {
            define('DC_SC_CACHE_DIR', App::config()->cacheRoot() . DIRECTORY_SEPARATOR . 'dcstaticcache');
        }

        $enabled = constant('DC_SC_CACHE_ENABLE') === true;

        return self::status(My::checkContext(My::PREPEND) && $enabled && function_exists('touch'));
    }

    public static function process(): bool
    {
        if (!self::status()) {
            return false;
        }

        App::behavior()->addBehaviors([
            'urlHandlerServeDocument'  => CoreBehaviors::urlHandlerServeDocument(...),
            'publicBeforeDocumentV2'   => CoreBehaviors::publicBeforeDocumentV2(...),
            'coreBlogAfterTriggerBlog' => CoreBehaviors::coreBlogAfterTriggerBlog(...),
        ]);

        return true;
    }
}
