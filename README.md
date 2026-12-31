# templateName

Returns the lower-case name of the template with the given ID, with spaces replaced by underscores.

```
<body class="[[*template:templateName]]"> -> <body class="test_template">
```

It also works as a snippet:

```
[[templateName? &input=`3`]]
```

If there is no template with that ID the snippet returns blank. MODX ignores a blank from an output modifier and shows the ID itself, so `[[*template:templateName]]` gives `0` on a page that has no template.

Needs MODX 2.8.10 or newer, or MODX 3, and PHP 7.4 or newer.

## Building a package

GitHub Actions builds the package and tests it on MODX 2.8 and 3, on every pull request and every push to `master`. Download `package` from the run's page and unzip it to get the `.transport.zip`. To install it, upload that file in the MODX manager under Extras > Installer.

To build one by hand, with any MODX 2.8 site:

```
php _build/build.php /path/to/modx
```

The version number is in `_build/build.config.php`.

AUTHOR: Jason Carney, DashMedia.com.au
