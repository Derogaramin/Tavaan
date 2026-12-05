<?php
declare(strict_types=1);

/**
 * آزمون دودی بومی هستهٔ Tavaan — بدون PHPUnit (اصل بدون‌وابستگی).
 *
 * راستی‌آزمایی زمان‌اجرایی: حالت موتورها، Container DI، استثناها، مانیفست.
 * اجرا: php tests/smoke.php
 */

$container = require __DIR__ . '/../bootstrap.php';

$pass = 0;
$fail = 0;
$failures = [];

function check(string $label, bool $cond): void
{
    global $pass, $fail, $failures;
    if ($cond) {
        echo "  ✓ {$label}\n";
        $pass++;
    } else {
        echo "  ✗ {$label}\n";
        $fail++;
        $failures[] = $label;
    }
}

echo "=== حالت موتورهای هسته (باید booted و سالم باشند) ===\n";
$engines = [
    'ErrorHandler' => $container->get('engine.errorhandler'),
    'Autoloader' => $container->get('engine.autoloader'),
    'Environment' => $container->get('engine.environment'),
    'Config' => $container->get('engine.config'),
    'Container' => $container->get('engine.container'),
];
foreach ($engines as $name => $engine) {
    check("{$name} state=booted", $engine->state() === 'booted');
    check("{$name} isHealthy=true", $engine->isHealthy());
}

echo "=== قراردادهای جانبی موتورها ===\n";
$errorHandler = $engines['ErrorHandler'];
$autoloader = $engines['Autoloader'];
check('ErrorHandler layer=0', $errorHandler->layer() === 0);
check('ErrorHandler phase=0', $errorHandler->bootstrapPhase() === 0);
check('ErrorHandler group=kernel', $errorHandler->group() === 'kernel');
check('Autoloader layer=0', $autoloader->layer() === 0);
check('Autoloader phase=10', $autoloader->bootstrapPhase() === 10);
check('Container layer=0', $engines['Container']->layer() === 0);
check('Config layer=1', $engines['Config']->layer() === 1);
check('Config acceptsDependency(0)=true', $engines['Config']->acceptsDependency(0) === true);
check('Config acceptsDependency(1)=false', $engines['Config']->acceptsDependency(1) === false);

echo "=== Container DI ===\n";
$container->bind('greeting', fn ($c) => 'سلام از Tavaan');
check('bind closure + get', $container->get('greeting') === 'سلام از Tavaan');
check('singleton (دومین get همان مقدار)', $container->get('greeting') === 'سلام از Tavaan');

$container->bind('obj', \stdClass::class);
check('bind classname + get instanceof stdClass', $container->get('obj') instanceof \stdClass);

check('has(greeting)=true', $container->has('greeting') === true);
check('has(missing)=false', $container->has('nope-nope') === false);

$threw = false;
try {
    $container->get('nope-nope');
} catch (\Tavaan\Exception\Container\BindingNotFoundException $e) {
    $threw = true;
}
check('get missing → BindingNotFoundException', $threw);

echo "=== Environment ===\n";
$env = $engines['Environment'];
check('env has(PATH)=true', $env->has('PATH') === true);
check('env get(PATH) غیرتهی', $env->get('PATH') !== null && $env->get('PATH') !== '');

echo "=== استثناها ===\n";
$ex = new \Tavaan\Exception\Engine\EngineStateException('engine.x', 'new', 'booted');
check('EngineStateException code=1001', $ex->getCode() === 1001);
check('استثنا instanceof TavaanException', $ex instanceof \Tavaan\Exception\TavaanException);
check('پیام شامل شناسهٔ فارسی', str_contains($ex->getMessage(), 'engine.x'));

$cfg = new \Tavaan\Exception\Configuration\ConfigurationInvalidException('app.debug', 'نبود فایل');
check('ConfigurationInvalidException code=6001', $cfg->getCode() === 6001);

echo "=== مانیفست ===\n";
$reader = new \Tavaan\Manifest\Reader(__DIR__ . '/../engines');
$m = $reader->readById('engine.autoloader');
check('manifest id=engine.autoloader', $m->id === 'engine.autoloader');
check('manifest version=0.0.1', $m->version === '0.0.1');
check('manifest layer=0', $m->layer === 0);
check('manifest phase=10', $m->phase === 10);
$checker = new \Tavaan\Manifest\Check();
check('manifest معتبر (Check)', $checker->isValid($m, $reader) === true);
check('allIds شامل ۵ موتور', count(array_intersect(
    ['engine.errorhandler', 'engine.autoloader', 'engine.environment', 'engine.config', 'engine.container'],
    $reader->allIds(),
)) === 5);

echo "=== موتور File (#۶) ===\n";
$file = new \Tavaan\Io\File\File();
$file->register();
$file->boot();
check('File state=booted', $file->state() === 'booted');
check('File layer=1', $file->layer() === 1);
check('File group=io', $file->group() === 'io');
check('File phase=50', $file->bootstrapPhase() === 50);

