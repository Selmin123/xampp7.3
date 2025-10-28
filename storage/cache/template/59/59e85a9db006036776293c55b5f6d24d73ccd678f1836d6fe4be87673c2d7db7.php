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

/* journal3/template/product/compare.twig */
class __TwigTemplate_d81f69ba10f4c34977baf5bcb4b22eaa725ae4d05ac254e39e5e0532eb166fb9 extends \Twig\Template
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
<div id=\"product-compare\" class=\"container\">
  ";
        // line 12
        if (($context["success"] ?? null)) {
            // line 13
            echo "  <div class=\"alert alert-success alert-dismissible\"><i class=\"fa fa-check-circle\"></i> ";
            echo ($context["success"] ?? null);
            echo "
    <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>
  </div>
  ";
        }
        // line 17
        echo "  <div class=\"row\">";
        echo ($context["column_left"] ?? null);
        echo "
    ";
        // line 18
        if ((($context["column_left"] ?? null) && ($context["column_right"] ?? null))) {
            // line 19
            echo "    ";
            $context["class"] = "col-sm-6";
            // line 20
            echo "    ";
        } elseif ((($context["column_left"] ?? null) || ($context["column_right"] ?? null))) {
            // line 21
            echo "    ";
            $context["class"] = "col-sm-9";
            // line 22
            echo "    ";
        } else {
            // line 23
            echo "    ";
            $context["class"] = "col-sm-12";
            // line 24
            echo "    ";
        }
        // line 25
        echo "    <div id=\"content\" class=\"";
        echo ($context["class"] ?? null);
        echo "\">
      ";
        // line 26
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "pageTitlePosition"], "method") == "default")) {
            // line 27
            echo "        <h1 class=\"title page-title\">";
            echo ($context["heading_title"] ?? null);
            echo "</h1>
      ";
        }
        // line 29
        echo "      ";
        echo ($context["content_top"] ?? null);
        echo "
      ";
        // line 30
        if (($context["products"] ?? null)) {
            // line 31
            echo "        <div class=\"table-responsive\">
          <table class=\"table table-bordered\">
            <thead>
            <tr>
              <td colspan=\"";
            // line 35
            echo (twig_length_filter($this->env, ($context["products"] ?? null)) + 1);
            echo "\"><strong>";
            echo ($context["text_product"] ?? null);
            echo "</strong></td>
            </tr>
            </thead>
            <tbody>
            <tr class=\"compare-name\">
              <td>";
            // line 40
            echo ($context["text_name"] ?? null);
            echo "</td>
              ";
            // line 41
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 42
                echo "                <td><a href=\"";
                echo $this->getAttribute($context["product"], "href", []);
                echo "\"><strong>";
                echo $this->getAttribute($context["product"], "name", []);
                echo "</strong></a></td>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 43
            echo " </tr>
            <tr class=\"compare-image\">
              <td>";
            // line 45
            echo ($context["text_image"] ?? null);
            echo "</td>
              ";
            // line 46
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 47
                echo "                <td class=\"text-left\">";
                if ($this->getAttribute($context["product"], "thumb", [])) {
                    echo " <img src=\"";
                    echo $this->getAttribute($context["product"], "thumb", []);
                    echo "\" alt=\"";
                    echo $this->getAttribute($context["product"], "name", []);
                    echo "\" title=\"";
                    echo $this->getAttribute($context["product"], "name", []);
                    echo "\" class=\"img-thumbnail\" /> ";
                }
                echo "</td>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 48
            echo " </tr>
            <tr class=\"compare-price\">
              <td>";
            // line 50
            echo ($context["text_price"] ?? null);
            echo "</td>
              ";
            // line 51
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 52
                echo "                ";
                $context["classes"] = $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ["has-zero-price" =>  !$this->getAttribute(                // line 53
$context["product"], "price_value", [])]], "method");
                // line 55
                echo "                <td class=\"";
                echo ($context["classes"] ?? null);
                echo "\">";
                if ($this->getAttribute($context["product"], "price", [])) {
                    // line 56
                    echo "                    ";
                    if ( !$this->getAttribute($context["product"], "special", [])) {
                        // line 57
                        echo "                      ";
                        echo $this->getAttribute($context["product"], "price", []);
                        echo "
                    ";
                    } else {
                        // line 58
                        echo " <strike>";
                        echo $this->getAttribute($context["product"], "price", []);
                        echo "</strike> ";
                        echo $this->getAttribute($context["product"], "special", []);
                        echo "
                    ";
                    }
                    // line 60
                    echo "                  ";
                }
                echo "</td>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 61
            echo " </tr>
            <tr class=\"compare-model\">
              <td>";
            // line 63
            echo ($context["text_model"] ?? null);
            echo "</td>
              ";
            // line 64
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 65
                echo "                <td>";
                echo $this->getAttribute($context["product"], "model", []);
                echo "</td>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 66
            echo " </tr>
            <tr class=\"compare-manufacturer\">
              <td>";
            // line 68
            echo ($context["text_manufacturer"] ?? null);
            echo "</td>
              ";
            // line 69
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 70
                echo "                <td>";
                echo $this->getAttribute($context["product"], "manufacturer", []);
                echo "</td>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 71
            echo " </tr>
            <tr class=\"compare-availability\">
              <td>";
            // line 73
            echo ($context["text_availability"] ?? null);
            echo "</td>
              ";
            // line 74
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 75
                echo "                <td>";
                echo $this->getAttribute($context["product"], "availability", []);
                echo "</td>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 76
            echo " </tr>
            ";
            // line 77
            if (($context["review_status"] ?? null)) {
                // line 78
                echo "              <tr class=\"compare-rating\">
                <td>";
                // line 79
                echo ($context["text_rating"] ?? null);
                echo "</td>
                ";
                // line 80
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                    // line 81
                    echo "                  <td class=\"rating\"> ";
                    $context['_parent'] = $context;
                    $context['_seq'] = twig_ensure_traversable(range(1, 5));
                    foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                        // line 82
                        echo "                      ";
                        if (($this->getAttribute($context["product"], "rating", []) < $context["i"])) {
                            echo " <span class=\"fa fa-stack\"><i class=\"fa fa-star-o fa-stack-2x\"></i></span> ";
                        } else {
                            echo " <span class=\"fa fa-stack\"><i class=\"fa fa-star fa-stack-2x\"></i><i class=\"fa fa-star-o fa-stack-2x\"></i></span> ";
                        }
                        // line 83
                        echo "                    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    echo " <br />
                    ";
                    // line 84
                    echo $this->getAttribute($context["product"], "reviews", []);
                    echo "</td>
                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 85
                echo " </tr>
            ";
            }
            // line 87
            echo "            <tr class=\"compare-summary\">
              <td>";
            // line 88
            echo ($context["text_summary"] ?? null);
            echo "</td>
              ";
            // line 89
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 90
                echo "                <td class=\"description\">";
                echo $this->getAttribute($context["product"], "description", []);
                echo "</td>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 91
            echo " </tr>
            <tr class=\"compare-weight\">
              <td>";
            // line 93
            echo ($context["text_weight"] ?? null);
            echo "</td>
              ";
            // line 94
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 95
                echo "                <td>";
                echo $this->getAttribute($context["product"], "weight", []);
                echo "</td>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 96
            echo " </tr>
            <tr class=\"compare-dimensions\">
              <td>";
            // line 98
            echo ($context["text_dimension"] ?? null);
            echo "</td>
              ";
            // line 99
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 100
                echo "                <td>";
                echo $this->getAttribute($context["product"], "length", []);
                echo " x ";
                echo $this->getAttribute($context["product"], "width", []);
                echo " x ";
                echo $this->getAttribute($context["product"], "height", []);
                echo "</td>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 101
            echo " </tr>
            </tbody>

            ";
            // line 104
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["attribute_groups"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["attribute_group"]) {
                // line 105
                echo "              <thead>
              <tr>
                <td colspan=\"";
                // line 107
                echo (twig_length_filter($this->env, ($context["products"] ?? null)) + 1);
                echo "\"><strong>";
                echo $this->getAttribute($context["attribute_group"], "name", []);
                echo "</strong></td>
              </tr>
              </thead>
              ";
                // line 110
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["attribute_group"], "attribute", []));
                foreach ($context['_seq'] as $context["key"] => $context["attribute"]) {
                    // line 111
                    echo "                <tbody>
                <tr>
                  <td>";
                    // line 113
                    echo $this->getAttribute($context["attribute"], "name", []);
                    echo "</td>
                  ";
                    // line 114
                    $context['_parent'] = $context;
                    $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
                    foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                        // line 115
                        echo "                    ";
                        if ($this->getAttribute($this->getAttribute($context["product"], "attribute", []), $context["key"], [], "array")) {
                            // line 116
                            echo "                      <td> ";
                            echo $this->getAttribute($this->getAttribute($context["product"], "attribute", []), $context["key"], [], "array");
                            echo "</td>
                    ";
                        } else {
                            // line 118
                            echo "                      <td></td>
                    ";
                        }
                        // line 120
                        echo "                  ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 121
                    echo "                </tr>
                </tbody>
              ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['key'], $context['attribute'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 124
                echo "            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['attribute_group'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 125
            echo "            <tfoot>
            <tr>
              <td></td>
              ";
            // line 128
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 129
                echo "                ";
                $context["classes"] = $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ["has-zero-price" =>  !$this->getAttribute(                // line 130
$context["product"], "price_value", []), "out-of-stock" => (                // line 131
($context["product_quantity"] ?? null) <= 0)]], "method");
                // line 133
                echo "                <td class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["product"], "classes", [])], "method");
                echo " ";
                echo ($context["classes"] ?? null);
                echo "\">
                  <div class=\"compare-buttons\">
                    ";
                // line 135
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCartStatus"], "method")) {
                    // line 136
                    echo "                    <button class=\"btn btn-primary btn-cart\" onclick=\"cart.add('";
                    echo $this->getAttribute($context["product"], "product_id", []);
                    echo "', '";
                    echo $this->getAttribute($context["product"], "minimum", []);
                    echo "');\" ><span>";
                    echo ($context["button_cart"] ?? null);
                    echo "</span></button>
                    ";
                }
                // line 138
                echo "                    <a href=\"";
                echo $this->getAttribute($context["product"], "remove", []);
                echo "\" class=\"btn btn-danger btn-remove\"><span>";
                echo ($context["button_remove"] ?? null);
                echo "</span></a>
                  </div>
                </td>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 141
            echo " </tr></tfoot>
          </table>
        </div>
      ";
        } else {
            // line 145
            echo "      <p>";
            echo ($context["text_empty"] ?? null);
            echo "</p>
      <div class=\"buttons\">
        <div class=\"pull-right\"><a href=\"";
            // line 147
            echo ($context["continue"] ?? null);
            echo "\" class=\"btn btn-default\"><span>";
            echo ($context["button_continue"] ?? null);
            echo "</span></a></div>
      </div>
      ";
        }
        // line 150
        echo "      ";
        echo ($context["content_bottom"] ?? null);
        echo "</div>
    ";
        // line 151
        echo ($context["column_right"] ?? null);
        echo "</div>
