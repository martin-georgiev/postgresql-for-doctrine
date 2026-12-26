**🗞️PHP 8.2 support ends after 25 December 2026**, ahead of [PHP’s security support ending on 31 December 2026](https://www.php.net/supported-versions.php). Following PHP’s lifecycle, future PHP support drops will also mean a new major release.

**🛡️Values that cannot be saved faithfully are now rejected.** Until now some mistakes were saved as a different value, without an error: a date in a `text[]` or `varchar[]` became the name of its class, any object in a `bool[]` became `true`, and a range with its bounds reversed became `empty`. From the next major release each of them throws an exception, and a backed enum in a `text[]` or `varchar[]` is saved as its value.

**💡Use the latest package release.** We preserve compatibility with maintained PHP and Doctrine versions; most users should need no code changes, even across several majors. [Check the upgrade notes]({{ site.baseurl }}{% link UPGRADE.md %}).