$tmpFile = sys_get_temp_dir() . '/tavaan_smoke_' . bin2hex(random_bytes(4)) . '.txt';
$file->write($tmpFile, 'محتوای آزمون');
check('write + read برابر', $file->read($tmpFile) === 'محتوای آزمون');
check('exists=true', $file->exists($tmpFile) === true);
check('size>0', $file->size($tmpFile) > 0);
$file->delete($tmpFile);
check('delete → exists=false', $file->exists($tmpFile) === false);

$threwFile = false;
try {
    $file->read('/nonexistent/path/' . bin2hex(random_bytes(4)) . '.txt');
} catch (\Tavaan\Exception\Io\FileNotFoundException $e) {
    $threwFile = true;
}
check('read missing → FileNotFoundException', $threwFile);
check('FileNotFoundException code=9001', (new \Tavaan\Exception\Io\FileNotFoundException('x'))->getCode() === 9001);

echo "=== موتور Stream (#۷) ===\n";
$stream = new \Tavaan\Io\Stream\Stream();
$stream->register();
$stream->boot();
check('Stream state=booted', $stream->state() === 'booted');
check('Stream phase=55', $stream->bootstrapPhase() === 55);

$tmpStream = sys_get_temp_dir() . '/tavaan_stream_' . bin2hex(random_bytes(4)) . '.txt';
$w = $stream->open($tmpStream, 'wb');
check('open(wb) → StreamHandle', $w instanceof \Tavaan\Io\Stream\StreamHandle);
check('write برمی‌گرداند تعداد بایت', $w->write('خط اول' . "\n" . 'خط دوم') > 0);
$w->close();

$r = $stream->open($tmpStream, 'rb');
$content = $r->read(1024);
check('read محتوای نوشته‌شده', str_contains($content, 'خط اول') && str_contains($content, 'خط دوم'));
$r->close();
@unlink($tmpStream);

$threwStream = false;
try {
    $stream->open('/nonexistent/' . bin2hex(random_bytes(4)) . '.txt', 'rb');
} catch (\Tavaan\Exception\Io\FileNotFoundException $e) {
    $threwStream = true;
}
check('open missing → FileNotFoundException', $threwStream);

echo "=== موتور Logger (#۳۳، observability) ===\n";
$logPath = sys_get_temp_dir() . '/tavaan_log_' . bin2hex(random_bytes(4)) . '.log';
$logger = new \Tavaan\Observability\Logger\Logger($logPath, \Tavaan\Observability\Logger\LoggerContract::LEVEL_INFO);
$logger->register();
$logger->boot();
check('Logger state=booted', $logger->state() === 'booted');
check('Logger layer=1', $logger->layer() === 1);
check('Logger group=observability', $logger->group() === 'observability');
check('Logger phase=450', $logger->bootstrapPhase() === 450);
check('Logger swappable manifest معتبر', $checker->isValid($reader->readById('engine.logger'), $reader) === true);

$logger->debug('این باید فیلتر شود', ['user' => 'debug-user']);
$logger->info('کاربر وارد شد', ['user' => 'امین']);
$logger->error('خطای آزمون {user}', ['user' => 'سارا']);
$logContent = @file_get_contents($logPath);
check('info در لاگ ثبت شد', str_contains($logContent, 'کاربر وارد شد'));
check('error با جایگزینی زمینه', str_contains($logContent, 'خطای آزمون سارا'));
check('debug فیلتر شد (minLevel=info)', !str_contains($logContent, 'فیلتر شود'));
@unlink($logPath);

echo "=== موتور EventBus (#۷۱، event) ===\n";
$bus = new \Tavaan\Event\EventBus\EventBus();
$bus->register();
$bus->boot();
check('EventBus state=booted', $bus->state() === 'booted');
check('EventBus layer=2', $bus->layer() === 2);
check('EventBus group=event', $bus->group() === 'event');
check('EventBus phase=710', $bus->bootstrapPhase() === 710);
check('EventBus acceptsDependency(1)=true', $bus->acceptsDependency(1) === true);
check('EventBus acceptsDependency(2)=false', $bus->acceptsDependency(2) === false);

$callCount = 0;
$received = '';
$bus->subscribe('user.created', function (mixed $payload) use (&$callCount, &$received): void {
    $callCount++;
    $received .= (string) $payload;
});
$bus->subscribe('user.created', function (mixed $payload) use (&$callCount): void {
    $callCount++;
});
check('subscribe → ۲ شنونده', count($bus->listeners('user.created')) === 2);
$bus->dispatch('user.created', 'امین');
check('dispatch هر دو شنونده فراخوانی شد', $callCount === 2);
check('payload به شنونده رسید', $received === 'امین');
$bus->dispatch('unknown.event');
check('dispatch رویداد ناشناخته بی‌خطا', true);

