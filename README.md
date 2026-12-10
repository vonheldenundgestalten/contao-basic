# contao-basic
Basic stylings and logic for every client project (branch `6.x`: Contao 6, versions 6.*; Contao 5.3+: branch `master`, versions 5.*)

## contents
* setting basic video parameters in DCA: additional ratio 2:1, aspect ratio set to 16:9 if nothing else was selected
* adding basic CSS including reset logic for all projects
* adding CSS for basic layout and responsive behaviour on video and map elements (based on aspect ratio)
* adding CSS for imprint and privacy pages (requires page class *privacy* and content class *dsgvo21* on the mandatory info block to object direct advertising and data collection)

All logic is compatible with the bundle [contao-privacy](https://github.com/vonheldenundgestalten/contao-privacy) and includes not only the element style, but also the responsive styling for the privacy overlay.

## includes an Asset Helper that enables Contao backend styling!

In classic template mode (.html5) you can now include your assets like this, and the helper will make your styling also available in the backend, for nice backend previews:

```PHP 
<?php

use VHUG\ContaoBasic\AssetUtil;
AssetUtil::include_css('bundles/<your bundle>/<your css folder>/<the CSS file>.scss|static');

?>

<?php $this->extend('block_searchable'); ?>
....
```


## including our helper CSS files is optional

Please overwrite these settings if you prefer to not include our CSS helper files (reset.css) and the 3 styling helpers "video", "maps" and "privacy".

```YML
# in contao/config.yaml switch either one to false
parameters:
    vhug_contao_basic.include_reset_css: true
    vhug_contao_basic.include_basic_styles: true
```

## additional instructions

Contao 6 has no `playerAspect` column anymore: the core migration moves the values into `tl_content.jsonData`
(`jsonData.playerAspect`). Video elements without a ratio get 16:9 when they are saved in the back end.
