# Changelog

## 8.1 — 2026-12-07

- Code review (hardening controls)

## 8.0 — 2026-11-08

- Create cache file if necessary
- Use typed getter/setter Cursor method, DC 2.40+
- Enforces some verification before registering module

## 7.0 — 2026-08-03

- Use App::url()-&gt;isType() where it is relevant
- Use MetaRecord::strField(), MetaRecord::intField() and MetaRecord::boolField() whenever is possible
- Add some notes about list of blogs ID

## 6.3 — 2026-03-11

- Use false/true type rather than bool if relevant as PHP 8.2 allow that

## 6.2.1 — 2026-03-01

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 6.2 — 2026-03-01

- DA -&gt; DC

## 6.1 — 2025-11-17

- Ceinture, bretelles, toussa

## 6.0 — 2025-09-07

- DC 2.36 compliance
- Add some log entries

## 5.1 — 2025-01-10

- Cope with malformed cache files (1st line empty or does not look like a mime type)

## 5.0 — 2025-01-04

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 4.4 — 2024-12-05

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 4.3 — 2024-08-21

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 4.2 — 2023-10-27

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 4.1 — 2023-10-25

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 4.0 — 2023-10-24

- Use 2.28 Config methods
- 2.28 compliance

## 3.0 — 2023-08-27

- Use match rather than switch
- Remove unnecessary cases for context checking
- 2.27 compliance (PHP 8.1+)

## 2.4.1 — 2023-06-27

- Add local static $init variable

## 2.4 — 2023-06-15

- Add void Install.php

## 2.3.1 — 2023-05-19

- Fix post config mode (no db connexion)

## 2.3 — 2023-05-14

- Fix Maintenance task

## 2.2 — 2023-05-14

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 2.1 — 2023-05-14

- Move to namespace
- Prepare 2.26

## 2.0 — 2022-11-30

- Dotclear 2.24 compliance

## 1.2 — 2022-08-10

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 1.1 — 2022-02-14

- Update default branch in _define.php for alternative repository
- Add alternative repository

## 1.0 — 2021-08-31

- Cleanup afert switching from hg
- short notation for array (array() → [])
- Cache additional HTTP headers if necessary — ensure backward compatibility with old static cache files

## 0.9.1 — 2017-02-11

- Cope with https blogs

## 0.9 — 2014-10-26

- Add maintenance task - next release will be 0.9

## 0.8.4 — 2013-12-03

- Cope with some excluded URL from caching (preview, pagespreview by default).

## 0.8.3 — 2013-12-01

- Dirty hack to prevents cache off admin previews

## 0.8.2 — 2013-11-27

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 0.8 — 2013-11-15

- Add maintenance task in order to delete static cache directory

## 0.7 — 2013-11-15

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.
