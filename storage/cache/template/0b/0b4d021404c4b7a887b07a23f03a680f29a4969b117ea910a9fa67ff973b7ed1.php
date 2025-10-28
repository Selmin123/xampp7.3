<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* journal3/template/common/header.twig */
class __TwigTemplate_49e45096ce9e3eb9b850b722597264f80d4b8768907e4b1a3837d99afed681d6 extends \Twig\Template
{
    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        // line 1
        if ( !(isset($context["j3"]) || array_key_exists("j3", $context))) {
            // line 2
            echo "  <style>
    body {
      display: none !important;
    }
  </style>
  <script>
    window.location = 'index.php?route=journal3/startup/error';
  </script>
";
        }
        // line 11
        echo "<!DOCTYPE html>
<html dir=\"";
        // line 12
        echo ($context["direction"] ?? null);
        echo "\" lang=\"";
        echo ($context["lang"] ?? null);
        echo "\" class=\"";
        echo twig_join_filter($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "getClasses", [], "method"), " ");
        echo "\" data-jb=\"";
        echo $this->getAttribute(($context["j3"] ?? null), "constant", [0 => "JOURNAL3_BUILD"], "method");
        echo "\" data-jv=\"";
        echo $this->getAttribute(($context["j3"] ?? null), "constant", [0 => "JOURNAL3_VERSION"], "method");
        echo "\" data-ov=\"";
        echo twig_constant("VERSION");
        echo "\">
<head typeof=\"og:website\">
<meta charset=\"UTF-8\" />
<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
<meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
<title>";
        // line 17
        echo ($context["title"] ?? null);
        echo "</title>
<base href=\"";
        // line 18
        echo ($context["base"] ?? null);
        echo "\" />
<link rel=\"preload\" href=\"";
        // line 19
        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "staticUrl", [0 => "catalog/view/theme/journal3/icons/fonts/icomoon.woff2?v1"], "method");
        echo "\" as=\"font\" crossorigin>
";
        // line 20
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "hasFonts", [], "method")) {
            // line 21
            echo "<link rel=\"preconnect\" href=\"https://fonts.googleapis.com/\" crossorigin>
<link rel=\"preconnect\" href=\"https://fonts.gstatic.com/\" crossorigin>
";
        }
        // line 24
        if (($context["description"] ?? null)) {
            // line 25
            echo "<meta name=\"description\" content=\"";
            echo ($context["description"] ?? null);
            echo "\" />
";
        }
        // line 27
        if (($context["keywords"] ?? null)) {
            // line 28
            echo "<meta name=\"keywords\" content=\"";
            echo ($context["keywords"] ?? null);
            echo "\" />
";
        }
        // line 30
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")) {
            // line 31
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable($this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/seo/meta_tags"], "method"));
            foreach ($context['_seq'] as $context["key"] => $context["tag"]) {
                // line 32
                echo "<meta ";
                echo $this->getAttribute($context["tag"], "type", []);
                echo "=\"";
                echo $context["key"];
                echo "\" content=\"";
                echo $this->getAttribute($context["tag"], "content", []);
                echo "\"/>
";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['key'], $context['tag'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
        }
        // line 35
        if ($this->getAttribute(($context["j3"] ?? null), "constant", [0 => "SENTRY_JS_DSN"], "method")) {
            // line 36
            echo $this->getAttribute(($context["j3"] ?? null), "constant", [0 => "SENTRY_JS_DSN"], "method");
            echo "
";
        }
        // line 38
        echo "<script>window['Journal'] = ";
        echo twig_jsonencode_filter($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "getJs", [], "method"));
        echo ";</script>
";
        // line 39
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")) {
            // line 40
            echo "<script>";
            echo $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/mql"], "method");
            echo "</script>
";
        }
        // line 42
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "hasFonts", [], "method")) {
            // line 43
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "performanceAsyncFontsStatus"], "method")) {
                // line 44
                echo "<script>WebFontConfig = { google: { families: ";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "getFonts", [0 => true], "method");
                echo " } };</script>
<script src=\"https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js\" async></script>
";
            } else {
                // line 47
                echo "<link href=\"https://fonts.googleapis.com/css?family=";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "getFonts", [0 => false], "method");
                echo "\" type=\"text/css\" rel=\"stylesheet\"/>