echo "=== موتور Cache (#۶۲، swappable، ۳ درایور) ===\n";
$cacheMan = $reader->readById('engine.cache');
check('Cache swappable manifest معتبر', $checker->isValid($cacheMan, $reader) === true);
check('Cache min_implementations=3', $cacheMan->minImplementations === 3);
check('Cache layer=2 (از مانیفست)', $cacheMan->layer === 2);

// درایور Memory
$mem = new \Tavaan\Cache\Cache\Cache(new \Tavaan\Cache\Driver\MemoryDriver());
$mem->register();
$mem->boot();
check('Cache+Memory state=booted', $mem->state() === 'booted');
check('Cache+Memory driver=memory', $mem->driver()->name() === 'memory');
$mem->set('k1', 'v1');
check('Memory set/get', $mem->get('k1') === 'v1');
check('Memory has', $mem->has('k1') === true);
$mem->delete('k1');
check('Memory delete → has=false', $mem->has('k1') === false);
$mem->set('expire', 'x', 1);
check('Memory TTL پیش از انقضا has=true', $mem->has('expire') === true);
sleep(1);
check('Memory TTL پس از انقضا has=false', $mem->has('expire') === false);
$mem->clear();
check('Memory clear', $mem->has('k1') === false);

// درایور File
$cacheDir = sys_get_temp_dir() . '/tavaan_cache_' . bin2hex(random_bytes(4));
$fileCache = new \Tavaan\Cache\Cache\Cache(new \Tavaan\Cache\Driver\FileDriver($cacheDir));
$fileCache->register();
$fileCache->boot();
check('Cache+File driver=file', $fileCache->driver()->name() === 'file');
$fileCache->set('user', ['name' => 'امین', 'id' => 42]);
check('File set/get (array)', $fileCache->get('user')['name'] === 'امین');
check('File has', $fileCache->has('user') === true);
$fileCache->delete('user');
check('File delete → has=false', $fileCache->has('user') === false);
$fileCache->clear();

// درایور APCu (مشروط به دسترس بودن)
if (\Tavaan\Cache\Driver\APCuDriver::isAvailable()) {
    $apcuCache = new \Tavaan\Cache\Cache\Cache(new \Tavaan\Cache\Driver\APCuDriver());
    $apcuCache->register();
    $apcuCache->boot();
    check('Cache+APCu driver=apcu', $apcuCache->driver()->name() === 'apcu');
    $apcuCache->set('ak', 'av', 10);
    check('APCu set/get', $apcuCache->get('ak') === 'av');
    check('APCu has', $apcuCache->has('ak') === true);
    $apcuCache->delete('ak');
    check('APCu delete → has=false', $apcuCache->has('ak') === false);
} else {
    echo "    (APCu غیرفعال؛ با -d apc.enable_cli=1 فعال شود)\n";
}

echo "=== موتور Clock (#۱۱۹، utility) ===\n";
$clock = new \Tavaan\Utility\Clock\Clock();
$clock->register();
$clock->boot();
check('Clock state=booted', $clock->state() === 'booted');
check('Clock layer=0', $clock->layer() === 0);
check('Clock group=utility', $clock->group() === 'utility');
check('Clock phase=185', $clock->bootstrapPhase() === 185);
check('Clock acceptsDependency=false (لایه ۰)', $clock->acceptsDependency(0) === false);
check('Clock now() instanceof DateTimeImmutable', $clock->now() instanceof \DateTimeImmutable);
$ts = $clock->timestamp();
check('Clock timestamp() نزدیک به time()', abs($ts - time()) <= 2);

$fixedClock = new \Tavaan\Utility\Clock\Clock(1735689600);
check('Clock ثابت timestamp=1735689600', $fixedClock->timestamp() === 1735689600);
check('Clock ثابت now()->getTimestamp همان', $fixedClock->now()->getTimestamp() === 1735689600);

echo "=== موتور PersianDate (#۷۷، persian-first) ===\n";
$pd = new \Tavaan\Persian\PersianDate\PersianDate(new \Tavaan\Utility\Clock\Clock());
$pd->register();
$pd->boot();
check('PersianDate state=booted', $pd->state() === 'booted');
check('PersianDate layer=1', $pd->layer() === 1);
check('PersianDate group=persian-first', $pd->group() === 'persian-first');
check('PersianDate phase=800', $pd->bootstrapPhase() === 800);
check('toJalali(2024,3,20)=[1403,1,1] نوروز ۱۴۰۳', $pd->toJalali(2024, 3, 20) === [1403, 1, 1]);
check('toJalali(2025,3,21)=[1404,1,1] نوروز ۱۴۰۴', $pd->toJalali(2025, 3, 21) === [1404, 1, 1]);
check('toGregorian(1403,1,1)=[2024,3,20]', $pd->toGregorian(1403, 1, 1) === [2024, 3, 20]);
check('toGregorian(1404,1,1)=[2025,3,21]', $pd->toGregorian(1404, 1, 1) === [2025, 3, 21]);
$rt = true;
foreach ([[2024, 2, 29], [2024, 3, 20], [2025, 12, 5], [2023, 9, 1], [2000, 1, 1], [2026, 3, 21], [2021, 7, 15]] as $d) {
    [$jy, $jm, $jd] = $pd->toJalali($d[0], $d[1], $d[2]);
    [$gy, $gm, $gd] = $pd->toGregorian($jy, $jm, $jd);
    if ([$gy, $gm, $gd] !== $d) { $rt = false; break; }
}
check('round-trip میلادی↔جلالی (۷ تاریخ شامل کبیسه)', $rt);
check("format('Y/m/d')=1403/01/01", $pd->format('Y/m/d', 1710936000) === '1403/01/01');
check("format('j F Y')=1 فروردین 1403", $pd->format('j F Y', 1710936000) === '1 فروردین 1403');
$threwPD = false;
try {
    $pd->toJalali(2024, 13, 1);
} catch (\Tavaan\Exception\PersianFirst\PersianDateException $e) {
    $threwPD = true;
}
check('toJalali ماه نامعتبر → PersianDateException', $threwPD);
check('PersianDateException code=10001', (new \Tavaan\Exception\PersianFirst\PersianDateException('month', '13'))->getCode() === 10001);

