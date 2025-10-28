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

/* journal3/template/journal3/headers/mobile/header_mobile_1.twig */
class __TwigTemplate_2ff7dff42fc3ee3c4112760091c9afff07b02d3c3c0c9640118a44922a187ff0 extends \Twig\Template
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
        echo "<div class=\"mobile-header mobile-default mobile-1\">
  <div class=\"mobile-top-bar\">
    <div class=\"mobile-top-menu-wrapper\">
      ";
        // line 4
        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobile_top_menu"], "method");
        echo "
    </div>
    ";
        // line 6
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileLangPosition"], "method") == "top")) {
            // line 7
            echo "    <div class=\"language-currency top-menu\">
      <div class=\"mobile-currency-wrapper\">
        ";
            // line 9
            echo (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "hasClass", [0 => "mobile-header-active"], "method")) ? (($context["currency"] ?? null)) : (""));
            echo "
      </div>
      <div class=\"mobile-language-wrapper\">
        ";
            // line 12
            echo (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "hasClass", [0 => "mobile-header-active"], "method")) ? (($context["language"] ?? null)) : (""));
            echo "
      </div>
    </div>
    ";
        }
        // line 16
        echo "  </div>
  <div class=\"mobile-bar sticky-bar\">
    <div class=\"mobile-logo-wrapper\">
      ";
        // line 19
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "hasClass", [0 => "mobile-header-active"], "method")) {
            // line 20
            echo "        <div id=\"logo\">
          ";
            // line 21
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "logo_src"], "method")) {
                // line 22
                echo "            <a href=\"";
                echo ($context["home"] ?? null);
                echo "\">
              <img src=\"";
                // line 23
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "logo_src"], "method");
                echo "\" ";
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "logo2x_src"], "method")) {
                    echo "srcset=\"";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "logo_src"], "method");
                    echo " 1x, ";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "logo2x_src"], "method");
                    echo " 2x\"";
                }
                echo " width=\"";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "logo_width"], "method");
                echo "\" height=\"";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "logo_height"], "method");
                echo "\" alt=\"";
                echo ($context["name"] ?? null);
                echo "\" title=\"";
                echo ($context["name"] ?? null);
                echo "\"/>
            </a>
          ";
            } else {
                // line 26
                echo "            <h1><a href=\"";
                echo ($context["home"] ?? null);
                echo "\">";
                echo ($context["name"] ?? null);
                echo "</a></h1>
          ";
            }
            // line 28
            echo "        </div>
      ";
        }
        // line 30
        echo "    </div>
    <div class=\"mobile-bar-group\">
      <div class=\"menu-trigger\"></div>
      ";
        // line 33
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileCustomMenuStatus1"], "method")) {
            // line 34
            echo "      <a class=\"mobile-custom-menu mobile-custom-menu-1\" href=\"";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileCustomMenuLink1.href"], "method");
            echo "\" ";
            echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileCustomMenuLink1.attrs"], "method")], "method");
            echo ">
        ";
            // line 35
            echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileCustomMenuLink1.name"], "method"), 1 => $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "cache", []), "update", [0 => $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileCustomMenuLink1.total"], "method")], "method"), 2 => $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileCustomMenuLink1.classes"], "method")], "method");
            echo "
      </a>
      ";
        }
        // line 38
        echo "      ";
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileCustomMenuStatus2"], "method")) {
            // line 39
            echo "      <a class=\"mobile-custom-menu mobile-custom-menu-2\" href=\"";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileCustomMenuLink2.href"], "method");
            echo "\" ";
            echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileCustomMenuLink2.attrs"], "method")], "method");
            echo ">
        ";
            // line 40
            echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileCustomMenuLink2.name"], "method"), 1 => $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "cache", []), "update", [0 => $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileCustomMenuLink2.total"], "method")], "method"), 2 => $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "mobileCustomMenuLink2.classes"], "method")], "method");
            echo "
      </a>
      ";
        }
        // line 43
        echo "      <div class=\"mobile-search-wrapper mini-search\">
        ";
        // line 44
        echo (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "hasClass", [0 => "mobile-header-active"], "method")) ? (($context["search"] ?? null)) : (""));
        echo "
      </div>
      <div class=\"mobile-cart-wrapper mini-cart\">
        ";
        // line 47
        echo (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "hasClass", [0 => "mobile-header-active"], "method")) ? (($context["cart"] ?? null)) : (""));
        echo "
      </div>
    </div>
  </div>
</div>
";
    }

    public function getTemplateName()
    {
        return "journal3/template/journal3/headers/mobile/header_mobile_1.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  155 => 47,  149 => 44,  146 => 43,  140 => 40,  133 => 39,  130 => 38,  124 => 35,  117 => 34,  115 => 33,  110 => 30,  106 => 28,  98 => 26,  76 => 23,  71 => 22,  69 => 21,  66 => 20,  64 => 19,  59 => 16,  52 => 12,  46 => 9,  42 => 7,  40 => 6,  35 => 4,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/headers/mobile/header_mobile_1.twig", "C:\\xampp7.3\\htdocs\\keramikaoutlet.at\\catalog\\view\\theme\\journal3\\template\\journal3\\headers\\mobile\\header_mobile_1.twig");
    }
}
