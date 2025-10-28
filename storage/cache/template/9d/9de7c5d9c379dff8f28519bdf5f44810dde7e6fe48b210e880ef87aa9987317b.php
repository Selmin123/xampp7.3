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

/* journal3/template/journal3/module/newsletter.twig */
class __TwigTemplate_4facc9f9702f1daab2a07d0f33ff24ef76428a351bd75ce8ba22325c147ad66b extends \Twig\Template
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
  ";
        // line 2
        if (($context["title"] ?? null)) {
            // line 3
            echo "    <h3 class=\"title module-title\">";
            echo ($context["title"] ?? null);
            echo "</h3>
  ";
        }
        // line 5
        echo "  <div class=\"module-body\">
    ";
        // line 6
        if (($context["text"] ?? null)) {
            // line 7
            echo "      <div class=\"newsletter-text\">";
            echo ($context["text"] ?? null);
            echo "</div>
    ";
        }
        // line 9
        echo "    <div class=\"newsletter-form\">
      <form action=\"";
        // line 10
        echo ($context["action"] ?? null);
        echo "\" method=\"post\" enctype=\"multipart/form-data\" class=\"form-horizontal\">
        <div class=\"input-group\">
          <input type=\"text\" name=\"email\" placeholder=\"";
        // line 12
        echo ($context["placeholder"] ?? null);
        echo "\" class=\"form-control newsletter-email\"/>
          <span class=\"input-group-btn\">
              <button type=\"submit\" class=\"btn btn-primary\" ";
        // line 14
        if (((($context["buttonType"] ?? null) == "icon") && ($context["tooltipStatus"] ?? null))) {
            echo "data-toggle=\"tooltip\" data-tooltip-class=\"newsletter-tooltip-";
            echo ($context["module_id"] ?? null);
            echo "\" data-placement=\"";
            echo ($context["tooltipPosition"] ?? null);
            echo "\" title=\"";
            echo ($context["tooltipText"] ?? null);
            echo "\"";
        }
        echo " data-loading-text=\"<span>";
        echo ($context["buttonText"] ?? null);
        echo "</span>\"><span>";
        echo ($context["buttonText"] ?? null);
        echo "</span></button>
            </span>
        </div>
        ";
        // line 17
        if (($context["captcha"] ?? null)) {
            // line 18
            echo "        <div class=\"input-captcha\">";
            echo ($context["captcha"] ?? null);
            echo "</div>
        ";
        }
        // line 20
        echo "        ";
        if (($context["agree_data"] ?? null)) {
            // line 21
            echo "          <div class=\"checkbox\">
            <label>
              <input type=\"checkbox\" name=\"agree\" value=\"1\"/>
              ";
            // line 24
            echo $this->getAttribute(($context["agree_data"] ?? null), "text", []);
            echo "
            </label>
          </div>
        ";
        }
        // line 28
        echo "      </form>
    </div>
  </div>
</div>
";
    }

    public function getTemplateName()
    {
        return "journal3/template/journal3/module/newsletter.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  108 => 28,  101 => 24,  96 => 21,  93 => 20,  87 => 18,  85 => 17,  67 => 14,  62 => 12,  57 => 10,  54 => 9,  48 => 7,  46 => 6,  43 => 5,  37 => 3,  35 => 2,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/module/newsletter.twig", "");
    }
}