echo "=== موتور Persian Number (#۷۸، persian-first) ===\n";
$pn = new \Tavaan\Persian\PersianNumber\PersianNumber();
$pn->register();
$pn->boot();
check('PersianNumber state=booted', $pn->state() === 'booted');
check('PersianNumber layer=0', $pn->layer() === 0);
check('PersianNumber group=persian-first', $pn->group() === 'persian-first');
check('PersianNumber phase=810', $pn->bootstrapPhase() === 810);
check('toPersianDigits("123")=۱۲۳', $pn->toPersianDigits('123') === '۱۲۳');
check('toEnglishDigits("۱۲۳")=123', $pn->toEnglishDigits('۱۲۳') === '123');
check('toEnglishDigits ارقام عربی ٤٥٦=456', $pn->toEnglishDigits('٤٥٦') === '456');
check('toPersianDigits ارقام عربی ٤٥=۴۵', $pn->toPersianDigits('٤٥') === '۴۵');
check('round-trip ارقام 9876543210', $pn->toEnglishDigits($pn->toPersianDigits('9876543210')) === '9876543210');
check('format(1234567,0)=۱٬۲۳۴٬۵۶۷', $pn->format(1234567, 0) === '۱٬۲۳۴٬۵۶۷');
check('format(0,0)=۰', $pn->format(0, 0) === '۰');
check('parseInt("۱۲۳۴۵")=12345', $pn->parseInt('۱۲۳۴۵') === 12345);
$threwPN = false;
try {
    $pn->parseInt('abc');
} catch (\Tavaan\Exception\PersianFirst\PersianNumberException $e) {
    $threwPN = true;
}
check('parseInt بی‌رقم → PersianNumberException', $threwPN);
check('PersianNumberException code=10002', (new \Tavaan\Exception\PersianFirst\PersianNumberException('input', 'x'))->getCode() === 10002);

echo "=== موتور Persian Validation (#۸۰، persian-first) ===\n";
$pv = new \Tavaan\Persian\PersianValidation\PersianValidation($pn);
$pv->register();
$pv->boot();
check('PersianValidation state=booted', $pv->state() === 'booted');
check('PersianValidation layer=1', $pv->layer() === 1);
check('PersianValidation group=persian-first', $pv->group() === 'persian-first');
check('PersianValidation phase=830', $pv->bootstrapPhase() === 830);
check('PersianValidation acceptsDependency(0)=true', $pv->acceptsDependency(0) === true);
// کد ملی (1234567891 = body 123456789 + checksum 1)
check('nationalCode("1234567891") معتبر', $pv->nationalCode('1234567891') === true);
check('nationalCode("1234567890") نامعتبر (checksum نادرست)', $pv->nationalCode('1234567890') === false);
check('nationalCode("0000000000") نامعتبر (یکسان)', $pv->nationalCode('0000000000') === false);
check('nationalCode فارسی معتبر', $pv->nationalCode($pn->toPersianDigits('1234567891')) === true);
// شبا (IRIBAN mod-97)
check('iban("IR490000000000000000000000") معتبر', $pv->iban('IR490000000000000000000000') === true);
check('iban("IR000000000000000000000000") نامعتبر', $pv->iban('IR000000000000000000000000') === false);
check('iban با فاصله/خط‌تیره معتبر', $pv->iban('IR49 0000-0000 0000 0000 0000 00') === true);
// کارت بانکی (Luhn)
check('cardNumber("4111111111111111") معتبر (Luhn)', $pv->cardNumber('4111111111111111') === true);
check('cardNumber("4111111111111112") نامعتبر', $pv->cardNumber('4111111111111112') === false);
check('cardNumber ۱۵ رقمی نامعتبر', $pv->cardNumber('411111111111111') === false);
// کد پستی
check('postalCode("1234567890") معتبر', $pv->postalCode('1234567890') === true);
check('postalCode("1111111111") نامعتبر (یکسان)', $pv->postalCode('1111111111') === false);
check('postalCode("12345") نامعتبر (کوتاه)', $pv->postalCode('12345') === false);
// موبایل
check('mobile("09123456789") معتبر', $pv->mobile('09123456789') === true);
check('mobile("+989123456789") معتبر', $pv->mobile('+989123456789') === true);
check('mobile("0912345678") نامعتبر (کوتاه)', $pv->mobile('0912345678') === false);

