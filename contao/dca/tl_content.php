<?php

// Contao 6 stores playerAspect in the JSON column "jsonData" (virtual field, no database column of its own).
// Reading it through the content model works as before; never write it with SQL.

// additional video ratio, core already has the others. The CSS is in public/css/basic-video.scss
$GLOBALS['TL_DCA']['tl_content']['fields']['playerAspect']['options'][] = '2:1';

// default setting for the video ratio - without it, the responsive container is missing.
// No blank option, so an element without a stored ratio gets 16:9 when it is saved.
$GLOBALS['TL_DCA']['tl_content']['fields']['playerAspect']['default'] = '16:9';
$GLOBALS['TL_DCA']['tl_content']['fields']['playerAspect']['eval']['includeBlankOption'] = false;
