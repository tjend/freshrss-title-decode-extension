# FreshRSS Extension - Title Decode

An extension for [FreshRSS](https://github.com/FreshRSS/FreshRSS), to decode html-encoded entities in article titles.

Certain RSS feeds incorrectly use html-encoded entities in article titles. This extension corrects this unsightly user experience.

    Title Before: It&#039;s a beautiful day

    Title After: It's a beautiful day

## How to install

To install this extension, place all files in the `./extensions/xExtension-TitleDecode/` directory of your FreshRSS installation and enable on the extensions configuration page.

## References

* [https://freshrss.github.io/FreshRSS/en/developers/03_Backend/05_Extensions.html#write-an-extension-for-freshrss]
* [https://github.com/FreshRSS/FreshRSS/pull/813/files]