echo "=== موتور Test Runner (#۸۵، testing) — خود-ارجاعی ===\n";
$tr = new \Tavaan\Testing\TestRunner\TestRunner();
$tr->register();
$tr->boot();
check('TestRunner state=booted', $tr->state() === 'booted');
check('TestRunner layer=1', $tr->layer() === 1);
check('TestRunner group=testing', $tr->group() === 'testing');
check('TestRunner phase=1000', $tr->bootstrapPhase() === 1000);
check('TestRunner غیرحیاتی (isVitalInSurvival=false)', $tr->isVitalInSurvival() === false);
// خود-ارجاعی: TestRunner با ادعاهای خودش تست می‌کند
$tr->addTest('جمع-ساده', function () use ($tr) { $tr->assertEquals(4, 2 + 2); });
$tr->addTest('شرط-درست', function () use ($tr) { $tr->assertTrue(1 + 1 === 2); });
$tr->addTest('شکست-عمدی', function () use ($tr) { $tr->assertEquals(1, 2, 'برای سنجش مهار شکست'); });
$tr->addTest('استثنای-خارج-از-ادعا', function () { throw new \RuntimeException('خطای ناخواسته'); });
$r = $tr->run();
check('TestRunner run pass=2', $r['pass'] === 2);
check('TestRunner run fail=2', $r['fail'] === 2);
check('TestRunner شکست‌ها ثبت شد (۲ مورد)', count($r['failures']) === 2);
check('TestRunner شکست ادعا مهار شد', str_contains($r['failures'][0] . $r['failures'][1], 'شکست-عمدی'));
check('TestRunner استثنای خارج از ادعا مهار شد', str_contains($r['failures'][0] . $r['failures'][1], 'استثنای-خارج-از-ادعا'));
check('AssertionFailedException code=11001', (new \Tavaan\Exception\Testing\AssertionFailedException('assertTrue', 'x'))->getCode() === 11001);

echo "=== موتور Persian String (#۷۹، persian-first) ===\n";
$ps = new \Tavaan\Persian\PersianString\PersianString();
$ps->register();
$ps->boot();
check('PersianString state=booted', $ps->state() === 'booted');
check('PersianString layer=0', $ps->layer() === 0);
check('PersianString group=persian-first', $ps->group() === 'persian-first');
check('PersianString phase=820', $ps->bootstrapPhase() === 820);
check('normalize(كيك)=کیک (عربی→فارسی)', $ps->normalize('كيك') === 'کیک');
check('normalize ي→ی', $ps->normalize('ي') === 'ی');
check('normalize ك→ک', $ps->normalize('ك') === 'ک');
check('normalize حذف کشیده (خـانه→خانه)', $ps->normalize('خـانه') === 'خانه');
check('fixHalfSpace(خانه ها)=خانه‌ها (ZWNJ)', $ps->fixHalfSpace('خانه ها') === "خانه\u{200C}ها");
check('fixHalfSpace(کتاب های) دارد ZWNJ', str_contains($ps->fixHalfSpace('کتاب های'), "\u{200C}"));
check('cleanSpaces فشرده‌سازی', $ps->cleanSpaces('  سلام   دنیا  ') === 'سلام دنیا');

echo "=== موتور Static Analyzer (#۸۹، code-quality) — اولین لایه-۲ ===\n";
$sa = new \Tavaan\CodeQuality\StaticAnalyzer\StaticAnalyzer();
$sa->register();
$sa->boot();
check('StaticAnalyzer state=booted', $sa->state() === 'booted');
check('StaticAnalyzer layer=2', $sa->layer() === 2);
check('StaticAnalyzer group=code-quality', $sa->group() === 'code-quality');
check('StaticAnalyzer phase=1040', $sa->bootstrapPhase() === 1040);
check('StaticAnalyzer غیرحیاتی', $sa->isVitalInSurvival() === false);
check('StaticAnalyzer acceptsDependency(0)', $sa->acceptsDependency(0) === true);
check('StaticAnalyzer acceptsDependency(1)', $sa->acceptsDependency(1) === true);
$clean = "<?php declare(strict_types=1); \$x = 1 + 2; return \$x;";
check('analyze کد تمیز → ۰ نقض', $sa->analyze($clean)->count() === 0);
check('analyze eval → no-eval', $sa->analyze("<?php declare(strict_types=1); eval(\$c);")->rules()[0] === 'no-eval');
check('analyze die → no-exit', $sa->analyze("<?php declare(strict_types=1); die(1);")->rules()[0] === 'no-exit');
check('analyze var_dump → no-debug-func', $sa->analyze("<?php declare(strict_types=1); var_dump(\$x);")->rules()[0] === 'no-debug-func');
check('analyze @ → no-suppression', $sa->analyze("<?php declare(strict_types=1); \$f = @file(\$x);")->rules()[0] === 'no-suppression');
check('analyze بدون strict_types → strict-types', $sa->analyze("<?php \$x = 1;")->rules()[0] === 'strict-types');
check('analyze نظر TODO → no-todo', $sa->analyze("<?php declare(strict_types=1); // TODO: fix\neval(\$c);")->count() === 2);
$threwSA = false;
try {
    $sa->analyze('plain text no php');
} catch (\Tavaan\Exception\CodeQuality\StaticAnalyzerException $e) {
    $threwSA = true;
}
check('analyze ورودی غیر-PHP → StaticAnalyzerException', $threwSA);
check('StaticAnalyzerException code=12001', (new \Tavaan\Exception\CodeQuality\StaticAnalyzerException('input', 'x'))->getCode() === 12001);

