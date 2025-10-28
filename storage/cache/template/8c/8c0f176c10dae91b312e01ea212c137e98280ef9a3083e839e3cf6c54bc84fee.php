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

/* journal3/template/information/sitemap.twig */
class __TwigTemplate_31d46e43b02eb544cea320c08fd184923d108fca41bac8fc95fbac68ce6cb49c extends \Twig\Template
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
        echo ($context["header"] ?? null);
        echo "
<ul class=\"breadcrumb\">
  ";
        // line 3
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["breadcrumbs"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["breadcrumb"]) {
            // line 4
            echo "  <li><a href=\"";
            echo $this->getAttribute($context["breadcrumb"], "href", []);
            echo "\">";
            echo $this->getAttribute($context["breadcrumb"], "text", []);
            echo "</a></li>
  ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['breadcrumb'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 6
        echo "</ul>
";
        // line 7
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "pageTitlePosition"], "method") == "top")) {
            // line 8
            echo "  <h1 class=\"title page-title\"><span>";
            echo ($context["heading_title"] ?? null);
            echo "</span></h1>
";
        }
        // line 10
        echo $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/layout", 1 => "top"], "method");
        echo "
<div id=\"information-sitemap\" class=\"container\">
  <div class=\"row\">";
        // line 12
        echo ($context["column_left"] ?? null);
        echo "
    ";
        // line 13
        if ((($context["column_left"] ?? null) && ($context["column_right"] ?? null))) {
            // line 14
            echo "    ";
            $context["class"] = "col-sm-6";
            // line 15
            echo "    ";
        } elseif ((($context["column_left"] ?? null) || ($context["column_right"] ?? null))) {
            // line 16
            echo "    ";
            $context["class"] = "col-sm-9";
            // line 17
            echo "    ";
        } else {
            // line 18
            echo "    ";
            $context["class"] = "col-sm-12";
            // line 19
            echo "    ";
        }
        // line 20
        echo "    <div id=\"content\" class=\"";
        echo ($context["class"] ?? null);
        echo "\">
      ";
        // line 21
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "pageTitlePosition"], "method") == "default")) {
            // line 22
            echo "        <h1 class=\"title page-title\">";
            echo ($context["heading_title"] ?? null);
            echo "</h1>
      ";
        }
        // line 24
        echo "      ";
        echo ($context["content_top"] ?? null);
        echo "
      <div class=\"row\">
        <div class=\"col-sm-6\">
          <ul>
            ";
        // line 28
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["categories"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["category_1"]) {
            // line 29
            echo "            <li><a href=\"";
            echo $this->getAttribute($context["category_1"], "href", []);
            echo "\">";
            echo $this->getAttribute($context["category_1"], "name", []);
            echo "</a>
              ";
            // line 30
            if ($this->getAttribute($context["category_1"], "children", [])) {
                // line 31
                echo "              <ul>
                ";
                // line 32
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["category_1"], "children", []));
                foreach ($context['_seq'] as $context["_key"] => $context["category_2"]) {
                    // line 33
                    echo "                <li><a href=\"";
                    echo $this->getAttribute($context["category_2"], "href", []);
                    echo "\">";
                    echo $this->getAttribute($context["category_2"], "name", []);
                    echo "</a>
                  ";
                    // line 34
                    if ($this->getAttribute($context["category_2"], "children", [])) {
                        // line 35
                        echo "                  <ul>
                    ";
                        // line 36
                        $context['_parent'] = $context;
                        $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["category_2"], "children", []));
                        foreach ($context['_seq'] as $context["_key"] => $context["category_3"]) {
                            // line 37
                            echo "                    <li><a href=\"";
                            echo $this->getAttribute($context["category_3"], "href", []);
                            echo "\">";
                            echo $this->getAttribute($context["category_3"], "name", []);
                            echo "</a></li>
                    ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category_3'], $context['_parent'], $context['loop']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 39
                        echo "                  </ul>
                  ";
                    }
                    // line 41
                    echo "                </li>
                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category_2'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 43
                echo "              </ul>
              ";
            }
            // line 45
            echo "            </li>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category_1'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 47
        echo "          </ul>
        </div>
        <div class=\"col-sm-6\">
          <ul>
            <li><a href=\"";
        // line 51
        echo ($context["special"] ?? null);
        echo "\">";
        echo ($context["text_special"] ?? null);
        echo "</a></li>
            <li class=\"site-account\"><a href=\"";
        // line 52
        echo ($context["account"] ?? null);
        echo "\">";
        echo ($context["text_account"] ?? null);
        echo "</a>
              <ul>
                <li class=\"site-edit\"><a href=\"";
        // line 54
        echo ($context["edit"] ?? null);
        echo "\">";
        echo ($context["text_edit"] ?? null);
        echo "</a></li>
                <li class=\"site-pass\"><a href=\"";
        // line 55
        echo ($context["password"] ?? null);
        echo "\">";
        echo ($context["text_password"] ?? null);
        echo "</a></li>
                <li class=\"site-address\"><a href=\"";
        // line 56
        echo ($context["address"] ?? null);
        echo "\">";
        echo ($context["text_address"] ?? null);
        echo "</a></li>
                <li class=\"site-history\"><a href=\"";
        // line 57
        echo ($context["history"] ?? null);
        echo "\">";
        echo ($context["text_history"] ?? null);
        echo "</a></li>
                <li class=\"site-download\"><a href=\"";
        // line 58
        echo ($context["download"] ?? null);
        echo "\">";
        echo ($context["text_download"] ?? null);
        echo "</a></li>
              </ul>
            </li>
            <li><a href=\"";
        // line 61
        echo ($context["history"] ?? null);
        echo "\">";
        echo ($context["text_cart"] ?? null);
        echo "</a></li>
            <li><a href=\"";
        // line 62
        echo ($context["checkout"] ?? null);
        echo "\">";
        echo ($context["text_checkout"] ?? null);
        echo "</a></li>
            <li><a href=\"";
        // line 63
        echo ($context["search"] ?? null);
        echo "\">";
        echo ($context["text_search"] ?? null);
        echo "</a></li>
            <li>";
        // line 64
        echo ($context["text_information"] ?? null);
        echo "
              <ul>
                ";
        // line 66
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["informations"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["information"]) {
            // line 67
            echo "                <li><a href=\"";
            echo $this->getAttribute($context["information"], "href", []);
            echo "\">";
            echo $this->getAttribute($context["information"], "title", []);
            echo "</a></li>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['information'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 69
        echo "                <li><a href=\"";
        echo ($context["contact"] ?? null);
        echo "\">";
        echo ($context["text_contact"] ?? null);
        echo "</a></li>
              </ul>
            </li>
            ";
        // line 72
        $context["blog_sitemap"] = $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/blog/sitemap"], "method");
        // line 73
        echo "            ";
        if (($context["blog_sitemap"] ?? null)) {
            // line 74
            echo "              <li><a href=\"";
            echo $this->getAttribute(($context["blog_sitemap"] ?? null), "href", []);
            echo "\">";
            echo $this->getAttribute(($context["blog_sitemap"] ?? null), "name", []);
            echo "</a>
                ";
            // line 75
            if ($this->getAttribute(($context["blog_sitemap"] ?? null), "categories", [])) {
                // line 76
                echo "                  <ul>
                    ";
                // line 77
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable($this->getAttribute(($context["blog_sitemap"] ?? null), "categories", []));
                foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
                    // line 78
                    echo "                      <li><a href=\"";
                    echo $this->getAttribute($context["category"], "href", []);
                    echo "\">";
                    echo $this->getAttribute($context["category"], "name", []);
                    echo "</a></li>
                    ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 80
                echo "                  </ul>
                ";
            }
            // line 82
            echo "              </li>
            ";
        }
        // line 84
        echo "          </ul>
        </div>
      </div>
      ";
        // line 87
        echo ($context["content_bottom"] ?? null);
        echo "</div>
    ";
        // line 88
        echo ($context["column_right"] ?? null);
        echo "</div>
</div>
";
        // line 90
        echo ($context["footer"] ?? null);
        echo "
";
    }

    public function getTemplateName()
    {
        return "journal3/template/information/sitemap.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  332 => 90,  327 => 88,  323 => 87,  318 => 84,  314 => 82,  310 => 80,  299 => 78,  295 => 77,  292 => 76,  290 => 75,  283 => 74,  280 => 73,  278 => 72,  269 => 69,  258 => 67,  254 => 66,  249 => 64,  243 => 63,  237 => 62,  231 => 61,  223 => 58,  217 => 57,  211 => 56,  205 => 55,  199 => 54,  192 => 52,  186 => 51,  180 => 47,  173 => 45,  169 => 43,  162 => 41,  158 => 39,  147 => 37,  143 => 36,  140 => 35,  138 => 34,  131 => 33,  127 => 32,  124 => 31,  122 => 30,  115 => 29,  111 => 28,  103 => 24,  97 => 22,  95 => 21,  90 => 20,  87 => 19,  84 => 18,  81 => 17,  78 => 16,  75 => 15,  72 => 14,  70 => 13,  66 => 12,  61 => 10,  55 => 8,  53 => 7,  50 => 6,  39 => 4,  35 => 3,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/information/sitemap.twig", "");
    }
}
