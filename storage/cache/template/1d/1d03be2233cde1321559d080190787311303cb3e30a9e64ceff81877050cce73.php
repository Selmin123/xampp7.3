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

/* journal3/template/journal3/module/blocks.twig */
class __TwigTemplate_300e9b8cb29f743bfecabf8de1fe9b3b3af378201ecadd4e1bb20f2ab5438ab2 extends \Twig\Template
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
        // line 36
        $context["self"] = $this;
        // line 37
        echo "<div class=\"";
        echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ($context["classes"] ?? null)], "method");
        echo "\">
  ";
        // line 38
        if (($context["title"] ?? null)) {
            // line 39
            echo "    <h3 class=\"title module-title\">";
            echo ($context["title"] ?? null);
            echo "</h3>
  ";
        }
        // line 41
        echo "  <div class=\"module-body\">
  ";
        // line 43
        echo "  ";
        if (((($context["display"] ?? null) == "grid") &&  !($context["carousel"] ?? null))) {
            // line 44
            echo "    ";
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 45
                echo "      <div class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "classes", [])], "method");
                echo "\">
        ";
                // line 46
                echo $context["self"]->getrenderBlocksItem($context["item"], $context);
                echo "
      </div>
    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 49
            echo "  ";
        }
        // line 50
        echo "  ";
        // line 51
        echo "  ";
        if (((($context["display"] ?? null) == "grid") && ($context["carousel"] ?? null))) {
            // line 52
            echo "    <div class=\"swiper\" data-items-per-row='";
            echo twig_jsonencode_filter(($context["itemsPerRow"] ?? null), twig_constant("JSON_FORCE_OBJECT"));
            echo "' data-options='";
            echo twig_jsonencode_filter(($context["carouselOptions"] ?? null), twig_constant("JSON_FORCE_OBJECT"));
            echo "'>
      <div class=\"swiper-container\" ";
            // line 53
            if ($this->getAttribute(($context["j3"] ?? null), "isRTL", [], "method")) {
                echo "dir=\"rtl\"";
            }
            echo ">
        <div class=\"swiper-wrapper\">
          ";
            // line 55
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 56
                echo "            <div class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "classes", [])], "method");
                echo "\">
              ";
                // line 57
                echo $context["self"]->getrenderBlocksItem($context["item"], $context);
                echo "
            </div>
          ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 60
            echo "        </div>
      </div>
      <div class=\"swiper-buttons\">
        <div class=\"swiper-button-prev\"></div>
        <div class=\"swiper-button-next\"></div>
      </div>
      <div class=\"swiper-pagination\"></div>
    </div>
  ";
        }
        // line 69
        echo "  ";
        // line 70
        echo "  ";
        if ((($context["display"] ?? null) == "tabs")) {
            // line 71
            echo "    <div class=\"tabs-container\">
      <ul class=\"nav nav-tabs\">
        ";
            // line 73
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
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
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 74
                echo "          <li class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "tab_classes", [])], "method");
                echo "\">
            ";
                // line 75
                if ($this->getAttribute($this->getAttribute($context["item"], "link", []), "href", [])) {
                    // line 76
                    echo "              <a href=\"";
                    echo $this->getAttribute($this->getAttribute($context["item"], "link", []), "href", []);
                    echo "\" ";
                    echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute($context["item"], "link", [])], "method");
                    echo ">";
                    echo $this->getAttribute($context["item"], "title", []);
                    echo "</a>
            ";
                } else {
                    // line 78
                    echo "              <a href=\"#";
                    echo ($context["id"] ?? null);
                    echo "-tab-";
                    echo $this->getAttribute($context["loop"], "index", []);
                    echo "\" data-toggle=\"tab\">";
                    echo $this->getAttribute($context["item"], "title", []);
                    echo "</a>
            ";
                }
                // line 80
                echo "          </li>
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
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 82
            echo "      </ul>
      <div class=\"tab-content\">
        ";
            // line 84
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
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
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 85
                echo "          ";
                if ( !$this->getAttribute($this->getAttribute($context["item"], "link", []), "href", [])) {
                    // line 86
                    echo "            <div class=\"";
                    echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "classes", [])], "method");
                    echo "\" id=\"";
                    echo ($context["id"] ?? null);
                    echo "-tab-";
                    echo $this->getAttribute($context["loop"], "index", []);
                    echo "\">
              ";
                    // line 87
                    echo $context["self"]->getrenderBlocksItem($context["item"], $context);
                    echo "
            </div>
          ";
                }
                // line 90
                echo "        ";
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
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 91
            echo "      </div>
    </div>
  ";
        }
        // line 94
        echo "  ";
        // line 95
        echo "  ";
        if ((($context["display"] ?? null) == "accordion")) {
            // line 96
            echo "    <div class=\"panel-group\" id=\"";
            echo ($context["id"] ?? null);
            echo "-collapse\">
      ";
            // line 97
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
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
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 98
                echo "        <div class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "classes", [])], "method");
                echo "\">
          <div class=\"panel-heading\">
            <h4 class=\"panel-title\">
              <a href=\"#";
                // line 101
                echo ($context["id"] ?? null);
                echo "-collapse-";
                echo $this->getAttribute($context["loop"], "index", []);
                echo "\" class=\"accordion-toggle collapsed\" data-toggle=\"collapse\" data-parent=\"#";
                echo ($context["id"] ?? null);
                echo "-collapse\" aria-expanded=\"false\">
                ";
                // line 102
                echo $this->getAttribute($context["item"], "title", []);
                echo "
                <i class=\"fa fa-caret-down\"></i>
              </a>
            </h4>
          </div>
          <div class=\"";
                // line 107
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "panel_classes", [])], "method");
                echo "\" id=\"";
                echo ($context["id"] ?? null);
                echo "-collapse-";
                echo $this->getAttribute($context["loop"], "index", []);
                echo "\">
            <div class=\"panel-body\">
              ";
                // line 109
                echo $context["self"]->getrenderBlocksItem($context["item"], $context);
                echo "
            </div>
          </div>
        </div>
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
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 114
            echo "    </div>
  ";
        }
        // line 116
        echo "  </div>
