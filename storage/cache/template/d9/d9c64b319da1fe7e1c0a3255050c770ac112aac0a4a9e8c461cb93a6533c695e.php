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

/* journal3/template/journal3/headers/desktop/classic.twig */
class __TwigTemplate_791ab9c9bb03fad1aaf83167b82d0c4c52c3cd71f7a33cc36450178b641f0707 extends \Twig\Template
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
        echo "<div class=\"header header-classic header-lg\">
  <div class=\"top-bar navbar-nav\">
    ";
        // line 3
        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "desktop_top_menu"], "method");
        echo "
    ";
        // line 4
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "langPosition"], "method") == "top")) {
            // line 5
            echo "      <div class=\"language-currency top-menu\">
        <div class=\"desktop-language-wrapper\">
          ";
            // line 7
            echo ($context["language"] ?? null);
            echo "
        </div>
        <div class=\"desktop-currency-wrapper\">
          ";
            // line 10
            echo ($context["currency"] ?? null);
            echo "
        </div>
      </div>
    ";
        }
        // line 14
        echo "    <div class=\"third-menu\">";
        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "desktop_top_menu_3"], "method");
        echo "</div>
    ";
        // line 15
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "secondaryMenuPosition"], "method") == "top")) {
            // line 16
            echo "      <div class=\"top-menu secondary-menu\">";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "desktop_top_menu_2"], "method");
            echo "</div>
    ";
        }
        // line 18
        echo "  </div>
  <div class=\"mid-bar navbar-nav\">
    <div class=\"desktop-logo-wrapper\">
      <div id=\"logo\">
        ";
        // line 22
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "logo_src"], "method")) {
            // line 23
            echo "          <a href=\"";
            echo ($context["home"] ?? null);
            echo "\">
            <img src=\"";
            // line 24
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
            // line 27
            echo "          <h1><a href=\"";
            echo ($context["home"] ?? null);
            echo "\">";
            echo ($context["name"] ?? null);
            echo "</a></h1>
        ";
        }
        // line 29
        echo "      </div>
    </div>
    ";
        // line 31
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "headerMainMenu2Position"], "method") == "top")) {
            // line 32
            echo "      ";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "desktop_main_menu_2"], "method");
            echo "
    ";
        }
        // line 34
        echo "    <div class=\"desktop-search-wrapper full-search default-search-wrapper\">
      ";
        // line 35
        echo ($context["search"] ?? null);
        echo "
    </div>
    ";
        // line 37
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "langPosition"], "method") == "search")) {
            // line 38
            echo "      <div class=\"language-currency top-menu\">
        <div class=\"desktop-language-wrapper\">
          ";
            // line 40
            echo ($context["language"] ?? null);
            echo "
        </div>
        <div class=\"desktop-currency-wrapper\">
          ";
            // line 43
            echo ($context["currency"] ?? null);
            echo "
        </div>
      </div>
    ";
        }
        // line 47
        echo "    <div class=\"classic-cart-wrapper\">
        ";
        // line 48
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "secondaryMenuPosition"], "method") == "cart")) {
            // line 49
            echo "          <div class=\"top-menu secondary-menu\">";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "desktop_top_menu_2"], "method");
            echo "</div>
        ";
        }
        // line 51
        echo "        ";
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "cartPosition"], "method") == "top")) {
            // line 52
            echo "          <div class=\"desktop-cart-wrapper default-cart-wrapper\">
              ";
            // line 53
            echo ($context["cart"] ?? null);
            echo "
          </div>
        ";
        }
        // line 56
        echo "    </div>
  </div>
  <div class=\"desktop-main-menu-wrapper menu-";
        // line 58
        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "headerMenuLayout"], "method");
        echo " ";
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "desktop_main_menu_2"], "method")) {
            echo "has-menu-2";
        }
        echo " navbar-nav\">
    ";
        // line 59
        echo (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "hasClass", [0 => "mobile-header-active"], "method")) ? ("") : ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "desktop_main_menu"], "method")));
        echo "
    ";
        // line 60
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "headerMainMenu2Position"], "method") == "menu")) {
            // line 61
            echo "    ";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "desktop_main_menu_2"], "method");
            echo "
    ";
        }
        // line 63
        echo "    ";
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "cartPosition"], "method") == "menu")) {
            // line 64
            echo "      <div class=\"desktop-cart-wrapper default-cart-wrapper\">
        ";
            // line 65
            echo ($context["cart"] ?? null);
            echo "
      </div>
    ";
        }
        // line 68
        echo "  </div>
</div>
";
    }

    public function getTemplateName()
    {
        return "journal3/template/journal3/headers/desktop/classic.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  211 => 68,  205 => 65,  202 => 64,  199 => 63,  193 => 61,  191 => 60,  187 => 59,  179 => 58,  175 => 56,  169 => 53,  166 => 52,  163 => 51,  157 => 49,  155 => 48,  152 => 47,  145 => 43,  139 => 40,  135 => 38,  133 => 37,  128 => 35,  125 => 34,  119 => 32,  117 => 31,  113 => 29,  105 => 27,  83 => 24,  78 => 23,  76 => 22,  70 => 18,  64 => 16,  62 => 15,  57 => 14,  50 => 10,  44 => 7,  40 => 5,  38 => 4,  34 => 3,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/headers/desktop/classic.twig", "C:\\xampp7.3\\htdocs\\keramikaoutlet.at\\catalog\\view\\theme\\journal3\\template\\journal3\\headers\\desktop\\classic.twig");
    }
}
