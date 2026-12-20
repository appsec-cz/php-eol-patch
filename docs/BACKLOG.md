# Backport backlog for PHP 7.3.33 / 7.4.33

The original inventory dates to 2026-10-21 and used the vanilla PHP 7.3.33
tree. Patch numbers start at `0101` for Tier 1 and `0201` for Tier 2.
The original tables use ☐ for open, ◐ for in progress, and ☑ for shipped.

## Technical analyses

- [Full request-bailout and memory-limit design](CVE-2026-109618-109619-analysis.md)

| Advisory | Patch | Component and issue |
| --- | --- | --- |
| [CVE-2026-109618](CVE-2026-109618-analysis.md) | `0001` | Allocator bailout during request parsing |
| [CVE-2026-109619](CVE-2026-109619-analysis.md) | `0001` | Request-owned state surviving worker reuse |
| [CVE-2023-0662](CVE-2023-0662-analysis.md) | `0002` | Multipart part accounting |
| [CVE-2026-91768](CVE-2026-91768-analysis.md) | `0101` | Exact IPv6 FastCGI allowlist matching |
| [CVE-2026-6722](CVE-2026-6722-analysis.md) | `0102` | SOAP decoded reference ownership |
| [CVE-2022-31626](CVE-2022-31626-analysis.md) | `0104` | mysqlnd change-auth response allocation |
| [CVE-2023-3824](CVE-2023-3824-analysis.md) | `0105` | PHAR directory entry bounds |
| [CVE-2022-31625](CVE-2022-31625-analysis.md) | `0106` | PostgreSQL partial parameter cleanup |
| [CVE-2026-126714](CVE-2026-126714-analysis.md) | `0107` | Interrupted writes to files-backed sessions |
| [CVE-2026-129496](CVE-2026-129496-analysis.md) | `0108` | Error-log timestamps outside a request |
| [CVE-2026-129289](CVE-2026-129289-analysis.md) | `0109` | FastCGI request boundary on connection reuse |
| [CVE-2026-115560](CVE-2026-115560-analysis.md) | `0110` | Session serializer consistency across request startup |
| [CVE-2026-129291](CVE-2026-129291-analysis.md) | `0111` | FPM child pipe event lifetime |
| [CVE-2026-129481](CVE-2026-129481-analysis.md) | `0113` | Interrupted module shutdown hardening |
| [CVE-2026-129474](CVE-2026-129474-analysis.md) | `0114` | Argument layout in magic-method backtraces |
| [CVE-2022-31629](CVE-2022-31629-analysis.md) | `0201` | Protected prefixes during cookie key normalization |
| [CVE-2024-2756](CVE-2024-2756-analysis.md) | `0201` | Protected cookie prefixes at insertion |
| [CVE-2024-5458](CVE-2024-5458-analysis.md) | `0202` | IPv6 host validation and URL user information |
| [CVE-2023-0567](CVE-2023-0567-analysis.md) | `0203` | bcrypt salt alphabet validation |
| [CVE-2024-3096](CVE-2024-3096-analysis.md) | `0203` | Binary input to bcrypt hashing |
| [CVE-2024-8929](CVE-2024-8929-analysis.md) | `0204` | mysqlnd result and row decode bounds |
| [CVE-2025-14181](CVE-2025-14181-analysis.md) | `0205` | SOAP HTTP response buffer growth |
| [CVE-2026-91765](CVE-2026-91765-analysis.md) | `0206` | Limits on SOAP XML and reference traversal |
| [CVE-2024-8925](CVE-2024-8925-analysis.md) | `0207` | Multipart boundary capacity |
| [CVE-2026-128090](CVE-2026-128090-analysis.md) | `0208` | PHAR signature policy with a public key |
| [CVE-2026-15353](CVE-2026-15353-analysis.md) | `0209` | SOAP 1.2 array dimension count |
| [CVE-2026-128064](CVE-2026-128064-analysis.md) | `0210` | TLS selection for HTTP and FTP stream wrappers |
| [CVE-2026-129292](CVE-2026-129292-analysis.md) | `0212` | Format-specific encoding of FPM status fields |
| [CVE-2026-6735](CVE-2026-6735-analysis.md) | `0212` | Escaping request data in FPM status output |
| [CVE-2026-129538](CVE-2026-129538-analysis.md) | `0213` | CGI PATH_INFO pointer correction |
| [CVE-2026-103111](CVE-2026-103111-analysis.md) | `0214` | PCRE2 growable JIT stack bounds |
| [CVE-2026-86145](CVE-2026-86145-analysis.md) | `0214` | PCRE2 cached DFA workspace capacity |
| [CVE-2026-89156](CVE-2026-89156-analysis.md) | `0214` | PCRE2 UTF validation after JIT fallback |
| [CVE-2026-89157](CVE-2026-89157-analysis.md) | `0214` | PCRE2 code-unit allocation sizing |
| [CVE-2026-89158](CVE-2026-89158-analysis.md) | `0214` | PCRE2 compiler length accounting |
| [GHSA-43gg-c3xx-7w7g](GHSA-43gg-c3xx-7w7g-analysis.md) | `0214` | PCRE2 legacy arm64 SIMD subject reads |
| [CVE-2026-129506](CVE-2026-129506-analysis.md) | `0215` | SOAP DTD lifetime and element lookups |
| [CVE-2026-17543](CVE-2026-17543-analysis.md) | `0216` | PostgreSQL escaped value literal syntax |
| [CVE-2026-7261](CVE-2026-7261-analysis.md) | `0217` | SOAP session-persisted service object lifetime |
| [CVE-2026-7262](CVE-2026-7262-analysis.md) | `0218` | SOAP Apache Map value-node validation |
| [CVE-2026-91769](CVE-2026-91769-analysis.md) | `0219` | TLS SAN precedence over the Common Name |
| [CVE-2026-91767](CVE-2026-91767-analysis.md) | `0220` | TLS wildcard prefix and suffix bounds |
| [CVE-2026-91766](CVE-2026-91766-analysis.md) | `0221` | HTTP redirect credential scope |
| [CVE-2026-6103](CVE-2026-6103-analysis.md) | `0222` | PHAR TAR entry size and block alignment |
| [CVE-2025-1218](CVE-2025-1218-analysis.md) | `0223` | mysqlnd length fields and packet readers |
| [CVE-2026-7568](CVE-2026-7568-analysis.md) | `0224` | metaphone index width |
| [GH-25094](GH-25094-analysis.md) | `0225` | SOAP document-style lookup with missing request parts |
| [GH-25588](GH-25588-analysis.md) | `0226` | pdo_sqlite bound parameter lifetime |
| [GH-25089](GH-25089-analysis.md) | `0227` | PHAR zip alias length |

## Coverage review (2026-11-22)