</div>
";
    }

    // line 1
    public function getrenderBlocksItem($__item__ = null, $__context__ = null, ...$__varargs__)
    {
        $context = $this->env->mergeGlobals([
            "item" => $__item__,
            "context" => $__context__,
            "varargs" => $__varargs__,
        ]);

        $blocks = [];

        ob_start(function () { return ''; });
        try {
            // line 2
            echo "  ";
            $context["self"] = $this;
            // line 3
            echo "  <div class=\"block-body expand-block\">
    ";
            // line 4
            if ((($this->getAttribute(($context["context"] ?? null), "display", []) == "grid") && $this->getAttribute(($context["item"] ?? null), "title", []))) {
                // line 5
                echo "      <h3 class=\"title module-title block-title\">";
                echo $this->getAttribute(($context["item"] ?? null), "title", []);
                echo "</h3>
    ";
            }
            // line 7
            echo "    ";
            if (($this->getAttribute(($context["item"] ?? null), "header", []) == "image")) {
                // line 8
                echo "      ";
                if (($this->getAttribute($this->getAttribute($this->getAttribute(($context["context"] ?? null), "j3", []), "settings", []), "get", [0 => "performanceLazyLoadImagesStatus"], "method") && $this->getAttribute(($context["context"] ?? null), "lazyLoad", []))) {
                    // line 9
                    echo "        <div class=\"block-header\"><img src=\"";
                    echo $this->getAttribute(($context["context"] ?? null), "dummy_image", []);
                    echo "\" data-src=\"";
                    echo $this->getAttribute(($context["item"] ?? null), "image", []);
                    echo "\" ";
                    if ($this->getAttribute(($context["item"] ?? null), "image2x", [])) {
                        echo "data-srcset=\"";
                        echo $this->getAttribute(($context["item"] ?? null), "image", []);
                        echo " 1x, ";
                        echo $this->getAttribute(($context["item"] ?? null), "image2x", []);
                        echo " 2x\" ";
                    }
                    echo " alt=\"";
                    echo $this->getAttribute(($context["item"] ?? null), "alt", []);
                    echo "\" width=\"";
                    echo $this->getAttribute($this->getAttribute(($context["context"] ?? null), "imageDimensions", []), "width", []);
                    echo "\" height=\"";
                    echo $this->getAttribute($this->getAttribute(($context["context"] ?? null), "imageDimensions", []), "height", []);
                    echo "\" class=\"block-image lazyload\"/></div>
      ";
                } else {
                    // line 11
                    echo "        <div class=\"block-header\"><img src=\"";
                    echo $this->getAttribute(($context["item"] ?? null), "image", []);
                    echo "\" ";
                    if ($this->getAttribute(($context["item"] ?? null), "image2x", [])) {
                        echo "srcset=\"";
                        echo $this->getAttribute(($context["item"] ?? null), "image", []);
                        echo " 1x, ";
                        echo $this->getAttribute(($context["item"] ?? null), "image2x", []);
                        echo " 2x\" ";
                    }
                    echo " alt=\"";
                    echo $this->getAttribute(($context["item"] ?? null), "alt", []);
                    echo "\" width=\"";
                    echo $this->getAttribute($this->getAttribute(($context["context"] ?? null), "imageDimensions", []), "width", []);
                    echo "\" height=\"";
                    echo $this->getAttribute($this->getAttribute(($context["context"] ?? null), "imageDimensions", []), "height", []);
                    echo "\" class=\"block-image\"/></div>
      ";
                }
                // line 13
                echo "    ";
            } elseif (($this->getAttribute(($context["item"] ?? null), "header", []) == "icon")) {
                // line 14
                echo "      <div class=\"block-header\"><i class=\"icon icon-block\"></i></div>
    ";
            } elseif (($this->getAttribute(            // line 15
($context["item"] ?? null), "header", []) == "text")) {
                // line 16
                echo "      <div class=\"block-header\"><span class=\"block-header-text\">";
                echo $this->getAttribute(($context["item"] ?? null), "text", []);
                echo "</span></div>
    ";
            }
            // line 18
            echo "    <div class=\"block-wrapper\">
      <div class=\"block-content ";
            // line 19
            if ($this->getAttribute(($context["item"] ?? null), "expandButton", [])) {
                echo "expand-content";
            }
            echo " block-";
            echo $this->getAttribute(($context["item"] ?? null), "contentType", []);
            echo "\">
        ";
            // line 20
            if (($this->getAttribute(($context["item"] ?? null), "contentType", []) == "map")) {
                // line 21
                echo "        <div class=\"journal-loading\"><i class=\"fa fa-spinner fa-spin\"></i></div>
        ";
            }
            // line 23
            echo "        ";
            echo $this->getAttribute(($context["item"] ?? null), "content", []);
            echo "
        ";
            // line 24
            if ($this->getAttribute(($context["item"] ?? null), "expandButton", [])) {
                // line 25
                echo "          <div class=\"block-expand-overlay\"><a class=\"block-expand btn\"></a></div>
        ";
            }
            // line 27
            echo "      </div>
      ";
            // line 28
            if (($this->getAttribute(($context["item"] ?? null), "footer", []) == "text")) {
                // line 29
                echo "        <div class=\"block-footer\">";
                echo $this->getAttribute(($context["item"] ?? null), "footerText", []);
                echo "</div>
      ";
            } elseif (($this->getAttribute(            // line 30
($context["item"] ?? null), "footer", []) == "button")) {
                // line 31
                echo "        <div class=\"block-footer\"><a class=\"btn\" href=\"";
                echo $this->getAttribute($this->getAttribute(($context["item"] ?? null), "footerButtonLink", []), "href", []);
                echo "\" ";
                echo $this->getAttribute($this->getAttribute(($context["context"] ?? null), "j3", []), "linkAttrs", [0 => $this->getAttribute(($context["item"] ?? null), "footerButtonLink", [])], "method");
                echo ">";
                echo $this->getAttribute(($context["item"] ?? null), "footerButton", []);
                echo "</a></div>
      ";
            }
            // line 33
            echo "    </div>
  </div>
";
        } catch (\Exception $e) {
            ob_end_clean();

            throw $e;
        } catch (\Throwable $e) {
            ob_end_clean();

            throw $e;
        }

        return ('' === $tmp = ob_get_clean()) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    public function getTemplateName()
    {
        return "journal3/template/journal3/module/blocks.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  474 => 33,  464 => 31,  462 => 30,  457 => 29,  455 => 28,  452 => 27,  448 => 25,  446 => 24,  441 => 23,  437 => 21,  435 => 20,  427 => 19,  424 => 18,  418 => 16,  416 => 15,  413 => 14,  410 => 13,  390 => 11,  368 => 9,  365 => 8,  362 => 7,  356 => 5,  354 => 4,  351 => 3,  348 => 2,  335 => 1,  329 => 116,  325 => 114,  306 => 109,  297 => 107,  289 => 102,  281 => 101,  274 => 98,  257 => 97,  252 => 96,  249 => 95,  247 => 94,  242 => 91,  228 => 90,  222 => 87,  213 => 86,  210 => 85,  193 => 84,  189 => 82,  174 => 80,  164 => 78,  154 => 76,  152 => 75,  147 => 74,  130 => 73,  126 => 71,  123 => 70,  121 => 69,  110 => 60,  101 => 57,  96 => 56,  92 => 55,  85 => 53,  78 => 52,  75 => 51,  73 => 50,  70 => 49,  61 => 46,  56 => 45,  51 => 44,  48 => 43,  45 => 41,  39 => 39,  37 => 38,  32 => 37,  30 => 36,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/module/blocks.twig", "");
    }
}
