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

/* journal3/template/common/language.twig */
class __TwigTemplate_05d03da335d884d8feb0b8b9c54daae99f54774584f581b18f3fc39fad069be3 extends \Twig\Template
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
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogLanguageStatus"], "method")) {
            // line 2
            if ((twig_length_filter($this->env, ($context["languages"] ?? null)) > 1)) {
                // line 3
                echo "  ";
                $context["current_language"] = null;
                // line 4
                echo "  ";
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(($context["languages"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["language"]) {
                    // line 5
                    echo "    ";
                    if (($this->getAttribute($context["language"], "code", []) == ($context["code"] ?? null))) {
                        // line 6
                        echo "      ";
                        $context["current_language"] = $context["language"];
                        // line 7
                        echo "    ";
                    }
                    // line 8
                    echo "  ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['language'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 9
                echo "  <div id=\"language\" class=\"language\">
    <form action=\"";
                // line 10
                echo ($context["action"] ?? null);
                echo "\" method=\"post\" enctype=\"multipart/form-data\" id=\"form-language\">
      <div class=\"dropdown drop-menu\">
        <button type=\"button\" class=\"dropdown-toggle\" data-toggle=\"dropdown\">
          <span class=\"language-flag-title\">
            <span class=\"symbol\"><img src=\"";
                // line 14
                echo $this->getAttribute(($context["j3"] ?? null), "imageToBase64", [0 => (((("catalog/language/" . $this->getAttribute(($context["current_language"] ?? null), "code", [])) . "/") . $this->getAttribute(($context["current_language"] ?? null), "code", [])) . ".png")], "method");
                echo "\" width=\"16\" height=\"11\" alt=\"";
                echo $this->getAttribute(($context["current_language"] ?? null), "name", []);
                echo "\" title=\"";
                echo $this->getAttribute(($context["current_language"] ?? null), "name", []);
                echo "\"/></span>
            <span class=\"language-title\">";
                // line 15
                echo $this->getAttribute(($context["current_language"] ?? null), "name", []);
                echo "</span>
          </span>
        </button>
        <div class=\"dropdown-menu j-dropdown\">
          <ul class=\"j-menu\">
            ";
                // line 20
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(($context["languages"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["language"]) {
                    // line 21
                    echo "              <li>
                <a class=\"language-select\" data-name=\"";
                    // line 22
                    echo $this->getAttribute($context["language"], "code", []);
                    echo "\">
                  <span class=\"language-flag\"><img src=\"";
                    // line 23
                    echo $this->getAttribute(($context["j3"] ?? null), "imageToBase64", [0 => (((("catalog/language/" . $this->getAttribute($context["language"], "code", [])) . "/") . $this->getAttribute($context["language"], "code", [])) . ".png")], "method");
                    echo "\" width=\"16\" height=\"11\" alt=\"";
                    echo $this->getAttribute($context["language"], "name", []);
                    echo "\" title=\"";
                    echo $this->getAttribute($context["language"], "name", []);
                    echo "\"/></span>
                  <span class=\"language-title-dropdown\">";
                    // line 24
                    echo $this->getAttribute($context["language"], "name", []);
                    echo "</span>
                </a>
              </li>
            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['language'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 28
                echo "          </ul>
        </div>
      </div>
      <input type=\"hidden\" name=\"code\" value=\"\"/>
      <input type=\"hidden\" name=\"redirect\" value=\"";
                // line 32
                echo ($context["redirect"] ?? null);
                echo "\"/>
    </form>
  </div>
";
            }
        }
    }

    public function getTemplateName()
    {
        return "journal3/template/common/language.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  118 => 32,  112 => 28,  102 => 24,  94 => 23,  90 => 22,  87 => 21,  83 => 20,  75 => 15,  67 => 14,  60 => 10,  57 => 9,  51 => 8,  48 => 7,  45 => 6,  42 => 5,  37 => 4,  34 => 3,  32 => 2,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/common/language.twig", "");
    }
}
