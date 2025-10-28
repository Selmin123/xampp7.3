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

/* journal3/template/journal3/side_products.twig */
class __TwigTemplate_98345ae9cd561ef6f85cb0fadf1d7dd932530e4474b5fd3d2c002ae60d1a1362 extends \Twig\Template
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
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
            // line 2
            echo "  ";
            $context["classes"] = $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ["out-of-stock" =>  !$this->getAttribute(            // line 3
$context["product"], "quantity", []), "has-zero-price" =>  !$this->getAttribute(            // line 4
$context["product"], "price_value", [])]], "method");
            // line 6
            echo "  <div class=\"product-layout ";
            echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["product"], "classes", [])], "method");
            echo " ";
            echo ($context["classes"] ?? null);
            echo "\">
    <div class=\"side-product\">
      <div class=\"image\">
        <a href=\"";
            // line 9
            echo $this->getAttribute($context["product"], "href", []);
            echo "\" class=\"product-img\">
          ";
            // line 10
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "performanceLazyLoadImagesStatus"], "method")) {
                // line 11
                echo "            <img src=\"";
                echo ($context["dummy_image"] ?? null);
                echo "\" data-src=\"";
                echo $this->getAttribute($context["product"], "thumb", []);
                echo "\" ";
                if ($this->getAttribute($context["product"], "thumb2x", [])) {
                    echo "data-srcset=\"";
                    echo $this->getAttribute($context["product"], "thumb", []);
                    echo " 1x, ";
                    echo $this->getAttribute($context["product"], "thumb2x", []);
                    echo " 2x\" ";
                }
                echo " width=\"";
                echo ($context["image_width"] ?? null);
                echo "\" height=\"";
                echo ($context["image_height"] ?? null);
                echo "\" alt=\"";
                echo $this->getAttribute($context["product"], "name", []);
                echo "\" title=\"";
                echo $this->getAttribute($context["product"], "name", []);
                echo "\" class=\"img-first lazyload\"/>
          ";
            } else {
                // line 13
                echo "            <img src=\"";
                echo $this->getAttribute($context["product"], "thumb", []);
                echo "\" ";
                if ($this->getAttribute($context["product"], "thumb2x", [])) {
                    echo "srcset=\"";
                    echo $this->getAttribute($context["product"], "thumb", []);
                    echo " 1x, ";
                    echo $this->getAttribute($context["product"], "thumb2x", []);
                    echo " 2x\" ";
                }
                echo " width=\"";
                echo ($context["image_width"] ?? null);
                echo "\" height=\"";
                echo ($context["image_height"] ?? null);
                echo "\" alt=\"";
                echo $this->getAttribute($context["product"], "name", []);
                echo "\" title=\"";
                echo $this->getAttribute($context["product"], "name", []);
                echo "\" class=\"img-first\"/>
          ";
            }
            // line 15
            echo "        </a>

        ";
            // line 17
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewStatus"], "method")) {
                // line 18
                echo "          <div class=\"quickview-button\">
            <a class=\"btn btn-quickview\" ";
                // line 19
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => "SideProductQuickviewTooltipStatus", 1 => $context], "method")) {
                    echo "data-toggle=\"tooltip\" data-tooltip-class=\"";
                    echo ("module-side_products-" . ($context["module_id"] ?? null));
                    echo " quickview-tooltip\" data-placement=\"";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => "SideProductQuickviewTooltipPosition", 1 => $context], "method");
                    echo "\" title=\"";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewText"], "method");
                    echo "\"";
                }
                echo " onclick=\"quickview('";
                echo $this->getAttribute($context["product"], "product_id", []);
                echo "')\"><span class=\"btn-text\">";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewText"], "method");
                echo "</span></a>
          </div>
        ";
            }
            // line 22
            echo "      </div>

      <div class=\"caption\">
        <div class=\"name\"><a href=\"";
            // line 25
            echo $this->getAttribute($context["product"], "href", []);
            echo "\">";
            echo $this->getAttribute($context["product"], "name", []);
            echo "</a></div>

        ";
            // line 27
            if ($this->getAttribute($context["product"], "price", [])) {
                // line 28
                echo "          <div class=\"price\">
            ";
                // line 29
                if ($this->getAttribute($context["product"], "special", [])) {
                    // line 30
                    echo "              <span class=\"price-new\">";
                    echo $this->getAttribute($context["product"], "special", []);
                    echo "</span> <span class=\"price-old\">";
                    echo $this->getAttribute($context["product"], "price", []);
                    echo "</span>
            ";
                } else {
                    // line 32
                    echo "              <span class=\"price-normal\">";
                    echo $this->getAttribute($context["product"], "price", []);
                    echo "</span>
            ";
                }
                // line 34
                echo "          </div>
          ";
                // line 35
                if ($this->getAttribute($context["product"], "tax", [])) {
                    // line 36
                    echo "            <div class=\"price-tax\">";
                    echo ($context["text_tax"] ?? null);
                    echo $this->getAttribute($context["product"], "tax", []);
                    echo "</div>
          ";
                }
                // line 38
                echo "        ";
            }
            // line 39
            echo "
        ";
            // line 40
            if ($this->getAttribute($context["product"], "rating", [])) {
                // line 41
                echo "          <div class=\"rating\">
            <div class=\"rating-stars\">
              ";
                // line 43
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(range(1, 5));
                foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                    // line 44
                    echo "                ";
                    if (($this->getAttribute($context["product"], "rating", []) < $context["i"])) {
                        // line 45
                        echo "                  <span class=\"fa fa-stack\"><i class=\"fa fa-star-o fa-stack-2x\"></i></span>
                ";
                    } else {
                        // line 47
                        echo "                  <span class=\"fa fa-stack\"><i class=\"fa fa-star fa-stack-2x\"></i><i class=\"fa fa-star-o fa-stack-2x\"></i></span>
                ";
                    }
                    // line 49
                    echo "              ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 50
                echo "            </div>
          </div>
        ";
            } else {
                // line 53
                echo "          <div class=\"rating no-rating\">
            <div class=\"rating-stars\">
              ";
                // line 55
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(range(1, 5));
                foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                    // line 56
                    echo "                ";
                    if (($this->getAttribute($context["product"], "rating", []) < $context["i"])) {
                        // line 57
                        echo "                  <span class=\"fa fa-stack\"><i class=\"fa fa-star-o fa-stack-2x\"></i></span>
                ";
                    } else {
                        // line 59
                        echo "                  <span class=\"fa fa-stack\"><i class=\"fa fa-star fa-stack-2x\"></i><i class=\"fa fa-star-o fa-stack-2x\"></i></span>
                ";
                    }
                    // line 61
                    echo "              ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 62
                echo "            </div>
          </div>
        ";
            }
            // line 65
            echo "
        ";
            // line 66
            if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCartStatus"], "method") || $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogWishlistStatus"], "method")) || $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCompareStatus"], "method"))) {
                // line 67
                echo "          <div class=\"button-group\">
            ";
                // line 68
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCartStatus"], "method")) {
                    // line 69
                    echo "              <a class=\"btn btn-cart\" ";
                    if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => "SideProductCartTooltipStatus", 1 => $context], "method")) {
                        echo " data-toggle=\"tooltip\" data-tooltip-class=\"";
                        echo ("module-side_products-" . ($context["module_id"] ?? null));
                        echo " cart-tooltip\" data-placement=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => "SideProductCartTooltipPosition", 1 => $context], "method");
                        echo "\" title=\"";
                        echo ($context["button_cart"] ?? null);
                        echo "\" ";
                    }
                    echo " onclick=\"cart.add('";
                    echo $this->getAttribute($context["product"], "product_id", []);
                    echo "', \$(this).closest('.product-thumb').find('.button-group input[name=\\'quantity\\']').val());\" data-loading-text=\"<span class='btn-text'>";
                    echo ($context["button_cart"] ?? null);
                    echo "</span>\"><span class=\"btn-text\">";
                    echo ($context["button_cart"] ?? null);
                    echo "</span></a>
            ";
                }
                // line 71
                echo "            ";
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogWishlistStatus"], "method")) {
                    // line 72
                    echo "              <a class=\"btn btn-wishlist\" ";
                    if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => "SideProductWishlistTooltipStatus", 1 => $context], "method")) {
                        echo " data-toggle=\"tooltip\" data-tooltip-class=\"";
                        echo ("module-side_products-" . ($context["module_id"] ?? null));
                        echo " wishlist-tooltip\" data-placement=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => "SideProductWishlistTooltipPosition", 1 => $context], "method");
                        echo "\" title=\"";
                        echo ($context["button_wishlist"] ?? null);
                        echo "\" ";
                    }
                    echo " onclick=\"wishlist.add('";
                    echo $this->getAttribute($context["product"], "product_id", []);
                    echo "')\"><span class=\"btn-text\">";
                    echo ($context["button_wishlist"] ?? null);
                    echo "</span></a>
            ";
                }
                // line 74
                echo "            ";
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCompareStatus"], "method")) {
                    // line 75
                    echo "              <a class=\"btn btn-compare\" ";
                    if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => "SideProductCompareTooltipStatus", 1 => $context], "method")) {
                        echo " data-toggle=\"tooltip\" data-tooltip-class=\"";
                        echo ("module-side_products-" . ($context["module_id"] ?? null));
                        echo " compare-tooltip\" data-placement=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => "SideProductCompareTooltipPosition", 1 => $context], "method");
                        echo "\" title=\"";
                        echo ($context["button_compare"] ?? null);
                        echo "\" ";
                    }
                    echo " onclick=\"compare.add('";
                    echo $this->getAttribute($context["product"], "product_id", []);
                    echo "')\"><span class=\"btn-text\">";
                    echo ($context["button_compare"] ?? null);
                    echo "</span></a>
            ";
                }
                // line 77
                echo "          </div>
        ";
            }
            // line 79
            echo "
      </div>
    </div>
  </div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
    }

    public function getTemplateName()
    {
        return "journal3/template/journal3/side_products.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  316 => 79,  312 => 77,  294 => 75,  291 => 74,  273 => 72,  270 => 71,  250 => 69,  248 => 68,  245 => 67,  243 => 66,  240 => 65,  235 => 62,  229 => 61,  225 => 59,  221 => 57,  218 => 56,  214 => 55,  210 => 53,  205 => 50,  199 => 49,  195 => 47,  191 => 45,  188 => 44,  184 => 43,  180 => 41,  178 => 40,  175 => 39,  172 => 38,  165 => 36,  163 => 35,  160 => 34,  154 => 32,  146 => 30,  144 => 29,  141 => 28,  139 => 27,  132 => 25,  127 => 22,  109 => 19,  106 => 18,  104 => 17,  100 => 15,  78 => 13,  54 => 11,  52 => 10,  48 => 9,  39 => 6,  37 => 4,  36 => 3,  34 => 2,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/side_products.twig", "C:\\xampp7.3\\htdocs\\keramikaoutlet.at\\catalog\\view\\theme\\journal3\\template\\journal3\\side_products.twig");
    }
}
