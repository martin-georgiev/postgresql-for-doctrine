**🗞️PHP 8.2 support ends after 25 December 2026**, ahead of [PHP’s security support ending on 31 December 2026](https://www.php.net/supported-versions.php). Following PHP’s lifecycle, future PHP support drops will also mean a new major release.

**🛡️`text[]` and `varchar[]` stop storing class names.** From the next major release, a backed enum in the array is saved as its value. A date, or any other object without a `__toString()` method, is rejected with an exception. Until now both were saved as the name of their class, without an error.

**💡Use the latest package release.** We preserve compatibility with maintained PHP and Doctrine versions; most users should need no code changes, even across several majors. [Check the upgrade notes]({{ site.baseurl }}{% link UPGRADE.md %}).
