<?php
declare(strict_types=1);

/**
 * نقطهٔ ورود فریمورک Tavaan — bootstrap.
 *
 * راه‌حل مرغ-تخم‌مرغ: پایه‌های لازم مستقیم require می‌شوند، سپس ErrorHandler
 * (فاز ۰) و Autoloader (فاز ۱۰) فعال می‌شوند. پس از فعال‌شدن Autoloader،
 * همهٔ کلاس‌های دیگر از طریق بارگذار بارگذاری می‌شوند.
 *
 * @see ADR-007 (بارگذار بومی و راه‌حل مرغ-تخم‌مرغ)
 */

$base = dirname(__DIR__) . '/src';

// --- پایه‌های مستقیم (پیش از بارگذار) ---
require_once $base . '/Exception/TavaanException.php';
require_once $base . '/Exception/Engine/EngineException.php';
require_once $base . '/Exception/Engine/EngineStateException.php';
require_once $base . '/Exception/Runtime/RuntimeException.php';
require_once $base . '/Exception/Runtime/RuntimeErrorException.php';
require_once $base . '/Engine/EngineContract.php';
require_once $base . '/Engine/EngineBase.php';
require_once $base . '/Engine/Layering/LayeringContract.php';
require_once $base . '/Engine/Bootstrap/PhaseContract.php';
require_once $base . '/Engine/Group/GroupContract.php';
require_once $base . '/Kernel/ErrorHandler/ErrorHandler.php';
require_once $base . '/Kernel/Autoloader/Autoloader.php';

// --- فاز ۰: ErrorHandler (نخستین موتور) ---
$errorHandler = new Tavaan\Kernel\ErrorHandler\ErrorHandler();
$errorHandler->register();
$errorHandler->boot();

// --- فاز ۱۰: Autoloader ---
$autoloader = new Tavaan\Kernel\Autoloader\Autoloader();
$autoloader->register();
$autoloader->boot();

// --- فاز ۲۰: Environment (بارگذاری از طریق بارگذار) ---
$environment = new Tavaan\Kernel\Environment\Environment();
$environment->register();
$environment->boot();

// --- فاز ۳۰: Config (تزریق Environment) ---
$config = new Tavaan\Kernel\Config\Config($environment);
$config->register();
$config->boot();

// --- فاز ۴۰: Container ---
$container = new Tavaan\Kernel\Container\Container();
$container->register();
$container->boot();

// ثبت موتورهای هسته در ظرف برای تحلیل بعدی
$container->bind('engine.errorhandler', $errorHandler);
$container->bind('engine.autoloader', $autoloader);
$container->bind('engine.environment', $environment);
$container->bind('engine.config', $config);
$container->bind('engine.container', $container);

return $container;
