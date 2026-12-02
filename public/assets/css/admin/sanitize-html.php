<?php
// Server-side HTML allowlist example. Run on a currently supported PHP 8 release
// with the standard DOM extension; no Composer package needed.
//
// Keeps what RichTextEditor produces (text formatting, headings, lists, tables, images, links,
// class, style, data-* and sandboxed HTTPS embeds) and removes active inline content:
// <script>, on* event attributes, javascript: URLs, iframe srcdoc, <object>, <embed>, SVG and forms.
// Embedded pages may run scripts inside a restricted sandbox, without host-origin access.
// The editor cleans pasted content in the browser, but anyone can post to the server without
// the editor, so posted HTML must be cleaned here before it is saved or shown.
//
// For a larger application, a maintained library such as HTML Purifier is a good alternative.

function rte_sanitize_html($html)
{
    if (!is_string($html) || trim($html) === "") {
        return "";
    }

    $doc = new DOMDocument();
    $previous = libxml_use_internal_errors(true);
    // The XML declaration makes libxml read the input as UTF-8.
    // Parse a complete document, then sanitize all repaired root children.
    // A submitted end tag must not hide siblings outside a temporary wrapper.
    $doc->loadHTML('<?xml encoding="utf-8"?><!DOCTYPE html><html><body>' . $html . '</body></html>');
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    // libxml may repair trailing content into a second html root. Collect all
    // element/text roots into a detached container before applying the policy.
    // html/body wrappers are then unwrapped; head/script content is removed.
    $root = $doc->createElement("div");
    $nodes = array();
    foreach ($doc->childNodes as $node) {
        if ($node->nodeType === XML_ELEMENT_NODE || $node->nodeType === XML_TEXT_NODE) {
            $nodes[] = $node;
        }
    }
    foreach ($nodes as $node) {
        $root->appendChild($node);
    }

    rte_sanitize_children($root);

    $out = "";
    foreach ($root->childNodes as $child) {
        $out .= $doc->saveHTML($child);
    }
    return $out;
}