echo "=== موتور Mock (#۸۷، testing) — spy/stub ===\n";
$mk = new \Tavaan\Testing\Mock\Mock();
$mk->register();
$mk->boot();
check('Mock state=booted', $mk->state() === 'booted');
check('Mock layer=1', $mk->layer() === 1);
check('Mock group=testing', $mk->group() === 'testing');
check('Mock phase=1020', $mk->bootstrapPhase() === 1020);
check('Mock غیرحیاتی', $mk->isVitalInSurvival() === false);
// stub مقدار ثابت
$d = $mk->createDouble();
$d->stub('fetch', 42);
check('stub بازگرداندن مقدار', $d->fetch() === 42);
check('فراخوانی ثبت شد (wasCalled)', $d->wasCalled('fetch') === true);
check('callCount=1', $d->callCount('fetch') === 1);
// stub callable با آرگومان
$d2 = $mk->createDouble();
$d2->stubCallable('add', fn(int $a, int $b): int => $a + $b);
check('stubCallable با آرگومان', $d2->add(3, 4) === 7);
check('args ثبت شد', $d2->calls('add')[0] === [3, 4]);
// حالت loose: متد بدون stub → null
$d3 = $mk->createDouble();
check('loose بدون stub → null', $d3->unknown() === null);
// حالت strict: متد بدون stub → MockException
$d4 = $mk->createDouble(true);
$d4->stub('known', 'ok');
check('strict با stub → ok', $d4->known() === 'ok');
$threwMock = false;
try {
    $d4->unknown();
} catch (\Tavaan\Exception\Testing\MockException $e) {
    $threwMock = true;
}
check('strict بدون stub → MockException', $threwMock);
check('MockException code=11002', (new \Tavaan\Exception\Testing\MockException('unknown', 'بدون stub'))->getCode() === 11002);

echo "=== موتور Fixture (#۸۸، testing) — تکمیل سهرگانهٔ آزمون ===\n";
$fx = new \Tavaan\Testing\Fixture\Fixture();
$fx->register();
$fx->boot();
check('Fixture state=booted', $fx->state() === 'booted');
check('Fixture layer=1', $fx->layer() === 1);
check('Fixture group=testing', $fx->group() === 'testing');
check('Fixture phase=1030', $fx->bootstrapPhase() === 1030);
check('Fixture غیرحیاتی', $fx->isVitalInSurvival() === false);
// ثبت + فعال‌سازی + teardown
$torn = null;
$fx->registerFixture('user', fn() => ['id' => 7, 'name' => 'امین'], function ($d) use (&$torn) { $torn = $d; });
check('has(user)=true', $fx->has('user') === true);
check('has(missing)=false', $fx->has('missing') === false);
check('activate → داده', $fx->activate('user') === ['id' => 7, 'name' => 'امین']);
check('data بازخوانی', $fx->data('user')['id'] === 7);
// double-activate → استثنا
$threwFx = false;
try {
    $fx->activate('user');
} catch (\Tavaan\Exception\Testing\FixtureException $e) {
    $threwFx = true;
}
check('activate ازقبل فعال → FixtureException', $threwFx);
// activate نام ناشناخته → استثنا
$threwFx2 = false;
try {
    $fx->activate('ghost');
} catch (\Tavaan\Exception\Testing\FixtureException $e) {
    $threwFx2 = true;
}
check('activate نام ناشناخته → FixtureException', $threwFx2);
// data روی فیچر فعال‌نشده → استثنا
$fx->registerFixture('lazy', fn() => 1);
$threwFx3 = false;
try {
    $fx->data('lazy');
} catch (\Tavaan\Exception\Testing\FixtureException $e) {
    $threwFx3 = true;
}
check('data روی غیرفعال → FixtureException', $threwFx3);
// cleanup اجرای teardown + idempotent
$fx->cleanup('user');
check('cleanup اجرای teardown با داده', $torn === ['id' => 7, 'name' => 'امین']);
$fx->cleanup('user'); // idempotent، بدون استثنا
// cleanupAll با ترتیب معکوس
$log = [];
$fx->registerFixture('a', fn() => 'A', function ($d) use (&$log) { $log[] = "teardown-$d"; });
$fx->registerFixture('b', fn() => 'B', function ($d) use (&$log) { $log[] = "teardown-$d"; });
$fx->activate('a');
$fx->activate('b');
$fx->cleanupAll();
check('cleanupAll ترتیب معکوس (B سپس A)', $log === ['teardown-B', 'teardown-A']);
check('FixtureException code=11003', (new \Tavaan\Exception\Testing\FixtureException('x', 'r'))->getCode() === 11003);

