# Installation du plugin Static Cache

[![Release](https://img.shields.io/github/v/release/franck-paul/staticCache)](https://github.com/franck-paul/staticCache/releases)
[![Date](https://img.shields.io/github/release-date/franck-paul/staticCache)](https://github.com/franck-paul/staticCache/releases)
[![Issues](https://img.shields.io/github/issues/franck-paul/staticCache)](https://github.com/franck-paul/staticCache/issues)
[![License](https://img.shields.io/github/license/franck-paul/staticCache)](https://github.com/franck-paul/staticCache/blob/main/LICENSE)

## Présentation

Met en cache les pages du blog sous forme statique afin de réduire le travail effectué pour les servir.

## Configuration

Ajoutez les constantes suivantes au fichier principal `config.php` :

* `DC_SC_CACHE_ENABLE` : définissez cette constante sur `false` pour désactiver le cache (valeur par défaut : `false`), sinon mettez `true`.

En option :

* `DC_SC_CACHE_DIR` : chemin complet du répertoire de cache (par défaut : `dcstaticcache` dans le répertoire de cache de Dotclear).

* `DC_SC_CACHE_BLOGS_ON` : liste des identifiants des blogs à mettre en cache (par défaut, tous les blogs sont mis en cache).
* `DC_SC_CACHE_BLOGS_OFF` : liste des identifiants des blogs à exclure du cache.

  Remarques :
    * Indiquez les identifiants des blogs dans une liste séparée par des virgules, sans espaces, par exemple : `mainblog,default`.
    * `DC_SC_CACHE_BLOGS_OFF` est prioritaire sur `DC_SC_CACHE_BLOGS_ON`.

* `DC_SC_EXCLUDED_URL` : liste des types d’URL à exclure du cache.

Remarque : les types d’URL `preview` et `pagespreview` sont toujours exclus.

## Conseil

Pour appeler le cache avant *toute* connexion à la base de données, ajoutez une instruction `require` pour `_post_config.php` à la fin de votre fichier de configuration.
