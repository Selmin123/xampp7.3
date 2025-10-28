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

/* journal3/template/journal3/module/icons_menu.twig */
class __TwigTemplate_f1b43b4d42f03b556ca0703c2d705e242f8e937d3dcd35d5c6bfd54e24645411 extends \Twig\Template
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
        if (($context["items"] ?? null)) {
            // line 2
            echo "  <div class=\"";
            echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ($context["classes"] ?? null)], "method");
            echo "\">
    ";
            // line 3
            if (($context["title"] ?? null)) {
                // line 4
                echo "      <h3 class=\"title module-title\">";
                echo ($context["title"] ?? null);
                echo "</h3>
    ";
            }
            // line 6
            echo "    <ul>
      ";
            // line 7
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 8
                echo "        <li class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "classes", [])], "method");
                echo "\">
          ";
                // line 9
                if ($this->getAttribute($this->getAttribute($context["item"], "link", []), "href", [])) {
                    // line 10
                    echo "            <a ";
                    if (($context["tooltipStatus"] ?? null)) {
                        echo "data-toggle=\"tooltip\" data-tooltip-class=\"icons-menu-tooltip-";
                        echo ($context["module_id"] ?? null);
                        echo "\" data-placement=\"";
                        echo ($context["tooltipPosition"] ?? null);
                        echo "\" title=\"";
                        echo $this->getAttribute($context["item"], "title", []);
                        echo "\"";
                    }
                    echo " href=\"";
                    echo $this->getAttribute($this->getAttribute($context["item"], "link", []), "href", []);
                    echo "\" ";
                    echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute($context["item"], "link", [])], "method");
                    echo ">
              ";
                    // line 11
                    if (($this->getAttribute($context["item"], "type", []) == "image")) {
                        // line 12
                        echo "                <img src=\"";
                        echo $this->getAttribute($context["item"], "image", []);
                        echo "\" ";
                        if ($this->getAttribute($context["item"], "image2x", [])) {
                            echo " srcset=\"";
                            echo $this->getAttribute($context["item"], "image", []);
                            echo " 1x, ";
                            echo $this->getAttribute($context["item"], "image2x", []);
                            echo " 2x\" ";
                        }
                        echo " width=\"";
                        echo $this->getAttribute(($context["imageDimensions"] ?? null), "width", []);
                        echo "\" height=\"";
                        echo $this->getAttribute(($context["imageDimensions"] ?? null), "height", []);
                        echo "\" alt=\"";
                        echo $this->getAttribute($context["item"], "title", []);
                        echo "\" class=\"info-block-img\"/>
              ";
                    }
                    // line 14
                    echo "              ";
                    echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute($context["item"], "title", []), 1 => $this->getAttribute($this->getAttribute($context["item"], "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute($context["item"], "link", []), "classes", [])], "method");
                    echo "
            </a>
          ";
                } else {
                    // line 17
                    echo "            <a>
              ";
                    // line 18
                    if (($this->getAttribute($context["item"], "type", []) == "image")) {
                        // line 19
                        echo "                <img src=\"";
                        echo $this->getAttribute($context["item"], "image", []);
                        echo "\" ";
                        if ($this->getAttribute($context["item"], "image2x", [])) {
                            echo " srcset=\"";
                            echo $this->getAttribute($context["item"], "image", []);
                            echo " 1x, ";
                            echo $this->getAttribute($context["item"], "image2x", []);
                            echo " 2x\" ";
                        }
                        echo " width=\"";
                        echo $this->getAttribute(($context["imageDimensions"] ?? null), "width", []);
                        echo "\" height=\"";
                        echo $this->getAttribute(($context["imageDimensions"] ?? null), "height", []);
                        echo "\" alt=\"";
                        echo $this->getAttribute($context["item"], "title", []);
                        echo "\" class=\"info-block-img\"/>
              ";
                    }
                    // line 21
                    echo "              ";
                    echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute($context["item"], "title", []), 1 => $this->getAttribute($this->getAttribute($context["item"], "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute($context["item"], "link", []), "classes", [])], "method");
                    echo "
            </a>
          ";
                }
                // line 24
                echo "        </li>
      ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 26
            echo "    </ul>
  </div>
";
        }
    }

    public function getTemplateName()
    {
        return "journal3/template/journal3/module/icons_menu.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  144 => 26,  137 => 24,  130 => 21,  110 => 19,  108 => 18,  105 => 17,  98 => 14,  78 => 12,  76 => 11,  59 => 10,  57 => 9,  52 => 8,  48 => 7,  45 => 6,  39 => 4,  37 => 3,  32 => 2,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/module/icons_menu.twig", "");
    }
}
