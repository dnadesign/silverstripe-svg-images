<?php

namespace Sunnysideup\SilverStripeSvg;

use enshrined\svgSanitize\Sanitizer;
use SilverStripe\Assets\Upload;

/**
 * Strips scripts, event handlers and remote references from uploaded SVGs before they are stored.
 */
class SVGUpload extends Upload
{
    public function validate($tmpFile)
    {
        if (!parent::validate($tmpFile)) {
            return false;
        }

        $name = $tmpFile['name'] ?? '';
        if (strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'svg') {
            return true;
        }

        $sanitizer = new Sanitizer();
        $sanitizer->removeRemoteReferences(true);
        $dirty = file_get_contents($tmpFile['tmp_name']);
        $clean = $dirty ? $sanitizer->sanitize($dirty) : false;

        if (!$clean || file_put_contents($tmpFile['tmp_name'], $clean) === false) {
            $this->errors[] = _t(__CLASS__ . '.INVALIDSVG', 'The SVG file could not be read');
            return false;
        }

        return true;
    }
}