echo "=== موتور Persian Address (#۸۴، persian-first، حیاتی) ===\n";
$pa = new \Tavaan\PersianFirst\PersianAddress\PersianAddress();
$pa->register();
$pa->boot();
check('PersianAddress state=booted', $pa->state() === 'booted');
check('PersianAddress layer=1', $pa->layer() === 1);
check('PersianAddress group=persian-first', $pa->group() === 'persian-first');
check('PersianAddress phase=870', $pa->bootstrapPhase() === 870);
check('PersianAddress حیاتی', $pa->isVitalInSurvival() === true);
check('provinceCount=۳۱', $pa->provinceCount() === 31);
check('provinces شامل تهران', in_array('تهران', $pa->provinces(), true));
check('provinces شامل البرز', in_array('البرز', $pa->provinces(), true));
check('isValidProvince(تهران)', $pa->isValidProvince('تهران') === true);
check('isValidProvince(غلط)', $pa->isValidProvince('غلط') === false);
check('isValidProvince(يزد عربی→یزد)', $pa->isValidProvince('يزد') === true);
check('isValidCity(تهران, ورامین)', $pa->isValidCity('تهران', 'ورامین') === true);
check('isValidCity(تهران, شیراز) false', $pa->isValidCity('تهران', 'شیراز') === false);
check('isValidCity(غلط, x) false', $pa->isValidCity('غلط', 'x') === false);
check('cities(خراسان رضوی)[0]=مشهد', $pa->cities('خراسان رضوی')[0] === 'مشهد');
$threwPa = false;
try {
    $pa->cities('غلط');
} catch (\Tavaan\Exception\PersianFirst\PersianAddressException $e) {
    $threwPa = true;
}
check('cities(غلط) → PersianAddressException', $threwPa);
check('normalizeAddress ي/ك عربی', $pa->normalizeAddress('كيتب') === 'کیتب');
$norm = $pa->normalizeAddress('كیاه خانه ها');
check('normalizeAddress خانه ها → خانه‌ها (ZWNJ)', $norm === "کیاه خانه\u{200C}ها");
check('normalizeAddress فشرده‌سازی فاصله', $pa->normalizeAddress('  سلام   دنیا  ') === 'سلام دنیا');
check('extractPostalCode (ascii)', $pa->extractPostalCode('کد 1234567890 است') === '1234567890');
check('extractPostalCode (فارسی)', $pa->extractPostalCode('کد ۱۲۳۴۵۶۷۸۹۰ است') === '1234567890');
check('extractPostalCode (none) → null', $pa->extractPostalCode('بدون کد') === null);
check('PersianAddressException code=10003', (new \Tavaan\Exception\PersianFirst\PersianAddressException('province', 'x'))->getCode() === 10003);

echo "=== موتور Code Style (#۹۰، code-quality) — تکمیل جفت کیفیت ===\n";
$cs = new \Tavaan\CodeQuality\CodeStyle\CodeStyle();
$cs->register();
$cs->boot();
check('CodeStyle state=booted', $cs->state() === 'booted');
check('CodeStyle layer=2', $cs->layer() === 2);
check('CodeStyle group=code-quality', $cs->group() === 'code-quality');
check('CodeStyle phase=1050', $cs->bootstrapPhase() === 1050);
check('CodeStyle غیرحیاتی', $cs->isVitalInSurvival() === false);
$clean = "<?php\ndeclare(strict_types=1);\n\$x = 1;\n";
check('analyze کد تمیز → ۰ نقض', $cs->analyze($clean)->count() === 0);
$long = "<?php\n" . str_repeat('a', 130) . "\n";
check('analyze خط بلند → long-line', $cs->analyze($long)->rules()[0] === 'long-line');
check('analyze فاصلهٔ ته‌خطی → trailing-whitespace', $cs->analyze("abc \n")->rules()[0] === 'trailing-whitespace');
check('analyze CRLF → crlf', $cs->analyze("abc\r\n")->rules()[0] === 'crlf');
check('analyze بدون خط‌آخر → no-final-newline', $cs->analyze("<?php\n\$x=1;")->rules()[0] === 'no-final-newline');
check('analyze تورفتگی تب → tab-indent', $cs->analyze("\t\$x = 1;\n")->rules()[0] === 'tab-indent');
// اصلاح خودکار
$messy = "<?php\r\n\t\$x = 1; \r\n";
$fixed = $cs->fix($messy);
check('fix → بازتحلیل ۰ نقض', $cs->analyze($fixed)->count() === 0);
check('fix خط‌آخر اضافه شد', str_ends_with($fixed, "\n") === true);
check('fix CRLF حذف شد', str_contains($fixed, "\r") === false);
check('fix تب→فاصله', str_contains($fixed, "\t") === false);
// ورودی خالی → استثنا
$threwCs = false;
try {
    $cs->analyze('');
} catch (\Tavaan\Exception\CodeQuality\CodeStyleException $e) {
    $threwCs = true;
}
check('analyze ورودی خالی → CodeStyleException', $threwCs);
check('CodeStyleException code=12002', (new \Tavaan\Exception\CodeQuality\CodeStyleException('input', 'x'))->getCode() === 12002);

