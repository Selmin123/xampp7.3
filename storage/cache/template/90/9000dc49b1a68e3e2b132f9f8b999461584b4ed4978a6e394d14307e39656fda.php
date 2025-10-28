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

/* journal3/template/journal3/manufacturer_grid.twig */
class __TwigTemplate_2252a5ce7f1d2571cfaf6c8064be69019adba4754dbb2cd2db825cd53a797609 extends \Twig\Template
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
        $context['_seq'] = twig_ensure_traversable(($context["manufacturers"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["manufacturer"]) {
            // line 2
            echo "  <div class=\"manufacturer-layout ";
            echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["manufacturer"], "classes", [])], "method");
            echo "\">
    <div class=\"manufacturer-thumb\">
      <div class=\"image\">
        <a href=\"";
            // line 5
            echo $this->getAttribute($context["manufacturer"], "href", []);
            echo "\">
          ";
            // line 6
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "performanceLazyLoadImagesStatus"], "method")) {
                // line 7
                echo "            <img src=\"";
                echo ($context["dummy_image"] ?? null);
                echo "\" data-src=\"";
                echo $this->getAttribute($context["manufacturer"], "thumb", []);
                echo "\" ";
                if ($this->getAttribute($context["manufacturer"], "thumb2x", [])) {
                    echo "data-srcset=\"";
                    echo $this->getAttribute($context["manufacturer"], "thumb", []);
                    echo " 1x, ";
                    echo $this->getAttribute($context["manufacturer"], "thumb2x", []);
                    echo " 2x\" ";
                }
                echo " width=\"";
                echo ($context["image_width"] ?? null);
                echo "\" height=\"";
                echo ($context["image_height"] ?? null);
                echo "\" alt=\"";
                echo $this->getAttribute($context["manufacturer"], "name", []);
                echo "\" title=\"";
                echo $this->getAttribute($context["manufacturer"], "name", []);
                echo "\" class=\"lazyload\"/>
          ";
            } else {
                // line 9
                echo "            <img src=\"";
                echo $this->getAttribute($context["manufacturer"], "thumb", []);
                echo "\" ";
                if ($this->getAttribute($context["manufacturer"], "thumb2x", [])) {
                    echo " srcset=\"";
                    echo $this->getAttribute($context["manufacturer"], "thumb", []);
                    echo " 1x, ";
                    echo $this->getAttribute($context["manufacturer"], "thumb2x", []);
                    echo " 2x\" ";
                }
                echo " width=\"";
                echo ($context["image_width"] ?? null);
                echo "\" height=\"";
                echo ($context["image_height"] ?? null);
                echo "\" alt=\"";
                echo $this->getAttribute($context["manufacturer"], "name", []);
                echo "\" title=\"";
                echo $this->getAttribute($context["manufacturer"], "name", []);
                echo "\"/>
          ";
            }
            // line 11
            echo "        </a>
      </div>

      <div class=\"caption\">
        <div class=\"name\"><a href=\"";
            // line 15
            echo $this->getAttribute($context["manufacturer"], "href", []);
            echo "\">";
            echo $this->getAttribute($context["manufacturer"], "name", []);
            echo "</a></div>
      </div>
    </div>
  </div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['manufacturer'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
    }

    public function getTemplateName()
    {
        return "journal3/template/journal3/manufacturer_grid.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  99 => 15,  93 => 11,  71 => 9,  47 => 7,  45 => 6,  41 => 5,  34 => 2,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/manufacturer_grid.twig", "C:\\xampp7.3\\htdocs\\keramikaoutlet.at\\catalog\\view\\theme\\journal3\\template\\journal3\\manufacturer_grid.twig");
    }
}
