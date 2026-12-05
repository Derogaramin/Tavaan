<?php
declare(strict_types=1);

namespace Tavaan\Engine\Group;

/**
 * قرارداد گروه موضوعی: هر موتور در دقیقاً یک گروه از ۲۳ گروه قرار دارد.
 *
 * گروه، سیاست دسترسی مبتنی بر نقش و خاموش‌سازی امن در حالت بقا را ممکن می‌سازد.
 * چندگروهی ممنوع است.
 */
interface GroupContract
{
    public const VERSION = '0.0.1';

    public const GROUP_KERNEL = 'kernel';
    public const GROUP_IO = 'io';
    public const GROUP_PERSISTENCE = 'persistence';
    public const GROUP_ORM = 'orm';
    public const GROUP_SECURITY = 'security';
    public const GROUP_OBSERVABILITY = 'observability';
    public const GROUP_PRESENTATION = 'presentation';
    public const GROUP_ORCHESTRATION = 'orchestration';
    public const GROUP_UTILITY = 'utility';
    public const GROUP_CACHE = 'cache';
    public const GROUP_QUEUE = 'queue';
    public const GROUP_EVENT = 'event';
    public const GROUP_SERVER = 'server';
    public const GROUP_PERSIAN_FIRST = 'persian-first';
    public const GROUP_VALIDATION = 'validation';
    public const GROUP_TESTING = 'testing';
    public const GROUP_CODE_QUALITY = 'code-quality';
    public const GROUP_DEBUG = 'debug';
    public const GROUP_LOCALIZATION = 'localization';
    public const GROUP_DOMAIN = 'domain';
    public const GROUP_TEMPLATE = 'template';
    public const GROUP_INTEGRATION = 'integration';
    public const GROUP_DEVOPS = 'devops';

    /** گروه موضوعی این موتور (یکی از ثابت‌های GROUP_*). */
    public function group(): string;

    /** آیا این موتور در حالت بقا (survival) حیاتی است. */
    public function isVitalInSurvival(): bool;

    /**
     * گروه‌هایی که با این جزء در تعارض‌اند.
     *
     * @return list<string>
     */
    public function conflictsWith(): array;
}