echo "=== موتور Request (#۳۸، presentation، حیاتی، لایه-۱) ===\n";
$rq = new \Tavaan\Presentation\Request\Request();
$rq->register();
$rq->boot();
check('Request state=booted', $rq->state() === 'booted');
check('Request layer=1', $rq->layer() === 1);
check('Request group=presentation', $rq->group() === 'presentation');
check('Request phase=500', $rq->bootstrapPhase() === 500);
check('Request حیاتی', $rq->isVitalInSurvival() === true);
$req = $rq->create('get', '/users/42?id=7&name=ali', ['id' => 7, 'name' => 'ali'], ['X-Test' => 'v']);
check('create method نرمال‌سازی بزرگ', $req->method === 'GET');
check('create path استخراج (بدون query)', $req->path() === '/users/42');
check('query(id)', $req->query('id') === 7);
check('query(missing) پیش‌فرض', $req->query('missing', 'D') === 'D');
check('header حساس به حروف نیست', $req->header('x-test') === 'v');
check('header missing پیش‌فرض', $req->header('nope', 'X') === 'X');
$g = $rq->fromGlobals();
check('fromGlobals fallback (GET /)', $g->method === 'GET' && $g->path() === '/');
$threwRq = false;
try {
    $rq->create('', '/x');
} catch (\Tavaan\Exception\Presentation\RequestException $e) {
    $threwRq = true;
}
check('create متد خالی → RequestException', $threwRq);
check('RequestException code=13001', (new \Tavaan\Exception\Presentation\RequestException('m', 'x'))->getCode() === 13001);

echo "=== موتور Router (#۴۱، presentation، حیاتی، اولین depends_on واقعی) ===\n";
$rt = new \Tavaan\Presentation\Router\Router();
$rt->register();
$rt->boot();
check('Router state=booted', $rt->state() === 'booted');
check('Router layer=2', $rt->layer() === 2);
check('Router group=presentation', $rt->group() === 'presentation');
check('Router phase=530', $rt->bootstrapPhase() === 530);
check('Router حیاتی', $rt->isVitalInSurvival() === true);
check('Router acceptsDependency(1) — Request لایه-۱', $rt->acceptsDependency(1) === true);
// زنجیرهٔ واقعی Request → Router
$rt->addRoute('GET', '/users/{id}', 'show_user');
$rt->addRoute('POST', '/users', 'create_user');
$rt->prefix('/admin', function (\Tavaan\Presentation\Router\Router $r): void {
    $r->addRoute('GET', '/dashboard', 'admin_dash');
});
$m = $rt->dispatch($rq->create('GET', '/users/42?id=x'));
check('dispatch مچ پارامتریک', $m->matched === true && $m->handler === 'show_user' && $m->params['id'] === '42');
check('dispatch method/path', $m->method === 'GET' && $m->path === '/users/42');
$m2 = $rt->dispatch($rq->create('POST', '/users'));
check('dispatch POST مچ', $m2->matched === true && $m2->handler === 'create_user');
$m3 = $rt->dispatch($rq->create('GET', '/admin/dashboard'));
check('dispatch گروه‌بندی (/admin پیشوند)', $m3->matched === true && $m3->handler === 'admin_dash');
$m4 = $rt->dispatch($rq->create('GET', '/nope'));
check('dispatch بدون مچ', $m4->matched === false);
$m5 = $rt->dispatch($rq->create('DELETE', '/users/42'));
check('dispatch ناهماهنگی متد', $m5->matched === false);
$threwRt = false;
try {
    $rt->addRoute('GET', '  ', 'x');
} catch (\Tavaan\Exception\Presentation\RouteException $e) {
    $threwRt = true;
}
check('addRoute الگوی خالی → RouteException', $threwRt);
check('RouteException code=13002', (new \Tavaan\Exception\Presentation\RouteException('r', 'x'))->getCode() === 13002);

echo "\n=== خلاصه: {$pass} پاسخ، {$fail} شکست ===\n";
if ($fail > 0) {
    echo "شکست‌ها: " . implode('، ', $failures) . "\n";
}
exit($fail > 0 ? 1 : 0);
