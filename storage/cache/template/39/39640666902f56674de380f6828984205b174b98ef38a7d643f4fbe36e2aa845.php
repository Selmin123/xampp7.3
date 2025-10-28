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

/* journal3/template/journal3/module/master_slider.twig */
class __TwigTemplate_d5b3fa8aa5c9cbaf84b9341bea350b5f0fdae4b83cad6063580cac2c3d60f062 extends \Twig\Template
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
        echo "<div class=\"";
        echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ($context["classes"] ?? null)], "method");
        echo "\" style=\"background-image:url('";
        echo ($context["first_image"] ?? null);
        echo "')\">
  <div class=\"journal-loading\"><i class=\"fa fa-spinner fa-spin\"></i></div>
  ";
        // line 3
        if ((($context["staticText"] ?? null) && $this->getAttribute(($context["staticTextLink"] ?? null), "href", []))) {
            // line 4
            echo "    <a href=\"";
            echo $this->getAttribute(($context["staticTextLink"] ?? null), "href", []);
            echo "\" class=\"slider-static-text static-text-1\"><span>";
            echo ($context["staticText"] ?? null);
            echo "</span></a>
  ";
        } elseif (        // line 5
($context["staticText"] ?? null)) {
            // line 6
            echo "    <div class=\"slider-static-text static-text-1\"><span>";
            echo ($context["staticText"] ?? null);
            echo "</span></div>
  ";
        }
        // line 8
        echo "  ";
        if ((($context["static2Text"] ?? null) && $this->getAttribute(($context["static2TextLink"] ?? null), "href", []))) {
            // line 9
            echo "    <a href=\"";
            echo $this->getAttribute(($context["static2TextLink"] ?? null), "href", []);
            echo "\" class=\"slider-static-text static-text-2\"><span>";
            echo ($context["static2Text"] ?? null);
            echo "</span></a>
  ";
        } elseif (        // line 10
($context["static2Text"] ?? null)) {
            // line 11
            echo "    <div class=\"slider-static-text static-text-2\"><span>";
            echo ($context["static2Text"] ?? null);
            echo "</span></div>
  ";
        }
        // line 13
        echo "  <img src=\"";
        echo ($context["first_image"] ?? null);
        echo "\" ";
        if (($context["first_image2x"] ?? null)) {
            echo "srcset=\"";
            echo ($context["first_image"] ?? null);
            echo " 1x, ";
            echo ($context["first_image2x"] ?? null);
            echo " 2x\"";
        }
        echo " alt=\"";
        echo ($context["first_alt"] ?? null);
        echo "\" width=\"";
        echo ($context["width"] ?? null);
        echo "\" height=\"";
        echo ($context["height"] ?? null);
        echo "\" />
  ";
        // line 15
        echo "  <div class=\"master-slider ms-skin-minimal\" data-options='";
        echo twig_jsonencode_filter(($context["options"] ?? null), twig_constant("JSON_FORCE_OBJECT"));
        echo "' ";
        if (($context["parallaxMode"] ?? null)) {
            echo "data-parallax=\"";
            echo ($context["parallax"] ?? null);
            echo "\"";
        }
        echo ">
    ";
        // line 16
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 17
            echo "      <div class=\"";
            echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "classes", [])], "method");
            echo "\" ";
            if ($this->getAttribute($context["item"], "delay", [])) {
                echo "data-delay=\"";
                echo $this->getAttribute($context["item"], "delay", []);
                echo "\"";
            }
            echo ">
        ";
            // line 18
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "performanceLazyLoadImagesStatus"], "method") && ($context["lazyLoad"] ?? null))) {
                // line 19
                echo "          <img src=\"";
                echo ($context["dummy_image"] ?? null);
                echo "\" data-src=\"";
                echo $this->getAttribute($context["item"], "image", []);
                echo "\" ";
                if ($this->getAttribute($context["item"], "image2x", [])) {
                    echo " data-srcset=\"";
                    echo $this->getAttribute($context["item"], "image", []);
                    echo " 1x, ";
                    echo $this->getAttribute($context["item"], "image2x", []);
                    echo " 2x\" ";
                }
                echo " alt=\"";
                echo $this->getAttribute($context["item"], "alt", []);
                echo "\" width=\"";
                echo ($context["width"] ?? null);
                echo "\" height=\"";
                echo ($context["height"] ?? null);
                echo "\" class=\"lazyload\"/>
        ";
            } else {
                // line 21
                echo "          <img src=\"";
                echo $this->getAttribute($context["item"], "image", []);
                echo "\" ";
                if ($this->getAttribute($context["item"], "image2x", [])) {
                    echo " srcset=\"";
                    echo $this->getAttribute($context["item"], "image", []);
                    echo " 1x, ";
                    echo $this->getAttribute($context["item"], "image2x", []);
                    echo " 2x\" ";
                }
                echo " alt=\"";
                echo $this->getAttribute($context["item"], "alt", []);
                echo "\" width=\"";
                echo ($context["width"] ?? null);
                echo "\" height=\"";
                echo ($context["height"] ?? null);
                echo "\"/>
        ";
            }
            // line 23
            echo "
        ";
            // line 24
            if ((($context["thumbnails"] ?? null) && $this->getAttribute($context["item"], "thumb", []))) {
                // line 25
                echo "          <img src=\"";
                echo $this->getAttribute($context["item"], "thumb", []);
                echo "\" ";
                if ($this->getAttribute($context["item"], "thumb2x", [])) {
                    echo "srcset=\"";
                    echo $this->getAttribute($context["item"], "thumb", []);
                    echo " 1x, ";
                    echo $this->getAttribute($context["item"], "thumb2x", []);
                    echo " 2x\"";
                }
                echo " alt=\"";
                echo $this->getAttribute($context["item"], "alt", []);
                echo "\" class=\"ms-thumb\"/>
        ";
            }
            // line 27
            echo "
        ";
            // line 28
            if ($this->getAttribute($this->getAttribute($context["item"], "link", []), "href", [])) {
                // line 29
                echo "          <a href=\"";
                echo $this->getAttribute($this->getAttribute($context["item"], "link", []), "href", []);
                echo "\" ";
                echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute($context["item"], "link", [])], "method");
                echo "></a>
        ";
            }
            // line 31
            echo "
        ";
            // line 32
            if (($this->getAttribute($context["item"], "type", []) == "video")) {
                // line 33
                echo "          ";
                if (($this->getAttribute($context["item"], "videoType", []) == "html5")) {
                    // line 34
                    echo "            <video autoplay playsinline muted data-src=\"";
                    echo $this->getAttribute($context["item"], "videoSrc", []);
                    echo "\" class=\"lazyload\"></video>
          ";
                } elseif (($this->getAttribute(                // line 35
$context["item"], "videoType", []) == "youtube")) {
                    // line 36
                    echo "            <a href=\"https://www.youtube.com/embed/";
                    echo $this->getAttribute($context["item"], "videoSrc", []);
                    echo "?hd=1&wmode=opaque&controls=1&showinfo=0&autoplay=1\" data-type=\"video\"></a>
          ";
                } elseif (($this->getAttribute(                // line 37
$context["item"], "videoType", []) == "vimeo")) {
                    // line 38
                    echo "            <a href=\"https://player.vimeo.com/video/";
                    echo $this->getAttribute($context["item"], "videoSrc", []);
                    echo "\" data-type=\"video\"></a>
          ";
                }
                // line 40
                echo "        ";
            }
            // line 41
            echo "
        ";
            // line 42
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["item"], "items", []));
            foreach ($context['_seq'] as $context["_key"] => $context["subitem"]) {
                // line 43
                echo "          ";
                if (($this->getAttribute($context["subitem"], "type", []) == "text")) {
                    // line 44
                    echo "            <div class=\"";
                    echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["subitem"], "classes", [])], "method");
                    echo "\" ";
                    echo twig_join_filter($this->getAttribute($context["subitem"], "data", []), " ");
                    echo ">";
                    echo $this->getAttribute($context["subitem"], "text", []);
                    echo "</div>
          ";
                } elseif (($this->getAttribute(                // line 45
$context["subitem"], "type", []) == "hotspot")) {
                    // line 46
                    echo "            <div class=\"";
                    echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["subitem"], "classes", [])], "method");
                    echo "\" ";
                    echo twig_join_filter($this->getAttribute($context["subitem"], "data", []), " ");
                    echo "><div class=\"product-tt\">";
                    echo $this->getAttribute($context["subitem"], "text", []);
                    echo "</div></div>
          ";
                } elseif (($this->getAttribute(                // line 47
$context["subitem"], "type", []) == "shape")) {
                    // line 48
                    echo "            <img class=\"";
                    echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["subitem"], "classes", [])], "method");
                    echo "\" ";
                    echo twig_join_filter($this->getAttribute($context["subitem"], "data", []), " ");
                    echo " src=\"data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7\" data-src=\"data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7\" alt=\"";
                    echo $this->getAttribute($context["subitem"], "alt", []);
                    echo "\"/>
          ";
                } elseif (($this->getAttribute(                // line 49
$context["subitem"], "type", []) == "button")) {
                    // line 50
                    echo "            <a class=\"";
                    echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["subitem"], "classes", [])], "method");
                    echo "\" ";
                    echo twig_join_filter($this->getAttribute($context["subitem"], "data", []), " ");
                    echo " ";
                    if ($this->getAttribute($this->getAttribute($context["subitem"], "link", []), "href", [])) {
                        echo "href=\"";
                        echo $this->getAttribute($this->getAttribute($context["subitem"], "link", []), "href", []);
                        echo "\" ";
                        echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute($context["subitem"], "link", [])], "method");
                        echo " ";
                    }
                    echo "><span>";
                    echo $this->getAttribute($context["subitem"], "text", []);
                    echo "</span></a>
          ";
                } elseif (($this->getAttribute(                // line 51
$context["subitem"], "type", []) == "image")) {
                    // line 52
                    echo "            <img class=\"";
                    echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["subitem"], "classes", [])], "method");
                    echo "\" ";
                    echo twig_join_filter($this->getAttribute($context["subitem"], "data", []), " ");
                    echo " src=\"data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7\" data-src=\"";
                    echo $this->getAttribute($context["subitem"], "image", []);
                    echo "\" alt=\"";
                    echo $this->getAttribute($context["subitem"], "alt", []);
                    echo "\" width=\"";
                    echo $this->getAttribute($context["subitem"], "width", []);
                    echo "\" height=\"";
                    echo $this->getAttribute($context["subitem"], "height", []);
                    echo "\"/>
          ";
                } elseif (($this->getAttribute(                // line 53
$context["subitem"], "type", []) == "video")) {
                    // line 54
                    echo "            <div class=\"";
                    echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["subitem"], "classes", [])], "method");
                    echo "\" ";
                    echo twig_join_filter($this->getAttribute($context["subitem"], "data", []), " ");
                    echo ">
              ";
                    // line 55
                    if (($this->getAttribute($context["subitem"], "videoType", []) == "html5")) {
                        // line 56
                        echo "                <video autoplay playsinline muted controls data-src=\"";
                        echo $this->getAttribute($context["subitem"], "videoSrc", []);
                        echo "\"></video>
              ";
                    } elseif (($this->getAttribute(                    // line 57
$context["subitem"], "videoType", []) == "youtube")) {
                        // line 58
                        echo "                <iframe src=\"https://www.youtube.com/embed/";
                        echo $this->getAttribute($context["subitem"], "videoSrc", []);
                        echo "?hd=1&wmode=opaque&controls=1&showinfo=0\"></iframe>
              ";
                    } elseif (($this->getAttribute(                    // line 59
$context["subitem"], "videoType", []) == "vimeo")) {
                        // line 60
                        echo "                <iframe src=\"https://player.vimeo.com/video/";
                        echo $this->getAttribute($context["subitem"], "videoSrc", []);
                        echo "\"></iframe>
              ";
                    }
                    // line 62
                    echo "            </div>
          ";
                }
                // line 64
                echo "        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['subitem'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 65
            echo "      </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 67
        echo "  </div>
</div>
";
    }

    public function getTemplateName()
    {
        return "journal3/template/journal3/module/master_slider.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  352 => 67,  345 => 65,  339 => 64,  335 => 62,  329 => 60,  327 => 59,  322 => 58,  320 => 57,  315 => 56,  313 => 55,  306 => 54,  304 => 53,  289 => 52,  287 => 51,  270 => 50,  268 => 49,  259 => 48,  257 => 47,  248 => 46,  246 => 45,  237 => 44,  234 => 43,  230 => 42,  227 => 41,  224 => 40,  218 => 38,  216 => 37,  211 => 36,  209 => 35,  204 => 34,  201 => 33,  199 => 32,  196 => 31,  188 => 29,  186 => 28,  183 => 27,  167 => 25,  165 => 24,  162 => 23,  142 => 21,  120 => 19,  118 => 18,  107 => 17,  103 => 16,  92 => 15,  73 => 13,  67 => 11,  65 => 10,  58 => 9,  55 => 8,  49 => 6,  47 => 5,  40 => 4,  38 => 3,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/module/master_slider.twig", "");
    }
}
