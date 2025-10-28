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

/* journal3/template/journal3/module/banners.twig */
class __TwigTemplate_66fceae95af603daf0b2f7647125ff1075c88c89033ac2a2011cb1438acb9094 extends \Twig\Template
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
        // line 25
        $context["self"] = $this;
        // line 26
        echo "<div id=\"";
        echo ($context["id"] ?? null);
        echo "\" class=\"";
        echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ($context["classes"] ?? null)], "method");
        echo "\">
  ";
        // line 27
        if (($context["title"] ?? null)) {
            // line 28
            echo "    <h3 class=\"title module-title\">";
            echo ($context["title"] ?? null);
            echo "</h3>
  ";
        }
        // line 30
        echo "  <div class=\"module-body\">
    ";
        // line 32
        echo "    ";
        if ( !($context["carousel"] ?? null)) {
            // line 33
            echo "      ";
            echo $context["self"]->getrenderBanner(($context["j3"] ?? null), $context);
            echo "
    ";
        }
        // line 35
        echo "    ";
        // line 36
        echo "    ";
        if (($context["carousel"] ?? null)) {
            // line 37
            echo "      <div class=\"swiper\" data-items-per-row='";
            echo twig_jsonencode_filter(($context["itemsPerRow"] ?? null), twig_constant("JSON_FORCE_OBJECT"));
            echo "' data-options='";
            echo twig_jsonencode_filter(($context["carouselOptions"] ?? null));
            echo "'>
        <div class=\"swiper-container\" ";
            // line 38
            if ($this->getAttribute(($context["j3"] ?? null), "isRTL", [], "method")) {
                echo "dir=\"rtl\"";
            }
            echo ">
          <div class=\"swiper-wrapper\">
            ";
            // line 40
            echo $context["self"]->getrenderBanner(($context["j3"] ?? null), $context);
            echo "
          </div>
        </div>
        <div class=\"swiper-buttons\">
          <div class=\"swiper-button-prev\"></div>
          <div class=\"swiper-button-next\"></div>
        </div>
        <div class=\"swiper-pagination\"></div>
      </div>
    ";
        }
        // line 50
        echo "  </div>
</div>
";
    }

    // line 1
    public function getrenderBanner($__j3__ = null, $__context__ = null, ...$__varargs__)
    {
        $context = $this->env->mergeGlobals([
            "j3" => $__j3__,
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
            echo "  ";
            $context["index"] = 0;
            // line 4
            echo "  ";
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable($this->getAttribute(($context["context"] ?? null), "items", []));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 5
                echo "    <div class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "classes", [])], "method");
                echo "\">
      <a ";
                // line 6
                if ($this->getAttribute($this->getAttribute($context["item"], "link", []), "href", [])) {
                    echo "href=\"";
                    echo $this->getAttribute($this->getAttribute($context["item"], "link", []), "href", []);
                    echo "\"";
                }
                echo " ";
                echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute($context["item"], "link", [])], "method");
                echo ">
        ";
                // line 7
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "performanceLazyLoadImagesStatus"], "method") && $this->getAttribute(($context["context"] ?? null), "lazyLoad", []))) {
                    // line 8
                    echo "          <img src=\"";
                    echo $this->getAttribute(($context["context"] ?? null), "dummy_image", []);
                    echo "\" data-src=\"";
                    echo $this->getAttribute($context["item"], "image", []);
                    echo "\" ";
                    if ($this->getAttribute($context["item"], "image2x", [])) {
                        echo "data-srcset=\"";
                        echo $this->getAttribute($context["item"], "image", []);
                        echo " 1x, ";
                        echo $this->getAttribute($context["item"], "image2x", []);
                        echo " 2x\" ";
                    }
                    echo " alt=\"";
                    echo $this->getAttribute($context["item"], "alt", []);
                    echo "\" width=\"";
                    echo $this->getAttribute($this->getAttribute(($context["context"] ?? null), "imageDimensions", []), "width", []);
                    echo "\" height=\"";
                    echo $this->getAttribute($this->getAttribute(($context["context"] ?? null), "imageDimensions", []), "height", []);
                    echo "\" class=\"lazyload\"/>
        ";
                } else {
                    // line 10
                    echo "          <img src=\"";
                    echo $this->getAttribute($context["item"], "image", []);
                    echo "\" ";
                    if ($this->getAttribute($context["item"], "image2x", [])) {
                        echo "srcset=\"";
                        echo $this->getAttribute($context["item"], "image", []);
                        echo " 1x, ";
                        echo $this->getAttribute($context["item"], "image2x", []);
                        echo " 2x\" ";
                    }
                    echo " alt=\"";
                    echo $this->getAttribute($context["item"], "alt", []);
                    echo "\" width=\"";
                    echo $this->getAttribute($this->getAttribute(($context["context"] ?? null), "imageDimensions", []), "width", []);
                    echo "\" height=\"";
                    echo $this->getAttribute($this->getAttribute(($context["context"] ?? null), "imageDimensions", []), "height", []);
                    echo "\"/>
        ";
                }
                // line 12
                echo "        ";
                if ($this->getAttribute($context["item"], "title", [])) {
                    // line 13
                    echo "        <div class=\"banner-text banner-caption\"><span>";
                    echo $this->getAttribute($context["item"], "title", []);
                    echo "</span></div>
        ";
                }
                // line 15
                echo "        ";
                if ($this->getAttribute($context["item"], "title2", [])) {
                    // line 16
                    echo "        <div class=\"banner-text banner-caption-2\"><span>";
                    echo $this->getAttribute($context["item"], "title2", []);
                    echo "</span></div>
        ";
                }
                // line 18
                echo "      </a>
      ";
                // line 19
                if ($this->getAttribute($context["item"], "title3", [])) {
                    // line 20
                    echo "      <div class=\"banner-caption-3\"><span>";
                    echo $this->getAttribute($context["item"], "title3", []);
                    echo "</span></div>
      ";
                }
                // line 22
                echo "    </div>
  ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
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
        return "journal3/template/journal3/module/banners.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  209 => 22,  203 => 20,  201 => 19,  198 => 18,  192 => 16,  189 => 15,  183 => 13,  180 => 12,  160 => 10,  138 => 8,  136 => 7,  126 => 6,  121 => 5,  116 => 4,  113 => 3,  110 => 2,  97 => 1,  91 => 50,  78 => 40,  71 => 38,  64 => 37,  61 => 36,  59 => 35,  53 => 33,  50 => 32,  47 => 30,  41 => 28,  39 => 27,  32 => 26,  30 => 25,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/module/banners.twig", "");
    }
}
