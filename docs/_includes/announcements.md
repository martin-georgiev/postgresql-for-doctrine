🗞️ **Version 5.0 requires PHP 8.3 or later**, as [PHP’s security support for 8.2 ends on 31 December 2026](https://www.php.net/supported-versions.php). Following PHP’s lifecycle, future PHP support drops will also mean a new major release.

🛡️ **Values that cannot be saved faithfully will be rejected.** From the next major release, a date in a `text[]`, an object in a `bool[]` or a range with reversed bounds throws an exception instead of being saved as something else.

💡 **Use the latest package release.** We preserve compatibility with maintained PHP and Doctrine versions; most users should need no code changes, even across several majors. [Check the upgrade notes]({{ site.baseurl }}{% link UPGRADE.md %}).
