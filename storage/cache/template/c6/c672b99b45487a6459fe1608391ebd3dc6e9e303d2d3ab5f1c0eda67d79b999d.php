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

/* journal3/template/common/footer.twig */
class __TwigTemplate_53cfcc7954800358d983f3e94339c3fd3a56be3a1b7ba25b87275ade6ab3b86b extends \Twig\Template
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
        if ( !(isset($context["j3"]) || array_key_exists("j3", $context))) {
            // line 2
            echo "  <style>
    body {
      display: none !important;
    }
  </style>
  <script>
    window.location = 'index.php?route=journal3/startup/error';
  </script>
";
        }
        // line 11
        echo $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/layout", 1 => "bottom"], "method");
        echo "

";
        // line 13
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")) {
            // line 14
            echo "
<footer>
  ";
            // line 16
            echo ($context["footer_menu"] ?? null);
            echo "
</footer>

";
        }
        // line 20
        echo "</div><!-- .site-wrapper -->

";
        // line 22
        echo $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/layout", 1 => "bottom_menu"], "method");
        echo "

";
        // line 24
        echo $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/layout", 1 => "side_menu"], "method");
        echo "

";
        // line 26
        echo $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/layout", 1 => "notification"], "method");
        echo "

";
        // line 28
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "getScripts", [0 => "footer"], "method"));
        foreach ($context['_seq'] as $context["_key"] => $context["script"]) {
            // line 29
            echo "<script src=\"";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "staticUrl", [0 => $context["script"], 1 => false], "method");
            echo "\" ";
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "performanceJSDefer"], "method")) {
                echo " defer ";
            }
            echo "></script>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['script'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 31
        echo "
";
        // line 32
        if ($this->getAttribute(($context["j3"] ?? null), "canLiveReload", [], "method")) {
            // line 33
            echo "<script src=\"http://";
            echo $this->getAttribute(($context["j3"] ?? null), "getHost", [], "method");
            echo ":35729/livereload.js?snipver=1\" async></script>
";
        }
        // line 35
        echo "
";
        // line 36
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "customJS"], "method")) {
            // line 37
            echo "<script type=\"text/javascript\">";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "customJS"], "method");
            echo "</script>
";
        }
        // line 39
        echo "
";
        // line 40
        if (( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "customCodeFooter"], "method"))) {
            // line 41
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "customCodeFooter"], "method");
            echo "
";
        }
        // line 43
        echo "
";
        // line 44
        if (( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "scrollTop"], "method"))) {
            // line 45
            echo "<div class=\"scroll-top\">
  <i class=\"fa fa-angle-up\"></i>
</div>
";
        }
        // line 49
        echo "
</body>
</html>
";
    }

    public function getTemplateName()
    {
        return "journal3/template/common/footer.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  140 => 49,  134 => 45,  132 => 44,  129 => 43,  124 => 41,  122 => 40,  119 => 39,  113 => 37,  111 => 36,  108 => 35,  102 => 33,  100 => 32,  97 => 31,  84 => 29,  80 => 28,  75 => 26,  70 => 24,  65 => 22,  61 => 20,  54 => 16,  50 => 14,  48 => 13,  43 => 11,  32 => 2,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/common/footer.twig", "");
    }
}