function rte_sanitize_children(DOMNode $parent)
{
    // Tags that are kept, each with the attributes it may carry in addition to the global ones.
    static $allowed = array(
        "a" => array("href", "target", "rel", "name"),
        "abbr" => array(), "address" => array(), "article" => array(), "aside" => array(),
        "audio" => array("src", "controls"), "b" => array(), "bdi" => array(), "bdo" => array(),
        "big" => array(), "blockquote" => array("cite"), "br" => array(), "caption" => array(),
        "center" => array(), "cite" => array(), "code" => array(), "col" => array("span", "width"),
        "colgroup" => array("span", "width"), "dd" => array(), "del" => array("cite", "datetime"),
        "details" => array("open"), "dfn" => array(), "div" => array(), "dl" => array(), "dt" => array(),
        "em" => array(), "figcaption" => array(), "figure" => array(), "font" => array("color", "face", "size"),
        "footer" => array(), "h1" => array(), "h2" => array(), "h3" => array(), "h4" => array(),
        "h5" => array(), "h6" => array(), "header" => array(), "hr" => array(), "i" => array(),
        "iframe" => array("src", "width", "height", "allow", "allowfullscreen", "frameborder", "loading", "referrerpolicy", "sandbox"),
        "img" => array("src", "alt", "width", "height", "loading"), "ins" => array("cite", "datetime"),
        "kbd" => array(), "li" => array("value"), "main" => array(), "mark" => array(), "nav" => array(),
        "ol" => array("start", "type", "reversed"), "p" => array(), "pre" => array(), "q" => array("cite"),
        "s" => array(), "samp" => array(), "section" => array(), "small" => array(),
        "source" => array("src", "type"), "span" => array(), "strike" => array(), "strong" => array(),
        "sub" => array(), "summary" => array(), "sup" => array(),
        "table" => array("border", "cellpadding", "cellspacing", "width"), "tbody" => array(),
        "td" => array("colspan", "rowspan", "width", "height", "valign", "headers"), "tfoot" => array(),
        "th" => array("colspan", "rowspan", "width", "height", "valign", "scope", "headers"),
        "thead" => array(), "time" => array("datetime"), "tr" => array(), "tt" => array(), "u" => array(),
        "ul" => array("type"), "var" => array(), "video" => array("src", "controls", "poster", "width", "height"),
        "wbr" => array(),
    );
    // Removed together with everything inside them. Other unknown tags are unwrapped:
    // the tag goes, its (sanitized) content stays.
    static $dropWithContent = array(
        "script" => 1, "style" => 1, "noscript" => 1, "template" => 1, "object" => 1, "embed" => 1,
        "applet" => 1, "svg" => 1, "math" => 1, "form" => 1, "input" => 1, "button" => 1, "select" => 1,
        "textarea" => 1, "frame" => 1, "frameset" => 1, "meta" => 1, "link" => 1, "base" => 1,
        "head" => 1, "title" => 1, "xml" => 1,
    );
    static $global = array("class", "id", "style", "title", "dir", "lang", "align", "role");

    $children = array();
    foreach ($parent->childNodes as $child) {
        $children[] = $child;
    }

    foreach ($children as $node) {
        if ($node->nodeType === XML_TEXT_NODE) {
            continue;
        }
        if ($node->nodeType !== XML_ELEMENT_NODE) {
            // Comments, CDATA and processing instructions.
            $parent->removeChild($node);
            continue;
        }

        $tag = strtolower($node->nodeName);
        if (isset($dropWithContent[$tag])) {
            $parent->removeChild($node);
            continue;
        }
        if (!isset($allowed[$tag])) {
            rte_sanitize_children($node);
            while ($node->firstChild) {
                $parent->insertBefore($node->firstChild, $node);
            }
            $parent->removeChild($node);
            continue;
        }

        $attrNames = array();
        foreach ($node->attributes as $attr) {
            $attrNames[] = $attr->nodeName;
        }
        foreach ($attrNames as $name) {
            $lname = strtolower($name);
            $value = $node->getAttribute($name);
            $keep = in_array($lname, $global, true) || in_array($lname, $allowed[$tag], true)
                || preg_match('/^data-[a-z0-9_.-]+$/', $lname);

            if ($keep && in_array($lname, array("href", "src", "cite", "poster"), true)) {
                $keep = rte_sanitize_url_ok($tag, $lname, $value);
            } elseif ($keep && $lname === "style") {
                $value = rte_sanitize_style($value);
                $keep = $value !== "";
                if ($keep) {
                    $node->setAttribute($name, $value);
                }
            }
            if (!$keep) {
                $node->removeAttribute($name);
            }
        }

        if ($tag === "a") {
            $target = strtolower($node->getAttribute("target"));
            // Named targets can also open a new window. Keep existing-window
            // targets unchanged, but never grant a new window opener access.
            if ($target !== "" && !in_array($target, array("_self", "_parent", "_top"), true)) {
                $relations = array();
                foreach (preg_split('/\s+/', strtolower($node->getAttribute("rel"))) as $relation) {
                    if ($relation !== "" && $relation !== "opener" && !in_array($relation, $relations, true)) {
                        $relations[] = $relation;
                    }
                }
                foreach (array("noopener", "noreferrer") as $relation) {
                    if (!in_array($relation, $relations, true)) {
                        $relations[] = $relation;
                    }
                }
                $node->setAttribute("rel", implode(" ", $relations));
            }
        }
        if ($tag === "iframe") {
            // The host origin is unknown here. Never combine scripts with
            // allow-same-origin: a same-origin embed could escape isolation.
            // Preserve stricter caller restrictions, including sandbox="".
            $tokens = $node->hasAttribute("sandbox")
                ? preg_split('/\s+/', trim($node->getAttribute("sandbox")))
                : array("allow-scripts", "allow-presentation");
            $safe = array_values(array_intersect($tokens, array("allow-scripts", "allow-presentation")));
            $node->setAttribute("sandbox", implode(" ", array_unique($safe)));
        }

        rte_sanitize_children($node);
    }
}

function rte_sanitize_url_ok($tag, $attr, $url)
{
    // Browsers ignore control characters and whitespace inside a scheme ("java\tscript:").
    $compact = strtolower(preg_replace('/[\x00-\x20\x7f]+/', '', $url));

    if ($tag === "iframe") {
        return strpos($compact, "https://") === 0;
    }
    if ($tag === "img" && $attr === "src" && strpos($compact, "data:") === 0) {
        // Pasted images. Raster formats only: data:image/svg+xml can carry script.
        return (bool)preg_match('#^data:image/(png|jpe?g|gif|webp|bmp);base64,[a-z0-9+/=]+$#', $compact);
    }
    if (preg_match('/^([a-z][a-z0-9+.-]*):/', $compact, $m)) {
        return in_array($m[1], array("http", "https", "mailto", "tel"), true);
    }
    // No scheme: a relative URL, fragment or query.
    return true;
}

function rte_sanitize_style($style)
{
    $kept = array();
    foreach (explode(";", $style) as $declaration) {
        $parts = explode(":", $declaration, 2);
        if (count($parts) !== 2) {
            continue;
        }
        $property = strtolower(trim($parts[0]));
        $value = trim($parts[1]);
        if (!preg_match('/^-?[a-z][a-z-]*$/', $property) || $value === "") {
            continue;
        }
        // Image functions can fetch string URLs without spelling url(). Refuse
        // image-set (including vendor-prefixed forms), image and src too.
        // expression() and behavior are old IE script hooks,
        // and CSS escapes can hide either of them.
        if (preg_match('/(?:url|image(?:-set)?|src)\s*\(|expression|javascript:|behavior|binding|@import|\\\\|[<>]/i', $value)) {
            continue;
        }
        if ($property === "position" || $property === "behavior" || $property === "-moz-binding") {
            continue;
        }
        $kept[] = $property . ": " . $value;
    }
    return implode("; ", $kept);
}