</div>
";
        // line 153
        echo ($context["footer"] ?? null);
        echo " 
";
    }

    public function getTemplateName()
    {
        return "journal3/template/product/compare.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  556 => 153,  551 => 151,  546 => 150,  538 => 147,  532 => 145,  526 => 141,  513 => 138,  503 => 136,  501 => 135,  493 => 133,  491 => 131,  490 => 130,  488 => 129,  484 => 128,  479 => 125,  473 => 124,  465 => 121,  459 => 120,  455 => 118,  449 => 116,  446 => 115,  442 => 114,  438 => 113,  434 => 111,  430 => 110,  422 => 107,  418 => 105,  414 => 104,  409 => 101,  396 => 100,  392 => 99,  388 => 98,  384 => 96,  375 => 95,  371 => 94,  367 => 93,  363 => 91,  354 => 90,  350 => 89,  346 => 88,  343 => 87,  339 => 85,  331 => 84,  323 => 83,  316 => 82,  311 => 81,  307 => 80,  303 => 79,  300 => 78,  298 => 77,  295 => 76,  286 => 75,  282 => 74,  278 => 73,  274 => 71,  265 => 70,  261 => 69,  257 => 68,  253 => 66,  244 => 65,  240 => 64,  236 => 63,  232 => 61,  223 => 60,  215 => 58,  209 => 57,  206 => 56,  201 => 55,  199 => 53,  197 => 52,  193 => 51,  189 => 50,  185 => 48,  168 => 47,  164 => 46,  160 => 45,  156 => 43,  145 => 42,  141 => 41,  137 => 40,  127 => 35,  121 => 31,  119 => 30,  114 => 29,  108 => 27,  106 => 26,  101 => 25,  98 => 24,  95 => 23,  92 => 22,  89 => 21,  86 => 20,  83 => 19,  81 => 18,  76 => 17,  68 => 13,  66 => 12,  61 => 10,  55 => 8,  53 => 7,  50 => 6,  39 => 4,  35 => 3,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/product/compare.twig", "");
    }
}
