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

/* journal3/template/common/currency.twig */
class __TwigTemplate_fa6dd11da261b89dea83b6f04be93c92cafe794ded5a9c6381925c54ce776dcd extends \Twig\Template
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
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCurrencyStatus"], "method")) {
            // line 2
            if ((twig_length_filter($this->env, ($context["currencies"] ?? null)) > 1)) {
                // line 3
                echo "  ";
                $context["current_currency"] = null;
                // line 4
                echo "  ";
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(($context["currencies"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["currency"]) {
                    // line 5
                    echo "    ";
                    if (($this->getAttribute($context["currency"], "code", []) == ($context["code"] ?? null))) {
                        // line 6
                        echo "      ";
                        $context["current_currency"] = $context["currency"];
                        // line 7
                        echo "    ";
                    }
                    // line 8
                    echo "  ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['currency'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 9
                echo "  <div id=\"currency\" class=\"currency\">
    <form action=\"";
                // line 10
                echo ($context["action"] ?? null);
                echo "\" method=\"post\" enctype=\"multipart/form-data\" id=\"form-currency\">
      <div class=\"dropdown drop-menu\">
        <button type=\"button\" class=\"dropdown-toggle\" data-toggle=\"dropdown\">
          <span class=\"currency-symbol-title\">
            ";
                // line 14
                if ($this->getAttribute(($context["current_currency"] ?? null), "symbol_left", [])) {
                    // line 15
                    echo "              <span class=\"symbol\">";
                    echo $this->getAttribute(($context["current_currency"] ?? null), "symbol_left", []);
                    echo "</span>
              <span class=\"currency-title\">";
                    // line 16
                    echo $this->getAttribute(($context["current_currency"] ?? null), "title", []);
                    echo "</span>
              <span class=\"currency-code\">";
                    // line 17
                    echo $this->getAttribute(($context["current_currency"] ?? null), "code", []);
                    echo "</span>
            ";
                } else {
                    // line 19
                    echo "              <span class=\"symbol\">";
                    echo $this->getAttribute(($context["current_currency"] ?? null), "symbol_right", []);
                    echo "</span>
              <span class=\"currency-title\">";
                    // line 20
                    echo $this->getAttribute(($context["current_currency"] ?? null), "title", []);
                    echo "</span>
              <span class=\"currency-code\">";
                    // line 21
                    echo $this->getAttribute(($context["current_currency"] ?? null), "code", []);
                    echo "</span>
            ";
                }
                // line 23
                echo "          </span>
        </button>
        <div class=\"dropdown-menu j-dropdown\">
          <ul class=\"j-menu\">
            ";
                // line 27
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(($context["currencies"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["currency"]) {
                    // line 28
                    echo "              ";
                    if ($this->getAttribute($context["currency"], "symbol_left", [])) {
                        // line 29
                        echo "                <li>
                  <a class=\"currency-select\" data-name=\"";
                        // line 30
                        echo $this->getAttribute($context["currency"], "code", []);
                        echo "\">
                    <span class=\"currency-symbol\">";
                        // line 31
                        echo $this->getAttribute($context["currency"], "symbol_left", []);
                        echo "</span>
                    <span class=\"currency-title-dropdown\">";
                        // line 32
                        echo $this->getAttribute($context["currency"], "title", []);
                        echo "</span>
                    <span class=\"currency-code-dropdown\">";
                        // line 33
                        echo $this->getAttribute($context["currency"], "code", []);
                        echo "</span>
                  </a>
                </li>
              ";
                    } else {
                        // line 37
                        echo "                <li>
                  <a class=\"currency-select\" data-name=\"";
                        // line 38
                        echo $this->getAttribute($context["currency"], "code", []);
                        echo "\">
                    <span class=\"currency-symbol\">";
                        // line 39
                        echo $this->getAttribute($context["currency"], "symbol_right", []);
                        echo "</span>
                    <span class=\"currency-title-dropdown\">";
                        // line 40
                        echo $this->getAttribute($context["currency"], "title", []);
                        echo "</span>
                    <span class=\"currency-code-dropdown\">";
                        // line 41
                        echo $this->getAttribute($context["currency"], "code", []);
                        echo "</span>
                  </a>
                </li>
              ";
                    }
                    // line 45
                    echo "            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['currency'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 46
                echo "          </ul>
        </div>
      </div>
      <input type=\"hidden\" name=\"code\" value=\"\"/>
      <input type=\"hidden\" name=\"redirect\" value=\"";
                // line 50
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
        return "journal3/template/common/currency.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  166 => 50,  160 => 46,  154 => 45,  147 => 41,  143 => 40,  139 => 39,  135 => 38,  132 => 37,  125 => 33,  121 => 32,  117 => 31,  113 => 30,  110 => 29,  107 => 28,  103 => 27,  97 => 23,  92 => 21,  88 => 20,  83 => 19,  78 => 17,  74 => 16,  69 => 15,  67 => 14,  60 => 10,  57 => 9,  51 => 8,  48 => 7,  45 => 6,  42 => 5,  37 => 4,  34 => 3,  32 => 2,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/common/currency.twig", "");
    }
}