";
            }
        }
        // line 50
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "getStyles", [0 => ($context["styles"] ?? null)], "method"));
        foreach ($context['_seq'] as $context["_key"] => $context["style"]) {
            // line 51
            if ($this->getAttribute($context["style"], "content", [])) {
                // line 52
                echo "<style>";
                echo $this->getAttribute($context["style"], "content", []);
                echo "</style>
";
            } else {
                // line 54
                echo "<link href=\"";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "staticUrl", [0 => $this->getAttribute($context["style"], "href", []), 1 => false], "method");
                echo "\" type=\"text/css\" rel=\"";
                echo $this->getAttribute($context["style"], "rel", []);
                echo "\" media=\"all\" />
";
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['style'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 57
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["links"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["link"]) {
            // line 58
            echo "<link href=\"";
            echo $this->getAttribute($context["link"], "href", []);
            echo "\" rel=\"";
            echo $this->getAttribute($context["link"], "rel", []);
            echo "\" />
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['link'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 60
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["analytics"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["analytic"]) {
            // line 61
            echo $context["analytic"];
            echo "
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['analytic'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 63
        echo "<style>
";
        // line 64
        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "getCss", [], "method");
        echo "
</style>
";
        // line 66
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "customCSS"], "method")) {
            // line 67
            echo "<style>";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "customCSS"], "method");
            echo "</style>
";
        }
        // line 69
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "getScripts", [0 => "header", 1 => ($context["scripts"] ?? null)], "method"));
        foreach ($context['_seq'] as $context["_key"] => $context["script"]) {
            // line 70
            echo "<script src=\"";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "staticUrl", [0 => $context["script"], 1 => false], "method");
            echo "\" ";
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "performanceJSDefer"], "method")) {
                echo " defer ";
            }
            echo "></script>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['script'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 72
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "customCodeHeader"], "method")) {
            // line 73
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "customCodeHeader"], "method");
            echo "
";
        }
        // line 75
        echo "</head>
<body class=\"";
        // line 76
        echo ($context["class"] ?? null);
        echo "\">

";
        // line 78
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "oldBrowserStatus"], "method")) {
            // line 79
            echo "<div class=\"old-browser\">
  <div class=\"ob-content\">
    <h2 class=\"ob-title\">";
            // line 81
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "oldBrowserTitle"], "method");
            echo "</h2>
    <span class=\"ob-text\">";
            // line 82
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "oldBrowserText"], "method");
            echo "</span>
    <div class=\"ob-links\">
      <a href=\"https://www.google.com/chrome/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 85
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "oldBrowserChrome"], "method");
            echo "\" alt=\"Chrome\" />
        <span class=\"ob-name\">Chrome</span>
      </a>
      <a href=\"https://www.mozilla.org/firefox/new/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 89
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "oldBrowserFirefox"], "method");
            echo "\" alt=\"Firefox\" />
        <span class=\"ob-name\">Firefox</span>
      </a>
      <a href=\"https://www.microsoft.com/en-us/windows/microsoft-edge\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 93
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "oldBrowserEdge"], "method");
            echo "\" alt=\"edge\" />
        <span class=\"ob-name\">Microsoft Edge</span>
      </a>
      <a href=\"https://www.opera.com/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 97
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "oldBrowserOpera"], "method");
            echo "\" alt=\"opera\" />
        <span class=\"ob-name\">Opera</span>
      </a>
      <a href=\"https://www.apple.com/lae/safari/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 101
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "oldBrowserSafari"], "method");
            echo "\" alt=\"safari\" />
        <span class=\"ob-name\">Safari on Mac</span>
      </a>
    </div>
  </div>
</div>
";
        }
        // line 108
        echo "
