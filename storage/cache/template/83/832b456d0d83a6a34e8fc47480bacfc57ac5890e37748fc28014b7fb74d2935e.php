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

/* journal3/template/journal3/module/info_blocks.twig */
class __TwigTemplate_a744b7a213a4afbb55b647a811e41ba3755e5054fe3c28df56f574734d136683 extends \Twig\Template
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
        echo "\">
  <div class=\"module-body\">
    ";
        // line 3
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 4
            echo "      <div class=\"";
            echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "classes", [])], "method");
            echo "\">
        ";
            // line 5
            if ($this->getAttribute($this->getAttribute($context["item"], "link", []), "href", [])) {
                // line 6
                echo "          <a href=\"";
                echo $this->getAttribute($this->getAttribute($context["item"], "link", []), "href", []);
                echo "\" class=\"info-block\" ";
                echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute($context["item"], "link", [])], "method");
                echo ">
            ";
                // line 7
                if (($this->getAttribute($context["item"], "type", []) == "image")) {
                    // line 8
                    echo "              <img src=\"";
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
                // line 10
                echo "            <div class=\"info-block-content\">
              <div class=\"info-block-title\">";
                // line 11
                echo $this->getAttribute($context["item"], "title", []);
                echo "</div>
              <div class=\"info-block-text\">";
                // line 12
                echo $this->getAttribute($context["item"], "content", []);
                echo "</div>
            </div>
            ";
                // line 14
                if ( !(null === $this->getAttribute($this->getAttribute($context["item"], "link", []), "total", []))) {
                    // line 15
                    echo "              <span class=\"count-badge\">";
                    echo $this->getAttribute($this->getAttribute($context["item"], "link", []), "total", []);
                    echo "</span>
            ";
                }
                // line 17
                echo "          </a>
        ";
            } else {
                // line 19
                echo "          <div class=\"info-block\">
            ";
                // line 20
                if (($this->getAttribute($context["item"], "type", []) == "image")) {
                    // line 21
                    echo "              <img src=\"";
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
                // line 23
                echo "            <div class=\"info-block-content\">
              <div class=\"info-block-title\">";
                // line 24
                echo $this->getAttribute($context["item"], "title", []);
                echo "</div>
              <div class=\"info-block-text\">";
                // line 25
                echo $this->getAttribute($context["item"], "content", []);
                echo "</div>
            </div>
          </div>
        ";
            }
            // line 29
            echo "      </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 31
        echo "  </div>
</div>
";
    }

    public function getTemplateName()
    {
        return "journal3/template/journal3/module/info_blocks.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  146 => 31,  139 => 29,  132 => 25,  128 => 24,  125 => 23,  105 => 21,  103 => 20,  100 => 19,  96 => 17,  90 => 15,  88 => 14,  83 => 12,  79 => 11,  76 => 10,  56 => 8,  54 => 7,  47 => 6,  45 => 5,  40 => 4,  36 => 3,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/module/info_blocks.twig", "");
    }
}