The five [2026-11-19 release changelogs](https://www.php.net/ChangeLog-8.php#8.6.0)
name 18 distinct CVEs. For each PHP 7 branch, 11 map to shipped fixes, two
map to related hardening (`0113` and `0114`), and five concern code absent
from those branches. See the [November batch](#november-2026-security-batch)
for the mapping, bundled PCRE2 scope, and known test gaps. The October
[CVE-2026-109618 and CVE-2026-109619 release](https://www.php.net/ChangeLog-8.php#8.2.35)
maps to `0001` in both branches.

The full series, including the nine follow-up patches below, was reapplied
in numeric order to [official source archives](https://www.php.net/releases/)
with verified SHA-256 hashes. All 49 patches for 7.3.33 and all 46 for
7.4.33 applied without fuzz or rejects, including the nine December 2026
backports 0228-0236. Five existing 7.3 patches applied with line offsets.
Each follow-up patch applied at its recorded line numbers.
Both full series built on Rocky Linux 8 arm64 with SOAP, OpenSSL, mysqlnd,
and PostgreSQL support enabled.

Four compatibility PHPTs passed on each build (TLS common-name fallback
without SAN, consecutive TAR entries, HTTP redirect header handling, and
`metaphone()`). Database-backed regressions and the full PHPT suite were
outside this run.

### Follow-up backports for both branches

These fixes appear in the [PHP 8.2.31–8.2.34 changelogs](https://www.php.net/ChangeLog-8.php#8.2.34).
The review found the affected code in both trees after applying the
previous series. The follow-up patches below apply after `0215`.

| Patch (both) | Fix | Upstream release | Affected area |
|---|---|---|---|
| `0216` | [CVE-2026-17543](https://github.com/php/php-src/security/advisories/GHSA-7qpv-r5mr-78m4) | 8.2.33 | SQL injection in the PostgreSQL conversion helpers |
| `0217` | [CVE-2026-7261](https://github.com/php/php-src/security/advisories/GHSA-m33r-qmcv-p97q) | 8.2.31 | SOAP session-persisted object lifetime |
| `0218` | [CVE-2026-7262](https://github.com/php/php-src/security/advisories/GHSA-hmxp-6pc4-f3vv) | 8.2.31 | SOAP Apache Map value validation |
| `0219` | [CVE-2026-91769](https://github.com/php/php-src/security/advisories/GHSA-vvx9-73fr-5jjx) | 8.2.34 | TLS hostname verification after a SAN mismatch |
| `0220` | [CVE-2026-91767](https://github.com/php/php-src/security/advisories/GHSA-xr7j-rvgx-xq5p) | 8.2.34 | OpenSSL wildcard hostname matching |
| `0221` | [CVE-2026-91766](https://github.com/php/php-src/security/advisories/GHSA-fpwc-w8rq-cr92) | 8.2.34 | HTTP stream credentials on cross-origin redirects |
| `0222` | [CVE-2026-6103](https://github.com/php/php-src/security/advisories/GHSA-j3wh-g957-2m85) | 8.2.34 | Phar TAR size parsing |
| `0223` | [CVE-2025-1218](https://github.com/php/php-src/security/advisories/GHSA-r6x9-5r99-36j7) | 8.2.34 | mysqlnd packet bounds checks |
| `0224` | [CVE-2026-7568](https://github.com/php/php-src/security/advisories/GHSA-96wq-48vp-hh57) | 8.2.31 | Signed index in `metaphone()` |

Patch headers record the php-src commits and version-specific EOL
references. The HTTP wrapper retains PHP 7.x redirect handling and
limits credential forwarding to the original origin. The mysqlnd patch
combines the EOL packet bounds changes and follow-up checks with the
existing `0204` row decoding guards.

Other entries in those releases still need a per-branch applicability
review, including CVE-2026-7258, CVE-2026-92842, CVE-2026-7260,
CVE-2026-9672, and CVE-2026-14355. CVE-2026-17545 concerns
[Windows-specific file I/O](https://github.com/php/php-src/security/advisories/GHSA-9f67-6fw4-hpfp).
Earlier release history, external libraries, and other deployment profiles
can have additional gaps.

## Upstream review (2026-11-24)

No php-src advisories were published after the 2026-11-19 releases. Since then,
the PHP-8.2 and PHP-8.3 branches have received no security commits. PR #25605,
which `0215` already includes, is still open.

### Ported fixes without an advisory

These fixes were merged to PHP-8.4 and later without a GHSA. Each one was
reproduced on 7.3.33 and 7.4.33 Windows builds with the full series applied. The
patches apply after `0224` in both branches.

| Patch (both) | Fix | Affected area | Reproduced on 7.x |
|---|---|---|---|
| `0225` | [GH-25094](GH-25094-analysis.md) (`3589066c7c0e`) | SOAP `get_doc_function()`: unauthenticated crash of document-style servers whose operations have two or more parts | access violation on a one-element Body |
| `0226` | [GH-25588](GH-25588-analysis.md) (`066f18f4f56a`) | pdo_sqlite: `SQLITE_STATIC` bindings read after PDO frees them | fetch loop compares against freed, overwritten memory |
| `0227` | [GH-25089](GH-25089-analysis.md) (`61edcf9be7d1`) | PHAR zip alias length from header, not data: heap over-read, info leak via `getAlias()` | 4096-byte read from a 4-byte alias |

### Open candidates (7.x code matches the vulnerable pattern; not ported yet)

- CVE-2025-1735 (GHSA-hrwm-9436-5mv3): ext/pgsql and pdo_pgsql call
  `PQescapeStringConn(..., NULL)` and cannot detect escaping errors. This is
  separate from `0216`.
- HTTP stream wrapper batch from 8.1.32: CVE-2025-1861 (`location[1024]`
  truncation), CVE-2025-1734 (header lines without a colon), CVE-2025-1736
  (`check_has_header` ignores `\r`), CVE-2025-1219 (libxml charset from the
  pre-redirect response), and CVE-2024-11234 (CRLF through `proxy` with
  `request_fulluri`). Port this batch together with CVE-2025-1217 (see below).
- GH-25093: the `Phar::webPhar()` 301 redirect reads past the request URI.
  It affects only applications that use `webPhar` under mod_php or `php -S`.
- GH-25649: the phar handle on an entry removed with `unset()` is
  use-after-free on flush. It needs `phar.readonly=0`.
- GHSA-ch8v-r6jh-4vvr (`FILTER_SANITIZE_ENCODED` uninitialised entry for
  0xFF), GHSA-wg4p-4hqh-c3g9 (`XML_OPTION_SKIP_TAGSTART` over-read),
  GHSA-www2-q4fc-65wf (`dns_get_record()` NUL byte), CVE-2024-9026 (FPM
  log flush marker, 7.4 only), CVE-2025-14178 (`array_merge()` count
  overflow; needs gigabytes of memory), and the `mb_ereg_replace()` `\k<`
  over-read without a closing delimiter (php-src #25024).

### Checked and not applicable to 7.x

- GH-25661 (SOAPAction with an empty Body): this needs SOAPAction-based
  function resolution (`63e0b9ccbfe`). In 7.x, a NULL Body node is possible
  only for document-style functions, which skip the dereference.
- CVE-2025-14180: the 7.x PDO parser checks the quoter's return value.
- GH-25351 (DOM `getElementById()` after removing an ID attribute): this was
  not reproduced with libxml2 2.9.10. An ASAN check is still pending.
- CVE-2024-2408 (Marvin) requires OpenSSL 3.2 implicit rejection; 7.x uses
  OpenSSL 1.1.1.
- CVE-2025-6491 requires a SoapVar name longer than 2 GB.
- GHSA-4w77-75f9-2c8w affects only the built-in CLI server.

## Tier 1 — pre-auth RCE / memory corruption

| # | CVE | Component | Bug | Upstream fix | Status |
|---|---|---|---|---|---|
| 0101 | CVE-2026-91768 | `sapi/fpm` (main/fastcgi.c:1346) | IPv6 `listen.allowed_clients` compared with `memcmp(…, 12)` → ACL bypass | `dcdfcf86fcf7` | ☑ (0101) |
| 0102 | CVE-2026-6722 (GHSA-85c2-q967-79q5) | ext/soap | `soap_add_xml_ref` / `SOAP_GLOBAL(ref_map)` use-after-free → RCE, pre-auth on any SoapServer endpoint | `aee3b3ac9b81` | ☑ (0102) |
| 0103 | CVE-2023-0662 | main/rfc1867.c | unlimited multipart body parts → CPU/disk DoS, pre-auth | `95b33b624c` + `89a20c2ccb` | ☑ (shipped as `0002`) |
| 0104 | CVE-2022-31626 | ext/mysqlnd | heap overflow (off-by-4) on malicious MySQL server auth packet; public exploit exists | `58006537fc5f` | ☑ (0104) |
| 0105 | CVE-2023-3824 | ext/phar | `phar_dir_read()` stack buffer overflow by 2 bytes via `phar://` | `80316123f3e9` | ☑ (0105) |
| 0106 | CVE-2022-31625 | ext/pgsql | `pg_query_params()` UAF on conversion failure (uninitialized params array) | `f724f8e393` | ☑ (0106) |

## Tier 2 — logic bypasses, info leaks, DoS

| # | CVE | Component | Bug | Upstream fix | Status |
|---|---|---|---|---|---|
| 0201 | CVE-2024-2756 + CVE-2022-31629 | main/php_variables.c | variable-name mangling lets attacker forge `__Host-`/`__Secure-` cookies (31629 fix was incomplete) | `c332950a8683` + `093c08af25fb` (apply both) | ☑ (0201) |
| 0202 | CVE-2024-5458 | ext/filter | `FILTER_VALIDATE_URL` accepts IPv6+userinfo URLs; advisory explicitly lists 7.3.27–7.3.33 | `7e0e3cc820c4` | ☑ (0202) |
| 0203 | CVE-2024-3096 + CVE-2023-0567 | ext/standard (crypt) | `password_verify("", "\x00…")` returns true; invalid bcrypt accepted | GHSA-h746-cjrr-wfmr + `7882d12ff2` | ☑ (0203) |
| 0204 | CVE-2024-8929 | ext/mysqlnd | heap over-read in `php_mysqlnd_rset_field_read` leaks previous query data; FPM persistent heap amplifies | GHSA-h35g-vwh6-m678 (`6c0e2eb2f839`) | ☑ (0204) |
| 0205 | CVE-2025-14181 | ext/soap | `php_http.c:1471` int overflow (`http_buf_size + buf_size + 1 < 0`) → heap overflow | `b11bd1d9390b` | ☑ (0205) |
| 0206 | CVE-2026-91765 | ext/soap | `cleanup_xml_node` unbounded recursion → pre-auth SoapServer crash, single request | `3655b79c7bfa` | ☑ (0206) |
| 0207 | CVE-2024-8925 | main/rfc1867.c | `php_ap_memstr` boundary misparsing loses uploaded data | `d65a1e6f9171` (merge after 0001/0002) | ☑ (0207) |

## Tier 3 — open historical candidates

CVE-2026-7258 (ctype input handling),
CVE-2024-11233 (qprint filter OOB), CVE-2026-92842 (convert.* stream filters),
CVE-2022-31630 (imageloadfont OOB), CVE-2022-37454 (SHA3 overflow),
CVE-2023-0568 (virtual cwd off-by-one),
CVE-2025-1220 (fsockopen/dns NUL byte), CVE-2022-31628 (phar gzip quine DoS,
requires regression fix `432bf196d5` as well).

The original PHP 7.3.33 candidates CVE-2022-31630 and CVE-2022-37454
were fixed upstream in [PHP 7.4.33](https://www.php.net/ChangeLog-7.php#7.4.33).

CVE-2026-6735 (FPM status XSS) was closed on 2026-11-19 together with
CVE-2026-129292 by patch `0212` (see below).

## Explicitly out of scope for this server profile

Windows/CGI-only: CVE-2024-8927, CVE-2024-8926, CVE-2024-4577,
CVE-2024-1874, CVE-2024-5585. 32-bit only: CVE-2024-8932,
CVE-2024-11236. Not present in 7.3 (verified): CVE-2024-2757,
CVE-2024-11235, CVE-2025-14177, CVE-2025-14179, CVE-2026-17544,
CVE-2026-7263, CVE-2026-6104, CVE-2026-7259, CVE-2026-12184,
CVE-2026-93682. Already fixed in 7.3.33: CVE-2021-21703, CVE-2021-21707.
Needs a custom approach: CVE-2023-3823 (libxml XXE), CVE-2022-31631
(PDO::quote SQLite, ~2 GB input), CVE-2023-3247 (SOAP digest RNG,
client-side).

## PHP 7.4.33 status of the same list

Vulnerable code verified against the vanilla `php-7.4.33` tree
(2026-10-22). 7.4.33 postdates 7.3.33 by a year, so several fixes are
already upstream there.

| # | CVE | 7.4.33 status | Patch |
|---|---|---|---|
| 0001 | CVE-2026-109618 + CVE-2026-109619 | ☑ full backport (same design as 7.3) | `0001` |
| 0002 | CVE-2023-0662 | ☑ folded into 7.4 `0001` | — |
| 0101 | CVE-2026-91768 | ☑ ported (vanilla vulnerable) | `0101` |
| 0102 | CVE-2026-6722 | ☑ ported (vanilla vulnerable) | `0102` |
| 0104 | CVE-2022-31626 | not needed — fixed upstream in 7.4.30 | — |
| 0105 | CVE-2023-3824 | ☑ ported; 7.4 has `ssize_t` read op, so the upstream 8.0 fix applies verbatim (no 7.3 `return 0` workaround) | `0105` |
| 0106 | CVE-2022-31625 | not needed — fixed upstream in 7.4.30 | — |
| 0201 | CVE-2024-2756 | ☑ ported (only this half; CVE-2022-31629 is already in 7.4.33). Matches upstream final state: helper `php_is_forbidden_variable_name()` + insertion-point guards, early `strncmp` block removed | `0201` |
| 0202 | CVE-2024-5458 | ☑ ported | `0202` |
| 0203 | CVE-2024-3096 + CVE-2023-0567 | ☑ ported; NUL-byte check goes into `php_password_bcrypt_hash()` (7.4 already has the 8.0-style algo registry) | `0203` |
| 0204 | CVE-2024-8929 | ☑ ported near-textually (offsets + two `const` drift points); tests need mysqlnd compression disabled (handshake byte-matching) | `0204` |
| 0205 | CVE-2025-14181 | ☑ ported; `ZSTR_MAX_LEN` is native in 7.4 (compat shim dropped), `len_size`/`len_read` already wider | `0205` |
| 0206 | CVE-2026-91765 | ☑ ported on top of `0102` (shared `php_encoding.c` regions); vanilla SIGSEGVs on a deep href-chain, patched returns a clean SOAP fault | `0206` |
| 0207 | CVE-2024-8925 | ☑ ported; hunk lands inside the 0001-rewritten `rfc1867.c` (boundary setup region untouched by 0001) | `0207` |

Series order for 7.4: `0001` first, then the rest in numeric order —
verified as a zero-fuzz `patch -p1` chain on the vanilla tarball.

Whole-series notes: the full `patch -p1` chain (0001 + 01xx/02xx) applies
with zero fuzz on vanilla 7.4.33. Each ported patch was verified with:
patched build PASS / vanilla build FAIL (or ASAN/UBSAN demonstration) on
the CVE regression tests, plus a per-extension regression sweep with no
patched-only failures.

## November 2026 security batch

Upstream released PHP 8.2.36, 8.3.37, 8.4.28, 8.5.13 and 8.6.0 on
2026-11-19. The shipped patches in this batch use the same numbers for
7.3.33 and 7.4.33. `0211` is unused and the SOAP fix originally tracked as
`0112` ships as `0215`, after its dependency `0206`.
See the whole-series verification below for the build and test record.

### Tier 1 — remote code execution / memory corruption

| # | CVE | Component | Bug | Upstream fix | Status |
|---|---|---|---|---|---|
| 0107 | CVE-2026-126714 (GHSA-fm2m-fjf5-v3cp) | ext/session (mod_files) | session file only truncated when the new data is shorter; an interrupted write leaves new prefix + old tail, which decodes as attacker-shaped session data | `41c0941ae27d` | ☑ verbatim |
| 0108 | CVE-2026-129496 (GHSA-gr4f-wgx5-jpfv) | main/main.c | error-log timestamp formatted with the request timezone outside a request; ext/date's per-request timezone cache is used after its heap is gone (needs `error_log=<file>`) | `f986c5ca37c0` | ☑ verbatim + test-only zend_test INI switch |
| 0109 | CVE-2026-129289 (GHSA-qc49-hpvq-g2w6) | main/SAPI.c, main/fastcgi.c | unread request body left on a kept FastCGI connection is parsed as the next request | `28014fd092c7` | ☑ verbatim; **no regression test for the request sequence shipped** (see notes) |
| 0110 | CVE-2026-115560 (GHSA-658j-r8rw-q6mx) | ext/session | upload progress writes the session with the php.ini serializer before the application switches serializer at runtime → object injection | `3f70f6661158` | ☑ upstream semantics + 7.x-only guard points + one documented deviation |
| 0111 | CVE-2026-129291 (GHSA-jm4m-qfqx-967m) | sapi/fpm (fpm_children.c) | worker stdio pipe closed without removing its event; master keeps an event pointing into the freed child | `8c38b7914497` | ☑ verbatim |
| 0112 | CVE-2026-129506 (GHSA-4646-p932-gw34) | ext/soap | DTD node freed while attribute entity references still point into it | `66db5cda7df3` + [PR #25605](https://github.com/php/php-src/pull/25605) | ☑ **shipped as `0215`** — it must apply after `0206`, which rewrote the same function |
| 0113 | CVE-2026-129481 (GHSA-g3vh-838c-65v7) | Zend/zend_API.c | process continues after a bailout interrupted request shutdown, with later modules' RSHUTDOWN skipped | `ad9b44ae6119` (8.3+ only) | ☑ hardening half only; the literal upstream defect (`session_started_filename`) does not exist in 7.x |
| 0114 | CVE-2026-129474 (GHSA-8mjj-2r7p-4hg2) | Zend (debug_backtrace) | backtrace argument collection assumes relocated extra args for `__call`/`__callStatic` trampoline frames | `03c403286d94` (8.5+ only) | ☑ **hardening backport** — the faulty read pattern exists in 7.x, but no failure was demonstrated on 7.x |

### Tier 2 — logic bypasses, info leaks, DoS

| # | CVE | Component | Bug | Upstream fix | Status |
|---|---|---|---|---|---|
| 0208 | CVE-2026-128090 (GHSA-68fq-fh7h-f8gr) | ext/phar | OpenSSL-signed phar can be downgraded to a keyless hash signature | `7050cf338092` | ☑ adapted (7.x only knows `PHAR_SIG_OPENSSL`) |
| 0209 | CVE-2026-15353 (GHSA-q23r-hr55-xmpg) | ext/soap | empty SOAP 1.2 `arraySize` yields zero dimensions → out-of-bounds read (decode) and read/write + unbounded walk (encode) | `59e46404a744` | ☑ verbatim |
| 0210 | CVE-2026-128064 (GHSA-f6gg-rchx-xw8j) | ext/standard (http/ftp wrappers) | `HTTPS://` / `FTPS://` in mixed case fetched in plaintext | `cb68a63e8177` | ☑ verbatim |
| 0211 | CVE-2026-127960 (GHSA-mmf9-xm3v-hg2x) | ext/standard (http wrapper) | quadratic folded-header concatenation | `a303f697268d` | **not affected** — no patch; the folding parser only exists since the CVE-2025-1217 rewrite (8.2.28+). Measured linear on 7.3/7.4, quadratic on an unfixed 8.5.12 control |
| 0212 | CVE-2026-129292 (GHSA-3mg3-cr28-46gc) + CVE-2026-6735 (GHSA-7qg2-v9fj-4mwv) | sapi/fpm (fpm_status.c) | request method, URI, query string, auth user and script filename unescaped in html/xml/json full status | `1ecb92f2cdeb` + `99a5ad7441de` (+ JSON escaping of `5e64ead64ab5`) | ☑ one patch for both advisories; self-contained JSON escaper (ext/json is optional in 7.x) |
| 0213 | CVE-2026-129538 (GHSA-5j3f-64r7-f564) | sapi/cgi | PATH_INFO pointer underflow in `init_request_info()` | `964cdcfa5adf` | ☑ verbatim; php-cgi only (classic CGI and `php-cgi -b`), FPM already had the guard |
| 0214 | CVE-2026-103111 (GHSA-r9hj-j2rw-4q3m) and further PCRE2 advisories | ext/pcre/pcre2lib (bundled PCRE2 10.32 / 10.35) | PCRE2 maintenance fixes as applied by php-src `1e8a51d545d9` to its bundled copy | PCRE2 `release/pcre2-10.39` backports | ☑ 7.3: 4 advisories apply; 7.4: 6 ported, GHSA-9qww deliberately not (see notes) |

### Not applicable to 7.3 / 7.4 (code does not exist)

GHSA-x8r7-mg3g-74hg / CVE-2026-129501 (`Dom\XMLDocument` serializer, 8.4+),
GHSA-2fjv-p558-g82m / CVE-2026-129182 (fatal-error backtraces, 8.5+),
GHSA-mg3p-mxj9-g2mm / CVE-2026-129438 and CVE-2026-48841 (ext/uri, 8.5+).

### Behaviour changes operators must know about

- **0110** — `session.upload_progress.enabled` is now **Off by default**.
  If it is explicitly On anywhere (php.ini, scan dir, pool
  `php_flag`/`php_admin_flag`, `PHP_VALUE`, `.user.ini`, `.htaccess`), every
  runtime change of a `session.*` setting (`ini_set()`, `session_name($v)`,
  `session_save_path($v)`, `session_set_save_handler()`,
  `session_start([...])`, …) throws an `Error`. The patch header has the
  full operator notes. Deviation from upstream: `session_start()` returns
  early when such an Error is pending, because the 7.x unserializer would
  otherwise destroy a stored session that contains objects.
- **0108** — with `error_log` pointing to a file, lines logged outside a
  fully active request (module startup/shutdown, FPM worker init, request
  startup including "Input variables exceeded" / "POST Content-Length
  exceeds" warnings, the tail of request shutdown) carry a **UTC**
  timestamp instead of `date.timezone`. Script, shutdown-function,
  destructor and session write-back errors are unchanged. Same as upstream.
- **0113** — a request whose shutdown is interrupted by a fatal error or
  `exit()` inside a module's RSHUTDOWN now ends the process with exit
  status 1 (php-fpm: worker respawned, the response of that request is
  lost or truncated; CLI: status 1 regardless of `exit(N)`). A one-line
  diagnostic is written to stderr first (not in upstream). Repeated
  `exited with code 1` for the same script points at an application
  destructor/handler that fails during shutdown.
- **0208** — an archive with a `<archive>.pubkey` next to it must be
  OpenSSL-signed, also when that file is empty or unreadable.
- **0212** — the five request fields in the html/xml/json full status are
  escaped; JSON consumers decode the same values, raw-text greps see
  `\/` and `\uXXXX`.
- **0107** — a session write that fails outright now leaves an empty
  session file (session lost) instead of the previous content.
- **0109** — a kept FastCGI connection whose last STDIN record was not
  fully consumed is closed instead of reused; an unread body is drained at
  request end also when `php://input` was opened.
- **0215** — `SoapServer::handle()` without an argument now rejects any
  request carrying a DOCTYPE with a "DTD are not supported by SOAP" fault;
  7.x used to strip the DTD silently. Same as upstream. The patch includes
  the upstream follow-up from php-src PR #25605 (not merged when this was
  written): `node_is_equal_ex()` no longer matches non-element nodes, so a
  DTD kept in the tree and named like the root element (`<!DOCTYPE
  Envelope>`, `definitions`, `schema`) is not taken for it. Without that
  part the first upstream commit crashes `SoapServer::handle()` and WSDL /
  schema loading on such documents.

### Notes

- **0109** has no regression test for the request sequence itself: the two
  upstream tests (`unread-body-keep-conn.phpt`,
  `unread-body-partial-record.phpt`) were not ported. The patch is the
  unmodified upstream change on textually identical code and was verified
  by regression sweeps and functional checks of ordinary requests only.
- **0114** and **0113** go beyond what upstream shipped for its oldest
  supported branch (8.2); both are small and self-contained and can be
  left out of the series without affecting any other patch.
- **0214** only matters for builds using the bundled PCRE2
  (`nm -D php-fpm | grep php_pcre2_match`; `ldd` and `PCRE_VERSION` are
  misleading on RHEL 8). Only GHSA-r9hj (JIT stack) is reachable through
  ext/pcre on x86_64, and it needs an attacker-influenced *pattern*.
  GHSA-9qww is not ported to 7.4: it only matters with
  `PCRE2_MATCH_INVALID_UTF`, which ext/pcre never sets, and its interpreter
  hunk makes `\X` results depend on PHP's UTF-8 validity cache (php-src
  8.2.36 ships that hunk). The regression test crashes an unpatched build
  only intermittently (memory layout).
- 7.3's `run-tests.php` forces `USE_ZEND_ALLOC=1`, so AddressSanitizer runs
  through run-tests on 7.3 do not see request-heap bugs; decisive cases
  were run by hand with `USE_ZEND_ALLOC=0`.
- Number `0211` is intentionally unused; `0112` is shipped as `0215`.

### Open follow-ups found during this batch

- CVE-2025-1217 (folded HTTP response headers) is not backported. If it
  ever is, the port must already contain the CVE-2026-127960 fix
  (smart_str accumulation).
- CVE-2022-1586 / CVE-2022-1587 are unfixed in both bundled PCRE2 copies
  (PCRE2's own maintenance list names them as prerequisites).
- 7.x `ext/phar/zip.c` lacks the `phar.require_hash` "signature is
  missing" check that 8.x has (separate, older upstream change).
- 7.3 only: ext/date releases its timezone cache in RSHUTDOWN (7.4 uses a
  post-deactivate hook). User code that runs later in the same request
  (stream wrapper `stream_close`, late destructors) can still touch freed
  date state. Needs user PHP code; fix = move the teardown to a
  post-deactivate hook on top of `0108`.
- `tests/basic/oom_rfc1867_mb_encoding.phpt` (series `0001`) fails on the
  arm64 verification builds with and without this batch; cause not yet
  established.

### Whole-series verification (2026-11-19)

Environment: Rocky Linux 8, gcc 8, OpenSSL 1.1.1, libxml2 2.9.7,
**linux/arm64**; `-O2 -g` ("rel") and `--enable-debug -fsanitize=address`
("asan") builds of both versions from the vanilla php.net tarballs.

- The complete series (7.3: 49 patches, 7.4: 46 patches) applies in numeric
  order with GNU patch: no fuzz and no rejects anywhere, no line offsets in
  any patch of this batch.
- rel and asan builds succeed with the same compiler-warning counts as the
  series before this batch.
- All regression tests of this batch pass on the final rel builds
  (7.3: 36 `.phpt`, 7.4: 35 `.phpt`).
- Sweep of `Zend/tests`, `ext/{date,pcre,phar,session,soap}/tests`,
  `ext/standard/tests/{http,streams,general_functions}`,
  `sapi/{cgi,cli,fpm}/tests`, `tests/basic`, `tests/output` on rel, final
  series vs. the series before this batch (7.3: 5428 existing tests,
  7.4: 5580): no existing test changes status.
- Same comparison on the asan builds for the touched extension and SAPI
  directories plus `tests/basic` (7.3: 2495 existing tests, 7.4: 2393): no
  existing test changes status, all tests of this batch pass (one is
  skipped on 7.4 asan because it needs the Zend allocator), no
  AddressSanitizer report. See the note above about 7.3's run-tests and
  `USE_ZEND_ALLOC`.
- The two sweeps above were run with an earlier version of `0215`. The
  final `0215` touches only `ext/soap/php_xml.c`; with it `ext/soap/tests`
  was re-run on rel and asan for both versions (7.3: 541 tests, 7.4: 548):
  only the network-dependent `bug71610.phpt` fails, as before this batch.
  Of the six `0215` tests, four fail on the series without `0215` (the
  WSDL and schema tests pass there, because the DTD was still stripped),
  and the four tests from PR #25605 fail with only the first upstream
  commit applied.


## Upstream review (2026-12-01)

Nine additional security-relevant fixes from newer php-src commits were backported
to both EOL branches. Each patch was dry-run and then applied in numeric order to
a clean official source tree; no fuzz, offsets, or rejects were reported.

| Patch | Upstream | Issue | Notes |
| --- | --- | --- | --- |
| 0228 | 7d0baa8ae035 | GH-25628 | SOAP DTD node must not be matched as an element; typemap `to_xml()` now uses the document root. The `node_is_equal_ex()`/`attr_is_equal_ex()` type checks from this commit were already shipped in 0215. |
| 0229 | beed61d260d0 | GH-25862 | Cache the stream chunk size before reading into a read-filter chunk buffer; a filter that grows the chunk size could overflow the heap buffer. |
| 0230 | e726c945e216 | GH-25464 | Keep `readbuflen` in sync when a read filter grows the buffer; prevents a wrapped size being passed to the read handler. |
| 0231 | 233f7691383a | GH-25774 | Reject NUL bytes in socket host names. PHP 7 has no `zend_argument_value_error()` or `Z_PARAM_PATH_OR_NULL`, so the backport emits a warning and returns `false` instead of throwing `ValueError`. |
| 0232 | 5da200e66196 | GH-25281 | Do not close a proc_open pipe stream under a running user filter; `proc_close()` warns and returns `-1` in that case. PHP 7.3 additionally needs the `PHP_STREAM_FLAG_NO_FCLOSE` guard around user filter callbacks, which 7.4 already has; this 7.3-only hunk is included in the 7.3 patch. |
| 0233 | f1ad57d3207a | GH-25351 | Remove detached ID attributes from libxml's ID table before freeing their children, fixing a `getElementById()` use-after-free. The PHP 8 `Dom\XMLDocument` test case is not applicable on 7.x. |
| 0234 | f80d8a586d83 | GH-25939 | Guard `UConverter` against re-entrant encoding changes and reinitialization during `convert()`. |
| 0235 | 0fa37f1c93d6 | GH-25900 | Guard `MessageFormatter::format()` against re-entrant `setPattern()` and exceptions from argument `__toString()`. |
| 0236 | f868473e5be4 | GH-25897 | Avoid NULL dereferences in `Locale::parseLocale()` and `Locale::getAllVariants()` for delimiter-only subtags. |

Behavior changes:

- `socket_bind()`, `socket_connect()`, `socket_sendto()`, `socket_addrinfo_lookup()`,
  and socket address arrays now reject NUL bytes. On PHP 7 this is a warning plus
  `false`, not a `ValueError`.
- `proc_close()` returns `-1` and warns when called from a user filter on one of
  the process pipes. The process resource destructor keeps such pipes open so the
  filter is not freed while running.

Verification (2026-12-01):

- Full series: 49 patches for 7.3.33 and 46 for 7.4.33 applied in numeric order
  with `patch -f -F 0 -p1 --no-backup-if-mismatch`; zero fuzz, offsets, or rejects.
- Both branches built with CLI, SOAP, libxml, sockets, intl, and zlib enabled.
  Environment-only adaptations were required on macOS 27 with ICU 79:
  `LIBS=-lresolv` for the resolver symbols, `EXTRA_CXXFLAGS='-std=c++17'` after
  the hardcoded `-std=c++11`, `--with-zlib=/opt/homebrew/opt/zlib-ng-compat` for
  7.3, and local 7.3 source fixes for the ICU `bool` signature and the 3-argument
  `readdir_r()`. None of these build fixes are part of the shipped patches.
- Targeted PHPTs: 7.4 passed 16/16 with no skips. 7.3 passed 15 with one skip;
  `proc_release_in_filter_nested_pclose.phpt` is skipped on 7.3 because the write
  filter close callback is not invoked by `pclose()` there. The PHP 8-only
  exception case was removed from the 7.3 `msgfmt_format_reentrant_setpattern.phpt`
  because PHP 7 forbids throwing from `__toString()`. Child PHP commands in the
  proc_open tests pass `-d pcre.jit=0` to avoid a macOS 27 run-tests crash.


## Upstream review (2026-12-08)

Four additional fixes from newer php-src commits were backported to both EOL
branches. Each patch was dry-run and then applied in numeric order to a clean
official source tree; no fuzz, offsets, or rejects were reported.

| Patch | Upstream | Issue | Notes |
| --- | --- | --- | --- |
| 0237 | 8e30dbffc16c | GH-26143 | `xml_parse_into_struct()` resets the parser level and reallocates the tag stack while Expat still holds elements from a previous partial `xml_parse()`; the pending end tags then reach the end-element handler with `parser->level <= 0`, freeing a negative stack index and decrementing the level below zero. The handler now releases the decoded tag name and returns once the level has underflowed. PHP 7 adaptation: the 7.x handler is `_xml_endElementHandler()` and releases with `zend_string_release_ex(tag_name, 0)` instead of the 8.x `false`. |
| 0238 | 08ca0c0d54ca | GH-25989 | The peer name of an unnamed (never bound) AF_UNIX client was read past the kernel-initialized `sl` bytes of `struct sockaddr_un`, so `stream_socket_accept()` and `stream_socket_recvfrom()` could report uninitialized memory. The path is now bounded by `sl`, and an unnamed peer reports an empty name. Upstream itself describes this as a code-quality fix rather than a security fix, because all reads stayed within PHP's own stack. No PHP 7 adaptation needed. |
| 0239 | 49a85e334396 | GH-26084 | The sqlite3 ATTACH authorizer compared the file name against `":memory:"` with `memcmp(..., sizeof(":memory:"))`, reading nine bytes even for shorter file names such as the empty string — an out-of-bounds read reachable under `open_basedir`. The comparison now uses `strcmp()`, which stops at the NUL. PHP 7 adaptation: 7.x names the file-name parameter `arg3` (8.x uses `arg1`); the 8.x-only NULL guard was not backported. |
| 0240 | 6adafff3bb34 | GH-24729 | Use-after-free in `ReflectionClass::setStaticPropertyValue()`: the old static value was released before the new one was written, so a destructor running during the release could rebind the property (for example `A::$x = &$z` after `unset($y)`), freeing the reference that the reflected write then targeted. The write now goes through `zend_assign_to_variable()`, which copies the new value before releasing the old one. The 7.4 patch removes the now-redundant `Z_ISREF` block (including `zend_verify_ref_assignable_zval()`); the 7.3 patch keeps its `ZVAL_DEREF()` line and uses the three-argument `zend_assign_to_variable()`. Verified with AddressSanitizer on both branches. |

Behavior changes:

- `xml_parse_into_struct()` called after a partial `xml_parse()` no longer
  corrupts the heap when the previous parse left unclosed elements; the stale
  end tags are ignored.
- Peer names reported for unnamed AF_UNIX clients are now empty strings instead
  of uninitialized stack memory.
- `ReflectionClass::setStaticPropertyValue()` applies the new value before
  releasing the old one, so a destructor that rebinds the property can no
  longer leave the engine writing into freed memory. Code without destructor
  side effects behaves as before.

Upstream fixes reviewed but not backported (2026-12-08), classified as
hardening or correctness rather than security:

- `126976d7a244` (GH-25957, hash): segfault when a stream finalizes the
  `HashContext` during `hash_update_stream()` or `hash_update_file()`.
- `32fc4dcc612f` (dns_get_mx): parses the MX exchange past the record RDATA.
- `04d4653e6644` (dns_get_record): reads A-record bytes past a short RDATA.

Verification (2026-12-08):

- Full series: 53 patches for 7.3.33 and 50 for 7.4.33 applied in numeric
  order to clean official source archives with verified SHA-256 hashes, using
  `patch -f -F 0 -p1 --no-backup-if-mismatch`; zero fuzz, offsets, or rejects.
- Both branches built with CLI, libxml/XML, sqlite3, and zlib enabled (CGI,
  PHPdbg, and PEAR disabled). Environment-only adaptations were required on
  macOS 27 with the Xcode-beta SDK; none of them are part of the shipped
  patches: `LIBS=-lresolv`; `--with-iconv` pointing at the SDK libiconv (7.3
  additionally needed a staging directory because its configure does not
  accept `.tbd` stubs); a `PHP_PHARCMD_SETTINGS` override with `pcre.jit=0`
  for the `phar.phar` bootstrap, because PCRE JIT cannot allocate executable
  memory in this environment; `-Wno-incompatible-function-pointer-types` for
  7.3 `pdo_sqlite` under the newer clang; and a three-argument `readdir_r()`
  call in 7.3 `main/reentrancy.c`, because the newer SDK declares the
  deprecated POSIX prototype while the 7.3 configure probe still selects the
  old two-argument call.
- Targeted PHPTs: all four new tests pass on both branches. The 7.4 run also
  passes the full GH-24729 test including the typed-property part; the 7.3
  test keeps only the untyped part because typed static properties are 7.4+.
  Existing static-property reflection regressions pass as well (7.4: 5/5
  including `ReflectionClass_setStaticPropertyValue_003`, which 7.3 does not
  have; 7.3: 4/4 plus the GH-24729 part-1 test).
- Sweeps of `ext/xml/tests` and `ext/sqlite3/tests` plus the AF_UNIX peer
  test: 7.3 passed 166 of 174 with 8 skips and no failures. The 7.4 sweep's
  only failure was `sqlite3_defensive.phpt`, a pre-existing environment
  issue: `PRAGMA writable_schema` returns `int(0)` instead of `int(1)` under
  the system SQLite 3.54.0, and the test does not exercise the ATTACH
  authorizer.
- GH-24729 was verified with AddressSanitizer on both branches. Because PHP's
  own allocator hides the use-after-free from ASAN, the proof of concept was
  run with `USE_ZEND_ALLOC=0`. Before the fix, both branches reported a
  heap-use-after-free (READ of size 4 in `zend_gc_delref` via
  `zend_objects_store_del` from `zim_reflection_class_setStaticPropertyValue()`);
  after the fix, the proof of concept and the tests pass with no sanitizer
  report.


## Upstream review (2026-12-14)

Seven additional fixes from newer php-src commits were backported to both EOL
branches. Each patch was dry-run and then applied in numeric order to a clean
official source tree; no fuzz, offsets, or rejects were reported.

| Patch | Upstream | Issue | Notes |
| --- | --- | --- | --- |
| 0241 | 8094e08e3322 | GH-26170 | libxml: use-after-free reading entity references after the DTD was removed. Adds two sync helpers and a new `XML_DTD_NODE` case in `php_libxml_node_free()` that detaches `intSubset`/`extSubset` before re-pointing references; 7.x lacks the sync machinery 8.x has, and upstream only asserts the DTD is already detached, which does not hold on 7.x's `replaceChild()` path. Also adds `#include <libxml/entities.h>`. References inside detached or cloned subtrees are out of scope, matching the accepted 8.4 backport. |
| 0242 | a11e7190a6fc | GH-26171 | dom: `replaceChild()` on a doctype left a stale `intSubset`, so `$doc->doctype` wrapped a freed DTD (use-after-free) and shutdown could double-free. Backports the security half only: clear `intSubset`/`extSubset` in `dom_node_replace_child()` after `xmlReplaceNode()`. The upstream register-subset correctness half and its test are omitted because that test expects an exception 7.x does not raise. |
| 0243 | 0aad6ca5c644 | — | phar: `Phar::webPhar()` hung forever on an empty or truncated static file, because the serve loop only broke when `position` reached `uncompressed_filesize`. The loop is now bounded by the file size and breaks when a read returns `<= 0` (`ssize_t got`). |
| 0244 | 258cc09a8297 | GH-26180 | pdo_odbc: `SQLGetCursorName()` may report a total length larger than the 256-byte buffer, and the reported length was passed unchecked to `ZVAL_STRINGL()` (out-of-bounds stack read). The length is now clamped with a file-local `pdo_odbc_strnlen()` helper, because 7.x has no usable `zend_strnlen`. |
| 0245 | e15749f17f6e | GH-24777 | Zend: cached chunks were counted in `real_size`, so a huge allocation could falsely hit `memory_limit` (a bogus OOM) even when free memory was available. `zend_mm_check_limit()` now frees cached chunks before failing. Robustness only, no corruption. The 8.x-only `ZEND_ASSERT`/`!heap->fallible` guards were not backported. |
| 0246 | 6d0a311620f3 | — | intl: `IntlDateFormatter::formatObject()` crashed with a NULL dereference in ICU for an invalid locale. An `isBogus()` guard now rejects the locale with `U_ILLEGAL_ARGUMENT_ERROR` before it is used. |
| 0247 | db0a1c759c70 | — | Zend: INI value lengths used `int`, which overflowed for values of 2 GiB or more (heap overflow reachable through `parse_ini_file()`). Lengths are widened to `size_t` with range guards. 7.x ships pre-generated `zend_ini_parser.c`/`zend_ini_scanner.c`, so the generated files are hand-edited (no bison/re2c regeneration); an inline `(unsigned int)x != x` check stands in for 8.x's `ZEND_IN_RANGE_OF`. The `parse_ini_string()` `INT_MAX` guard is kept, a narrower change than upstream. |

Behavior changes:

- `Phar::webPhar()` returns instead of hanging on an empty or truncated static file.
- `IntlDateFormatter::formatObject()` returns `false` with `U_ILLEGAL_ARGUMENT_ERROR` for an invalid locale instead of crashing.
- INI parsing accepts values of 2 GiB or more on 64-bit builds instead of overflowing; the `parse_ini_string()` size guard is unchanged.
- The libxml/DOM fixes remove use-after-free paths only; no intended behavior change.

Upstream fixes reviewed but not backported (2026-12-14), classified as
hardening, correctness, or not applicable:

- `3b77e27a132d` and `4005358f7047` (gd): non-finite angle and `imagelayereffect()` validation — input-validation hardening; libgd clips glyph writes, so there is no corruption path.
- `e67ce4337774` (pack): `pack()` numeric-value validation — correctness/TypeError strictness; 7.x's bounded scalar coercion does not overflow.
- `2fd697ad7613` (openssl): `SSL_CTX` leak on TLS setup retry — a pure leak, no use-after-free.
- `f7cc4e55ff3e` (array): reading the last key from the last live slot — 7.x already scans past tombstones; not applicable.
- `c041d1d50490` (Zend): per-thread `zend_strtod` cache leak — 7.x caches are process-global and freed at shutdown; not applicable.
- `9c54bcb1be54` (phar): releasing an entry on open failure — 7.x `efree()`s an emalloc'd `char*`, which is correct; the bug exists only after the PHP 8 `zend_string` refactor; not applicable.
- `b631d45958e1` (streams): not throwing over a pending exception — the 8.x error-mode code is absent in 7.x; not applicable.
- `fa41216860b5` (lsphp): NULL `doc_root` — 7.x `doc_root` is a `char*` with an explicit NULL guard; the 8.x `zend_string` pattern is absent; not applicable.
- `0422e488ec9d` (pdo_odbc): declared-size allocation for long columns — 7.x uses safe block-wise fetching, and the 8.x bug came from a fix that was never backported; not applicable.
- The lexbor HTML-parser series (DOM processing instructions and comments) — 7.x DOM uses the libxml2 HTML parser, not lexbor; not applicable.

Verification (2026-12-14):

- Full series: 60 patches for 7.3.33 and 57 for 7.4.33 applied in numeric order to clean official source archives with verified SHA-256 hashes; zero fuzz, offsets, or rejects.
- Both branches built with CLI, libxml/XML, sqlite3, zlib, and (for the intl test) ICU 79 enabled. Environment-only adaptations were required on macOS 27 with the Xcode-beta SDK; none are part of the shipped patches: `LIBS=-lresolv`; `--with-iconv` pointing at the SDK libiconv (7.3 additionally needed a staging directory); a `PHP_PHARCMD_SETTINGS` override with `pcre.jit=0` for the `phar.phar` bootstrap; `-Wno-incompatible-function-pointer-types` for 7.3 `pdo_sqlite`; a three-argument `readdir_r()` in 7.3 `main/reentrancy.c`; and `PKG_CONFIG_PATH` pointing at Homebrew `icu4c@79` for the intl-enabled 7.4 test build.
- Targeted PHPTs: all new tests pass where their extension is built. 0241 (`entity_reference_stale_04`), 0242 (`replaceChild_doctype_non_doctype`), 0245 (`gh24777`), and 0247 (`parse_ini_string_over_2gib`) pass on both branches; the 2 GiB INI test's quoted, typed, and expanded cases all pass, confirming the `size_t` widening at runtime. 0246 (`dateformat_formatObject_invalid_locale`) passes on the intl-enabled 7.4 build; for 7.3 it is source-verified (same guard, identical code change) because the 7.3 intl build was not performed.
- 0243 (`webphar_empty_file`) and 0244 (`gh26180`) skip locally for environment reasons: `webPhar()` needs an HTTP request context (CGI), which the `--disable-cgi` builds do not provide, and the pdo_odbc test needs a live SQL Server DSN. Both fixes were verified by code review against the upstream diffs and upstream CI; the 0244 upstream test carries an `XFAIL` for SQL Server rejecting long cursor names.
- Sweeps of `ext/dom/tests` plus `ext/standard/tests/general_functions`: 7.4 was clean (501 tests, 454 run, 47 skipped, 0 failed). 7.3 had four failures (`DOMDocument_loadXML_error1`, `DOMDocument_load_error1`, `bug43364`, `bug80268`), all pre-existing libxml2-version environment issues: the same four tests fail identically on a tree without 0241-0247 (7.3 plus only the 2026-12-08 batch), so they are not regressions from this batch (477 passed, 50 skipped).
- Test adaptations for 7.x: the 7.3 `gh24777` test passes `cmd_args` as a string, because 7.3's `php_cli_server.inc` interpolates it while 7.4/8.x spread an array; the 0242 test keeps only the first two `DOMDocument` blocks (the 8.4+ `Dom\XMLDocument`/`Dom\HTMLDocument` blocks are dropped); the 0246 test drops the trailing `intl_get_error_message()`/`U_ZERO_ERROR` assertion, because 7.x intl does not clear the error state on success the way 8.x does.

## Upstream review (2026-12-17 releases)

Tier 2 of the 17 Dec 2026 releases (8.6.1, 8.5.14, 8.4.29, 8.3.38, 8.2.37) was
backported as `0275`–`0293` to both branches, each patch tested in Docker
(Ubuntu 20.04, `--disable-all` plus the extension set in
`docker/build-and-test.sh`) before commit. `0277` is deferred (below).

| Patch | Upstream | Issue | Notes |
| --- | --- | --- | --- |
| 0275 | `3dce06fed436` | pdo_dblib | `persistent_shutdown()` decremented `dbh->refcount` without the shutdown guard; compile-verified only (FreeTDS via `docker/build-dblib-check.sh`), needs a live Sybase server for a runtime test. |
| 0276 | `5edd2a150fbd` | pdo_pgsql | Omitted-parameter UAF in `PDO_PARAM_EVT_FREE`; compile-verified only (needs a live PostgreSQL server). |
| 0278 | `2f83f3aa374c` | pdo_sqlite | Stepping guard for collations/user functions; 5 adapted tests pass on both branches. |
| 0279 | `0edaacebef0c` | pdo_mysql | memset of the retry state after a failed statement; compile-verified only (needs a live MySQL server). |
| 0280 | `d8e34952e274` | ext/xsl | `transformToDoc()` with an uninstantiable return class; test adapted (no `Dom\` namespace, `get_class()`). |
| 0281 | `b5ddbf0f0850` | ext/intl | Uninitialized DateTime in a subclass; test passes on both branches. |
| 0282 | `0ccf33ad5474` | sapi/fpm | vzlog errno buffer bound; test rewritten for the 7.x FPM tester (no `expectLogPattern()`). |
| 0283 | `9aa9d4c93bb` | sapi/fpm | `access.format` unterminated `%{`; test runs `php-fpm -t` directly. |
| 0284 | `9af71942c661` | ext/phar | `setSignatureAlgorithm(OPENSSL)` kept a copy of the key; ported with 7.x `zend_string *` signatures. |
| 0285 | `972d6673fc25` | ext/phar | Double free of an archive shared by objects outliving request shutdown; guarded on `PHAR_G(request_ends)`. |
| 0286 | `edfc0da2dfd5` | ext/phar | Open-handle use-after-free on unset/flush; `fp_refs` stream-refcount tracking; 10 tests pass on both branches (7.3 `fread()` returns `""`, not `false`). |
| 0287 | `51d440cbc62f` | ext/dom | `registerNodeClass()` now resolves class constants; 7.x uses `ZEND_ACC_EXPLICIT_ABSTRACT_CLASS` for abstract classes and typed-property/undefined-class constant expressions for the failure case. |
| 0288 | `3a82d70397bb` | ext/zip | Error handler throwing on implicit close at shutdown; `zend_try`/`zend_catch` around the warning with re-bailout after cleanup (no `bailout_callback` in 7.x). |
| 0289 | `2396a0c12243` | ext/standard | `consumed` filter seeked on `PSFS_FLAG_FLUSH_CLOSE`; test passes on both branches. |
| 0290 | `19fcd2e80f27` | ext/soap | NULL `func` guard for an empty Body; compile-verified only — the upstream tests need `63e0b9ccbfe` (SOAPAction function resolution), absent in 7.x. |
| 0291 | `f6a14fca02a3` | ext/sodium | In-place writes forgot the cached string hash/UTF-8 flag; test passes on both branches. |
| 0292 | `f603ffb0fc02` | ext/iconv | Negative `line-length` clamped to 0; test passes on both branches. |
| 0293 | `482c6a2644b5` | ext/opcache | `filename_is_in_cache()` holds the read lock; no upstream test, compile-verified only. |

Deferred:

- `0277` (`8df4a4dbd9c4`, pdo_pgsql notice-callback GC): 7.x
  `pdo_dbh_methods` has no `get_gc`/`scanner` slots and `dbh_get_gc`
  reports only `def_stmt_ctor_args`; porting would require adding a whole
  GC/scanner plumbing layer, and its tests need a live PostgreSQL server.
  Not backported.

### Tier 3 (0294–0305)

All tested in Docker on both branches (7.4 wave 1/2, 7.3 full run);
`0302` skips in the Docker image because the `tr_TR` locale is not
generated there (upstream SKIPIF), everything else passes.

| Patch | Upstream | Issue | Notes |
| --- | --- | --- | --- |
| 0294 | `4ae7f913df31` | Zend | `__debugInfo()` returning a non-array throws `TypeError` instead of a fatal error, and a pre-existing exception returns an empty array. 7.x has no `zend_type_error()`; uses `zend_throw_exception_ex()` with short type names. |
| 0295 | `36d8455b0acd` | Zend | Unpacking a generator into a by-ref parameter stops when the error handler throws (`EG(exception)` break in `ZEND_SEND_UNPACK`). 7.4 only: 7.3 has no Traversable unpacking. |
| 0296 | `0d99245798d7` | ext/standard | `quoted_printable_encode()` no longer splits UTF-8 sequences at line breaks. |
| 0297 | `cfe29b5e13f9` | ext/standard | Stream context `options` held by reference (`zend_hash_str_find_deref`). Test drops the invalid-options case: 7.x only warns there. |
| 0298 | `cd4025196199` | ext/zlib | `compress.zlib://` no longer leaks the duplicated fd when `gzdopen()` rejects the mode. |
| 0299 | `55c1cde6838d` | ext/standard | `getimagesize()` rejects JPEG 2000 headers with missing component descriptors. |
| 0300 | `1afc67897de6` | ext/sqlite3 | `SQLite3::backup()` reports failures from the destination connection. 7.4 only: no `backup()` in 7.3. Warning includes the error code in 7.4. |
| 0301 | `9cbbcce51e4f` | ext/standard | `exec()`/`system()` no longer truncate a final line without a newline after a long line. Test uses `TEST_PHP_EXECUTABLE` (7.x run-tests has no `TEST_PHP_EXECUTABLE_ESCAPED`). |
| 0302 | `c8b369a5db34` | ext/standard | `soundex()` uses ASCII-only upper-casing instead of libc `toupper()` (`zend_toupper_ascii()` does not exist in 7.x). |
| 0303 | `1cdfa4dacd6c` | ext/filter | `filter_var_array()` dereferences filter definitions held by reference. Patch context adjusted for the `EG(exception)` guard added by `0260`. |
| 0304 | `541a8b2e5d21` | sapi/fpm | `FCGI_HASH_FUNC()` treats 3-byte names with the length-only hash, so `getenv()` finds 3-character FastCGI params. |
| 0305 | `bf1f0dd270f4` | ext/tokenizer | `T_INLINE_HTML` after `__halt_compiler()?>` + newline reports the right line. Requires `--enable-tokenizer` in the Docker test build. |

Examined in the same window and not backported (N/A in 7.x):

- `192115f55f4b` (ext/date transitions GHSA-2cjx-4p9f-p5vq): the vulnerable
  POSIX year-loop only exists in 8.x; 7.x `timezone_transitions_get()` has
  no such loop.
- `ad5bca36e544` (optimizer `$i++ < $n` rewrite): the DFA rewrite does not
  exist in 7.x.
- `55570095d38e` (`array_map` foreach optimization): `zend_compile_func_array_map()`
  is 8.1+.
- `8bc8c3f94cf3` (`mb_send_mail` `$additional_params`): 7.x reads
  `mail.force_extra_parameters` with `INI_STR`, so an unset value leaves
  `$additional_params` in effect; the regression does not exist.
- `f778db972cce` (`request_parse_body()` recursion guard): the function is
  8.0+.
- `42f293689db8` (stale `opline` after OOM): targets PHP 8 delayed-OOM
  machinery absent in 7.x.

Left for a later wave (inspected, port needs adaptation, not verified):
`4021e1d4c4e8` (PDO::query arg numbers — 8.x `zend_argument_value_error`),
`9e0ed60b493b` (DateTime float timestamps — 7.x is `zend_long` based),
`59d8ae88c8a1` (`declare(encoding)` warning suppression),
`78e6e5c743f3` (bcrypt strictness follow-up to `0203`),
`92ec0c94c1e6` (`zend_mm_check_limit` retry — 7.x allocator differs),
`23970fab063e` (`zend_string_safe_alloc` alignment).


### Tier 4 (0306-0315) - 17 Dec 2026 releases, completed 2026-12-20

All patches in this wave were tested individually in Docker
(`docker/build-and-test.sh`, NTS, Ubuntu 20.04) on both PHP 7.3.33 and
7.4.33 before being committed and pushed separately to `main`.

| # | Upstream | Area | Fix |
|---|----------|------|-----|
| 0306 | `33ad78c` | ext/mbstring | ISO-2022-JP-2004 plane switch: `ESC $ ( P` now re-designates plane 2 (0x300), not plane 1. |
| 0307 | `08acd92` | ext/mbstring | Flush cached char at end of ISO-2022-JP-2004 input when plane 1 is active (trailing combining char kept). |
| 0308 | `febae1c` | Zend | String-offset read warning: refcount guard before warning in `get_string_offset` when the error handler may free the string. |
| 0309 | `9d13bee` | sapi/cli | `php_fopen_and_set_opened_path()` rejects unresolvable search paths (absolute path exceeding `MAXPATHLEN`). |
| 0310 | `604eaea` | ext/openssl | Server SNI certs are shared with streams seeded from a session stream. Test forced to TLS 1.2: TLS 1.3 + `SSL_copy_session_id` fails on pristine 7.4/OpenSSL 1.1.1 (pre-existing). 7.3 test ships an adapted `CertificateGenerator.inc` pinning `digest_alg=sha256` in `openssl_csr_sign()` (7.3 defaults to SHA1, rejected at SECLEVEL=2). |
| 0311 | `349c2b0` | ext/dom | `setAttributeNode()` legacy replacement by qualified name also drops the duplicate in the new attribute's namespace; `setAttributeNS()` with empty namespace only touches the no-namespace attribute. |
| 0312 | `f60216c` | ext/dom | `lookupPrefix()` guards `xmlSearchNsByHref()` to element nodes only (text node inside a DTD entity declaration). |
| 0313 | `59d8ae88c8a1` | Zend | `declare(encoding=...)` with `zend.multibyte=0` no longer warns for UTF-8/UTF8/ASCII/US-ASCII (case-insensitive). |
| 0314 | `78e6e5c743f3` | ext/standard | Stricter bcrypt hash identification: cost range, alphabet and padding-bit validation. 7.4 wires it into `php_password_bcrypt_*()`; 7.3 gates `php_password_determine_algo()`. |
| 0315 | `23970fab063e` | Zend | `zend_string_safe_alloc()`/`zend_string_safe_realloc()` offset now sizes the whole string (`zend_string_safe_offset()`), fixing undersized buffers when `n*m+l` crosses an alignment boundary. ASan/overflow and mbfl hunks are 8.x-only and were not ported. |

Resolved from the "left for a later wave" list above:

- `59d8ae88c8a1`, `78e6e5c743f3`, `23970fab063e`: ported as 0313, 0314, 0315.
- `4021e1d4c4e8` (PDO::query argument numbers): N/A. 7.x has no
  `zend_argument_value_error()`/ValueError; the no-constructor case is
  reported through `pdo_raise_impl_error()` (SQLSTATE HY000) with a fixed
  message that contains no argument numbers to correct.
- `9e0ed60b493b` (DateTime float timestamps): N/A. `DateTime::createFromTimestamp()`
  does not exist in 7.x (added in PHP 8.0); there is no float-timestamp
  path to fix.
- `92ec0c94c1e6` (`zend_mm_check_limit` retry): N/A. 7.x `zend_alloc.c`
  has no `zend_mm_check_limit()`/`did_gc` machinery; the regression is in
  the 8.x allocator refactor.

Deferred, with rationale (inspected, not ported):

- `4d95c49ba648` (GHSA-6mvj-rw88-vq2q, Apache ErrorDocument reentry):
  SAPI-specific; several hunks fail against 7.4 `sapi/apache2handler` and
  the upstream tests need a live Apache httpd build, which the Docker
  harness (CLI only) cannot provide. Porting blind would ship an untested
  change to a request-lifecycle SAPI.
- `8f4ae6d` (DOM XPath `php:function()` use-after-free): the upstream fix
  adds a read-only-depth tracking system (`php_libxml_node_ptr` /
  `php_libxml_ref_obj`) plus guards in every DOM mutating method across
  28 files, including modern-DOM-only files absent in 7.x. A faithful
  7.x adaptation would touch all DOM mutation paths with high regression
  risk and needs the full DOM/XPath test suite to validate; deferred
  pending a dedicated wave.