";
        // line 109
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")) {
            // line 110
            echo "<div class=\"mobile-container mobile-main-menu-container\">
  <div class=\"mobile-wrapper-header\">
    <span>";
            // line 112
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "headerMobileMenuTitle"], "method");
            echo "</span>
    ";
            // line 113
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileLangPosition"], "method") == "menu")) {
                // line 114
                echo "      <div class=\"language-currency top-menu\">
        <div class=\"mobile-currency-wrapper\">
            ";
                // line 116
                echo (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "hasClass", [0 => "mobile-header-active"], "method")) ? (($context["currency"] ?? null)) : (""));
                echo "
        </div>
        <div class=\"mobile-language-wrapper\">
            ";
                // line 119
                echo (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "hasClass", [0 => "mobile-header-active"], "method")) ? (($context["language"] ?? null)) : (""));
                echo "
        </div>
      </div>
    ";
            }
            // line 123
            echo "    <a class=\"x\"></a>
  </div>
  <div class=\"mobile-main-menu-wrapper\">
    ";
            // line 126
            echo ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPhone", [], "method") || ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isTablet", [], "method") && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileHeaderOn"], "method") == "tablet")))) ? ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobile_main_menu"], "method")) : (""));
            echo "
  </div>
</div>

<div class=\"mobile-container mobile-filter-container\">
  <div class=\"mobile-wrapper-header\"></div>
  <div class=\"mobile-filter-wrapper\"></div>
</div>

<div class=\"mobile-container mobile-cart-content-container\">
  <div class=\"mobile-wrapper-header\">
    <span>";
            // line 137
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "headerMobileCartTitle"], "method");
            echo "</span>
    <a class=\"x\"></a>
  </div>
  <div class=\"mobile-cart-content-wrapper cart-content\"></div>
</div>
";
        }
        // line 143
        echo "
";
        // line 144
        echo $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/layout", 1 => "popup"], "method");
        echo "

<div class=\"site-wrapper\">

  ";
        // line 148
        echo $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/layout", 1 => "header_notice"], "method");
        echo "

  ";
        // line 150
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")) {
            // line 151
            echo "  <header class=\"header-";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "headerType"], "method");
            echo "\">
    ";
            // line 152
            if (( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "hasClass", [0 => "mobile-header-active"], "method") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "headerType"], "method"))) {
                // line 153
                echo "      ";
                $this->loadTemplate((("journal3/template/journal3/headers/desktop/" . $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "headerType"], "method")) . ".twig"), "journal3/template/common/header.twig", 153)->display($context);
                // line 154
                echo "    ";
            }
            // line 155
            echo "    ";
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileHeaderType"], "method")) {
                // line 156
                echo "      ";
                $this->loadTemplate((("journal3/template/journal3/headers/mobile/header_mobile_" . $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileHeaderType"], "method")) . ".twig"), "journal3/template/common/header.twig", 156)->display($context);
                // line 157
                echo "    ";
            }
            // line 158
            echo "  </header>
  ";
        }
        // line 160
        echo "
  ";
        // line 161
        echo $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/layout", 1 => "fullscreen_slider"], "method");
        echo "
";
    }

    public function getTemplateName()
    {
        return "journal3/template/common/header.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  416 => 161,  413 => 160,  409 => 158,  406 => 157,  403 => 156,  400 => 155,  397 => 154,  394 => 153,  392 => 152,  387 => 151,  385 => 150,  380 => 148,  373 => 144,  370 => 143,  361 => 137,  347 => 126,  342 => 123,  335 => 119,  329 => 116,  325 => 114,  323 => 113,  319 => 112,  315 => 110,  313 => 109,  310 => 108,  300 => 101,  293 => 97,  286 => 93,  279 => 89,  272 => 85,  266 => 82,  262 => 81,  258 => 79,  256 => 78,  251 => 76,  248 => 75,  243 => 73,  241 => 72,  228 => 70,  224 => 69,  218 => 67,  216 => 66,  211 => 64,  208 => 63,  200 => 61,  196 => 60,  185 => 58,  181 => 57,  169 => 54,  163 => 52,  161 => 51,  157 => 50,  150 => 47,  143 => 44,  141 => 43,  139 => 42,  133 => 40,  131 => 39,  126 => 38,  121 => 36,  119 => 35,  105 => 32,  101 => 31,  99 => 30,  93 => 28,  91 => 27,  85 => 25,  83 => 24,  78 => 21,  76 => 20,  72 => 19,  68 => 18,  64 => 17,  46 => 12,  43 => 11,  32 => 2,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/common/header.twig", "");
    }
}
