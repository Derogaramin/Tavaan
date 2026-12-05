#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""framework_check.py — دروازهٔ استاتیک بومی فریمورک Tavaan.

این ابزار، راستی‌آزمایی استاتیک کد PHP 8.4 را **بدون نیاز به زمان‌اجرای PHP**
انجام می‌دهد (ساندباکس/محیط‌های بدون PHP). این دروازه، مکمل (نه جایگزین) دروازهٔ
کامل CI مستند (تحلیل‌گر استاتیک → سبک کد → نگهبان منسوکی → اجرای تست → تست امنیت)
است که با موتورهای بومی #۸۹-#۹۱ پیاده‌سازی می‌شود.

بررسی‌ها:
  1. هر فایل PHP با declare(strict_types=1) آغاز شود.
  2. بازشدن با <?php (بدون short tag).
  3. همخوانی PSR-4: فضای‌نام + نام کلاس ↔ مسیر فایل.
  4. تراز کرلی/پرانتز (تقریبی، نادیده‌گرفتن رشته/کامنت).
  5. بدون وابستگی بیرونی: هیچ use از فضای‌نام فروشنده.
  6. مانیفست: هر engines/**/manifest.json معتبر با فیلدهای الزامی.

خروجی: شمارش خطاها در هر بخش + RESULT: PASS|FAIL.
"""
import os, re, sys, json

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SRC = os.path.join(ROOT, "src")
ENGINES = os.path.join(ROOT, "engines")

# فضاهای‌نام فروشندهٔ ممنوع (وابستگی بیرونی)
VENDOR_DENY = re.compile(r"^use\s+(Symfony|Doctrine|Monolog|Guzzle|Psr\\Http|Psr\\Log|"
                         r"League|Illuminate|Laravel|Zend|Laminas|Composer|PhpUnit|"
                         r"PHPStan|PhpCsFixer|Carbon|SymfonyComponent)\b")
SHORT_TAG = re.compile(r"<\?(?!php)")
STRICT = re.compile(r"declare\s*\(\s*strict_types\s*=\s*1\s*\)\s*;")
NS = re.compile(r"^\s*namespace\s+([\w\\]+)\s*;", re.M)
CLASS = re.compile(r"^\s*(?:final\s+|abstract\s+|readonly\s+)*"
                   r"(class|interface|enum|trait)\s+(\w+)", re.M)


def strip_comments_strings(code: str) -> str:
    """حذف رشته‌ها و کامنت‌ها در یک پاس برای شمارش تراز.

    رشته‌ها و کامنت‌ها با alternation در یک regex مچ می‌شوند تا یک `/*` درون
    رشته (مثل `'/*.cache'`) به‌عنوان آغاز کامنت چندخطی تفسیر نشود و کد بین آن
    و `*/` بعدی را اشتباه محو نکند. (ADR-011)
    """
    pattern = re.compile(
        r"'(?:\\.|[^'\\])*'"        # single-quoted string
        r'|"(?:\\.|[^"\\])*"'       # double-quoted string
        r'|//[^\n]*'                # line comment //
        r'|#[^\n]*'                 # line comment #
        r'|/\*.*?\*/',              # block comment /* */
        re.S,
    )
    return pattern.sub('', code)


def check_php(path: str, issues: list) -> None:
    t = open(path, encoding="utf-8").read()
    head = "\n".join(t.splitlines()[:5])
    if not STRICT.search(head):
        issues.append(f"{path}: missing declare(strict_types=1) در ۵ خط اول")
    if SHORT_TAG.search(t):
        issues.append(f"{path}: short tag <? یافت شد (ممنوع)")
    # PSR-4: مسیر نسبی به src ← فضای‌نام
    rel = os.path.relpath(path, SRC).replace(os.sep, "/")
    expected_ns = "Tavaan\\" + os.path.dirname(rel).replace("/", "\\")
    expected_cls = os.path.splitext(os.path.basename(rel))[0]
    m = NS.search(t)
    if not m:
        issues.append(f"{path}: بدون اعلان namespace")
    elif m.group(1) != expected_ns:
        issues.append(f"{path}: namespace={m.group(1)} اما انتظار {expected_ns}")
    mc = CLASS.search(t)
    if not mc:
        issues.append(f"{path}: بدون class/interface/enum/trait")
    elif mc.group(2) != expected_cls:
        issues.append(f"{path}: نام {mc.group(2)} اما انتظار {expected_cls}")
    # وابستگی بیرونی
    for line in t.splitlines():
        if VENDOR_DENY.match(line):
            issues.append(f"{path}: وابستگی بیرونی: {line.strip()}")
    # تراز کرلی/پرانتز
    clean = strip_comments_strings(t)
    for op, cl, nm in [("{", "}", "brace"), ("(", ")", "paren")]:
        if clean.count(op) != clean.count(cl):
            issues.append(f"{path}: تراز {nm} ({clean.count(op)}/{clean.count(cl)})")


def check_manifest(path: str, issues: list) -> None:
    try:
        d = json.load(open(path, encoding="utf-8"))
    except Exception as e:
        issues.append(f"{path}: JSON نامعتبر ({e})")
        return
    req = ["id", "name", "contract", "profile", "survival", "version"]
    for k in req:
        if k not in d:
            issues.append(f"{path}: فیلد مانیفست مفقود: {k}")


def main() -> int:
    issues = []
    php_n = 0
    if os.path.isdir(SRC):
        for dp, _, fs in os.walk(SRC):
            for f in fs:
                if f.endswith(".php"):
                    php_n += 1
                    check_php(os.path.join(dp, f), issues)
    man_n = 0
    if os.path.isdir(ENGINES):
        for dp, _, fs in os.walk(ENGINES):
            for f in fs:
                if f == "manifest.json":
                    man_n += 1
                    check_manifest(os.path.join(dp, f), issues)
    print(f"php_files: {php_n}")
    print(f"manifest_files: {man_n}")
    print(f"errors: {len(issues)}")
    for i in issues[:40]:
        print("  -", i)
    result = "PASS" if not issues else "FAIL"
    print(f"RESULT: {result}")
    return 0 if not issues else 1


if __name__ == "__main__":
    sys.exit(main())
