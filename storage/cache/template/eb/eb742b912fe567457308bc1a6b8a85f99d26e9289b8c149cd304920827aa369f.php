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

/* journal3/template/journal3/product_card.twig */
class __TwigTemplate_8e4c5f943f2e9038a9e71ef542e36b747d6e2dd92221f4ac1c92107e3070ced7 extends \Twig\Template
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
        $context["prefix"] = (((($context["display"] ?? null) == "grid")) ? ("ProductGrid") : ("ProductList"));
        // line 2
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
            // line 3
            echo "  ";
            $context["classes"] = $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ["out-of-stock" => ($this->getAttribute(            // line 4
$context["product"], "quantity", []) <= 0), "has-countdown" => $this->getAttribute(            // line 5
$context["product"], "date_end", []), "has-zero-price" =>  !$this->getAttribute(            // line 6
$context["product"], "price_value", []), "has-extra-button" => $this->getAttribute(            // line 7
$context["product"], "extra_buttons", [])]], "method");
            // line 9
            echo "  <div class=\"product-layout ";
            echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["product"], "classes", [])], "method");
            echo " ";
            echo ($context["classes"] ?? null);
            echo "\">
    <div class=\"product-thumb\">
      ";
            // line 11
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "NamePosition"), 1 => $context], "method") == "image")) {
                // line 12
                echo "        <div class=\"name\"><a href=\"";
                echo $this->getAttribute($context["product"], "href", []);
                echo "\">";
                echo $this->getAttribute($context["product"], "name", []);
                echo "</a></div>
      ";
            }
            // line 14
            echo "      <div class=\"image\">
        ";
            // line 15
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewStatus"], "method")) {
                // line 16
                echo "          <div class=\"quickview-button\">
            <a class=\"btn btn-quickview\" ";
                // line 17
                if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "QuickviewDisplay"), 1 => $context], "method") == "icon") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "QuickviewTooltipStatus"), 1 => $context], "method"))) {
                    echo "data-toggle=\"tooltip\" data-tooltip-class=\"";
                    echo ((($context["module_id"] ?? null)) ? ((("module-products-" . ($context["module_id"] ?? null)) . " module-products-grid")) : ("product-grid"));
                    echo " quickview-tooltip\" data-placement=\"";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "QuickviewTooltipPosition"), 1 => $context], "method");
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
            // line 20
            echo "
        <a href=\"";
            // line 21
            echo $this->getAttribute($context["product"], "href", []);
            echo "\" class=\"product-img ";
            if ($this->getAttribute($context["product"], "second_thumb", [])) {
                echo "has-second-image";
            }
            echo "\">
          <div>
            ";
            // line 23
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "performanceLazyLoadImagesStatus"], "method")) {
                // line 24
                echo "              <img src=\"";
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
                echo "\" class=\"img-responsive img-first lazyload\"/>
            ";
            } else {
                // line 26
                echo "              <img src=\"";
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
                echo "\" class=\"img-responsive img-first\"/>
            ";
            }
            // line 28
            echo "
            ";
            // line 29
            if ($this->getAttribute($context["product"], "second_thumb", [])) {
                // line 30
                echo "              ";
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "performanceLazyLoadImagesStatus"], "method")) {
                    // line 31
                    echo "                <img src=\"";
                    echo ($context["dummy_image"] ?? null);
                    echo "\" data-src=\"";
                    echo $this->getAttribute($context["product"], "second_thumb", []);
                    echo "\" ";
                    if ($this->getAttribute($context["product"], "second_thumb2x", [])) {
                        echo "data-srcset=\"";
                        echo $this->getAttribute($context["product"], "second_thumb", []);
                        echo " 1x, ";
                        echo $this->getAttribute($context["product"], "second_thumb2x", []);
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
                    echo "\" class=\"img-responsive img-second lazyload\"/>
              ";
                } else {
                    // line 33
                    echo "                <img src=\"";
                    echo $this->getAttribute($context["product"], "second_thumb", []);
                    echo "\" ";
                    if ($this->getAttribute($context["product"], "second_thumb2x", [])) {
                        echo "srcset=\"";
                        echo $this->getAttribute($context["product"], "second_thumb", []);
                        echo " 1x, ";
                        echo $this->getAttribute($context["product"], "second_thumb2x", []);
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
                    echo "\" class=\"img-responsive img-second\"/>
              ";
                }
                // line 35
                echo "            ";
            }
            // line 36
            echo "
          </div>
        </a>

        ";
            // line 40
            if ($this->getAttribute($context["product"], "labels", [])) {
                // line 41
                echo "          <div class=\"product-labels\">
            ";
                // line 42
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["product"], "labels", []));
                foreach ($context['_seq'] as $context["id"] => $context["label"]) {
                    // line 43
                    echo "              <span class=\"product-label product-label-";
                    echo $context["id"];
                    echo " product-label-";
                    echo $this->getAttribute($context["label"], "display", []);
                    echo "\"><b>";
                    echo $this->getAttribute($context["label"], "label", []);
                    echo "</b></span>
            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['id'], $context['label'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 45
                echo "          </div>
        ";
            }
            // line 47
            echo "
        ";
            // line 48
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "countdownStatus"], "method") && $this->getAttribute($context["product"], "date_end", []))) {
                // line 49
                echo "          <div class=\"countdown\" data-date=\"";
                echo $this->getAttribute($context["product"], "date_end", []);
                echo "\"></div>
        ";
            }
            // line 51
            echo "      </div>

      <div class=\"caption\">
        ";
            // line 54
            if (($this->getAttribute($context["product"], "stat1", []) || $this->getAttribute($context["product"], "stat2", []))) {
                // line 55
                echo "          <div class=\"stats\">
            ";
                // line 56
                if ($this->getAttribute($context["product"], "stat1", [])) {
                    // line 57
                    echo "              <span class=\"stat-1\"><span class=\"stats-label\">";
                    echo $this->getAttribute($this->getAttribute($context["product"], "stat1", []), "label", []);
                    echo ":</span> <span>";
                    echo $this->getAttribute($this->getAttribute($context["product"], "stat1", []), "text", []);
                    echo "</span></span>
            ";
                }
                // line 59
                echo "            ";
                if ($this->getAttribute($context["product"], "stat2", [])) {
                    // line 60
                    echo "              <span class=\"stat-2\"><span class=\"stats-label\">";
                    echo $this->getAttribute($this->getAttribute($context["product"], "stat2", []), "label", []);
                    echo ":</span> <span>";
                    echo $this->getAttribute($this->getAttribute($context["product"], "stat2", []), "text", []);
                    echo "</span></span>
            ";
                }
                // line 62
                echo "          </div>
        ";
            }
            // line 64
            echo "
        ";
            // line 65
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "NamePosition"), 1 => $context], "method") == "default")) {
                // line 66
                echo "          <div class=\"name\"><a href=\"";
                echo $this->getAttribute($context["product"], "href", []);
                echo "\">";
                echo $this->getAttribute($context["product"], "name", []);
                echo "</a></div>
        ";
            }
            // line 68
            echo "
        <div class=\"description\">";
            // line 69
            echo $this->getAttribute($context["product"], "description", []);
            echo "</div>

        ";
            // line 71
            if ($this->getAttribute($context["product"], "price", [])) {
                // line 72
                echo "          <div class=\"price\">
            <div>
              ";
                // line 74
                if ($this->getAttribute($context["product"], "special", [])) {
                    // line 75
                    echo "                <span class=\"price-new\">";
                    echo $this->getAttribute($context["product"], "special", []);
                    echo "</span> <span class=\"price-old\">";
                    echo $this->getAttribute($context["product"], "price", []);
                    echo "</span>
              ";
                } else {
                    // line 77
                    echo "                <span class=\"price-normal\">";
                    echo $this->getAttribute($context["product"], "price", []);
                    echo "</span>
              ";
                }
                // line 79
                echo "            </div>
            ";
                // line 80
                if ($this->getAttribute($context["product"], "tax", [])) {
                    // line 81
                    echo "              <span class=\"price-tax\">";
                    echo ($context["text_tax"] ?? null);
                    echo $this->getAttribute($context["product"], "tax", []);
                    echo "</span>
            ";
                }
                // line 83
                echo "          </div>
        ";
            }
            // line 85
            echo "
        ";
            // line 86
            if ($this->getAttribute($context["product"], "rating", [])) {
                // line 87
                echo "          <div class=\"rating ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "RatingPosition"), 1 => $context], "method") == "hover")) {
                    echo "rating-hover";
                }
                echo "\">
            <div class=\"rating-stars\">
              ";
                // line 89
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(range(1, 5));
                foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                    // line 90
                    echo "                ";
                    if (($this->getAttribute($context["product"], "rating", []) < $context["i"])) {
                        // line 91
                        echo "                  <span class=\"fa fa-stack\"><i class=\"fa fa-star-o fa-stack-2x\"></i></span>
                ";
                    } else {
                        // line 93
                        echo "                  <span class=\"fa fa-stack\"><i class=\"fa fa-star fa-stack-2x\"></i><i class=\"fa fa-star-o fa-stack-2x\"></i></span>
                ";
                    }
                    // line 95
                    echo "              ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 96
                echo "            </div>
          </div>
        ";
            } else {
                // line 99
                echo "          <div class=\"rating no-rating ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "RatingPosition"), 1 => $context], "method") == "hover")) {
                    echo "rating-hover";
                }
                echo "\">
            <div class=\"rating-stars\">
              ";
                // line 101
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(range(1, 5));
                foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                    // line 102
                    echo "                ";
                    if (($this->getAttribute($context["product"], "rating", []) < $context["i"])) {
                        // line 103
                        echo "                  <span class=\"fa fa-stack\"><i class=\"fa fa-star-o fa-stack-2x\"></i></span>
                ";
                    } else {
                        // line 105
                        echo "                  <span class=\"fa fa-stack\"><i class=\"fa fa-star fa-stack-2x\"></i><i class=\"fa fa-star-o fa-stack-2x\"></i></span>
                ";
                    }
                    // line 107
                    echo "              ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 108
                echo "            </div>
          </div>
        ";
            }
            // line 111
            echo "
        ";
            // line 112
            if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCartStatus"], "method") || $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogWishlistStatus"], "method")) || $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCompareStatus"], "method"))) {
                // line 113
                echo "        <div class=\"buttons-wrapper\">
          <div class=\"button-group\">
            ";
                // line 115
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCartStatus"], "method")) {
                    // line 116
                    echo "            <div class=\"cart-group\">
              <div class=\"stepper\">
                <input type=\"text\" name=\"quantity\" value=\"";
                    // line 118
                    echo $this->getAttribute($context["product"], "minimum", []);
                    echo "\" data-minimum=\"";
                    echo $this->getAttribute($context["product"], "minimum", []);
                    echo "\" class=\"form-control\"/>
                <input type=\"hidden\" name=\"product_id\" value=\"";
                    // line 119
                    echo $this->getAttribute($context["product"], "product_id", []);
                    echo "\"/>
                <span>
                <i class=\"fa fa-angle-up\"></i>
                <i class=\"fa fa-angle-down\"></i>
              </span>
              </div>
              <a class=\"btn btn-cart\" ";
                    // line 125
                    if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "CartDisplay"), 1 => $context], "method") == "icon") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "CartTooltipStatus"), 1 => $context], "method"))) {
                        echo " data-toggle=\"tooltip\" data-tooltip-class=\"";
                        echo ((($context["module_id"] ?? null)) ? ((("module-products-" . ($context["module_id"] ?? null)) . " module-products-grid")) : ("product-grid"));
                        echo " cart-tooltip\" data-placement=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "CartTooltipPosition"), 1 => $context], "method");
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
            </div>
            ";
                }
                // line 128
                echo "
            ";
                // line 129
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogWishlistStatus"], "method") || $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCompareStatus"], "method"))) {
                    // line 130
                    echo "            <div class=\"wish-group\">
              ";
                    // line 131
                    if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogWishlistStatus"], "method")) {
                        // line 132
                        echo "              <a class=\"btn btn-wishlist\" ";
                        if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "WishlistDisplay"), 1 => $context], "method") == "icon") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "WishlistTooltipStatus"), 1 => $context], "method"))) {
                            echo " data-toggle=\"tooltip\" data-tooltip-class=\"";
                            echo ((($context["module_id"] ?? null)) ? ((("module-products-" . ($context["module_id"] ?? null)) . " module-products-grid")) : ("product-grid"));
                            echo " wishlist-tooltip\" data-placement=\"";
                            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "WishlistTooltipPosition"), 1 => $context], "method");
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
                    // line 134
                    echo "
              ";
                    // line 135
                    if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCompareStatus"], "method")) {
                        // line 136
                        echo "              <a class=\"btn btn-compare\" ";
                        if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "CompareDisplay"), 1 => $context], "method") == "icon") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "CompareTooltipStatus"), 1 => $context], "method"))) {
                            echo " data-toggle=\"tooltip\" data-tooltip-class=\"";
                            echo ((($context["module_id"] ?? null)) ? ((("module-products-" . ($context["module_id"] ?? null)) . " module-products-grid")) : ("product-grid"));
                            echo " compare-tooltip\" data-placement=\"";
                            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "CompareTooltipPosition"), 1 => $context], "method");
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
                    // line 138
                    echo "            </div>
            ";
                }
                // line 140
                echo "          </div>
        </div>
        ";
            }
            // line 143
            echo "
        ";
            // line 144
            if ($this->getAttribute($context["product"], "extra_buttons", [])) {
                // line 145
                echo "          <div class=\"extra-group\">
            <div>
              ";
                // line 147
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["product"], "extra_buttons", []));
                $context['loop'] = [
                  'parent' => $context['_parent'],
                  'index0' => 0,
                  'index'  => 1,
                  'first'  => true,
                ];
                if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                    $length = count($context['_seq']);
                    $context['loop']['revindex0'] = $length - 1;
                    $context['loop']['revindex'] = $length;
                    $context['loop']['length'] = $length;
                    $context['loop']['last'] = 1 === $length;
                }
                foreach ($context['_seq'] as $context["id"] => $context["extra_button"]) {
                    // line 148
                    echo "                <a class=\"btn btn-extra btn-extra-";
                    echo $context["id"];
                    echo "\"
                  ";
                    // line 149
                    if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => ((($context["prefix"] ?? null) . "ExtraButtonDisplay") . $this->getAttribute($context["loop"], "index", [])), 1 => $context], "method") == "icon") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "ExtraButtonTooltipStatus"), 1 => $context], "method"))) {
                        echo " data-toggle=\"tooltip\" data-tooltip-class=\"";
                        echo ((($context["module_id"] ?? null)) ? ((("module-products-" . ($context["module_id"] ?? null)) . " module-products-grid")) : ("product-grid"));
                        echo " extra-tooltip\" data-placement=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getIn", [0 => (($context["prefix"] ?? null) . "ExtraButtonTooltipPosition"), 1 => $context], "method");
                        echo "\" title=\"";
                        echo $this->getAttribute($context["extra_button"], "label", []);
                        echo "\" ";
                    }
                    // line 150
                    echo "                  ";
                    if (($this->getAttribute($context["extra_button"], "action", []) == "quickbuy")) {
                        echo "onclick=\"cart.add('";
                        echo $this->getAttribute($context["product"], "product_id", []);
                        echo "', \$(this).closest('.product-thumb').find('.button-group input[name=\\'quantity\\']').val(), true);\"";
                    }
                    // line 151
                    echo "                  ";
                    if ((($this->getAttribute($context["extra_button"], "action", []) == "link") && $this->getAttribute($this->getAttribute($context["extra_button"], "link", []), "href", []))) {
                        echo "href=\"";
                        echo $this->getAttribute($this->getAttribute($context["extra_button"], "link", []), "href", []);
                        echo "\" ";
                        echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute($context["extra_button"], "link", [])], "method");
                        echo " data-product_id=\"";
                        echo $this->getAttribute($context["product"], "product_id", []);
                        echo "\" data-product_url=\"";
                        echo $this->getAttribute($context["product"], "href", []);
                        echo "\"";
                    }
                    // line 152
                    echo "                   data-loading-text=\"<span class='btn-text'>";
                    echo $this->getAttribute($context["extra_button"], "label", []);
                    echo "</span>\">
                  <span class=\"btn-text\">";
                    // line 153
                    echo $this->getAttribute($context["extra_button"], "label", []);
                    echo "</span>
                </a>
              ";
                    ++$context['loop']['index0'];
                    ++$context['loop']['index'];
                    $context['loop']['first'] = false;
                    if (isset($context['loop']['length'])) {
                        --$context['loop']['revindex0'];
                        --$context['loop']['revindex'];
                        $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                    }
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['id'], $context['extra_button'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 156
                echo "            </div>
          </div>
        ";
            }
            // line 159
            echo "      </div>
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
        return "journal3/template/journal3/product_card.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  612 => 159,  607 => 156,  590 => 153,  585 => 152,  572 => 151,  565 => 150,  555 => 149,  550 => 148,  533 => 147,  529 => 145,  527 => 144,  524 => 143,  519 => 140,  515 => 138,  497 => 136,  495 => 135,  492 => 134,  474 => 132,  472 => 131,  469 => 130,  467 => 129,  464 => 128,  444 => 125,  435 => 119,  429 => 118,  425 => 116,  423 => 115,  419 => 113,  417 => 112,  414 => 111,  409 => 108,  403 => 107,  399 => 105,  395 => 103,  392 => 102,  388 => 101,  380 => 99,  375 => 96,  369 => 95,  365 => 93,  361 => 91,  358 => 90,  354 => 89,  346 => 87,  344 => 86,  341 => 85,  337 => 83,  330 => 81,  328 => 80,  325 => 79,  319 => 77,  311 => 75,  309 => 74,  305 => 72,  303 => 71,  298 => 69,  295 => 68,  287 => 66,  285 => 65,  282 => 64,  278 => 62,  270 => 60,  267 => 59,  259 => 57,  257 => 56,  254 => 55,  252 => 54,  247 => 51,  241 => 49,  239 => 48,  236 => 47,  232 => 45,  219 => 43,  215 => 42,  212 => 41,  210 => 40,  204 => 36,  201 => 35,  179 => 33,  155 => 31,  152 => 30,  150 => 29,  147 => 28,  125 => 26,  101 => 24,  99 => 23,  90 => 21,  87 => 20,  69 => 17,  66 => 16,  64 => 15,  61 => 14,  53 => 12,  51 => 11,  43 => 9,  41 => 7,  40 => 6,  39 => 5,  38 => 4,  36 => 3,  32 => 2,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/product_card.twig", "C:\\xampp7.3\\htdocs\\keramikaoutlet.at\\catalog\\view\\theme\\journal3\\template\\journal3\\product_card.twig");
    }
}
