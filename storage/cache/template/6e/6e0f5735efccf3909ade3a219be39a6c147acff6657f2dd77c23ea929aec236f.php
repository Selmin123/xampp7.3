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

/* journal3/template/journal3/module/links_menu.twig */
class __TwigTemplate_eb0cec92034601f1c1a0f19d11b4b0cee7f0668952015b9a02b5617bc4a502db extends \Twig\Template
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
        // line 21
        $context["self"] = $this;
        // line 22
        if (($context["items"] ?? null)) {
            // line 23
            echo "  <div class=\"";
            echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ($context["classes"] ?? null)], "method");
            echo "\">
    ";
            // line 24
            if (($context["title"] ?? null)) {
                // line 25
                echo "      <h3 class=\"title module-title\">";
                echo ($context["title"] ?? null);
                echo "</h3>
    ";
            }
            // line 27
            echo "    <ul class=\"module-body\">
      ";
            // line 28
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 29
                echo "        ";
                echo $context["self"]->getrenderLinksMenu(($context["j3"] ?? null), $context["item"]);
                echo "
      ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 31
            echo "    </ul>
  </div>
";
        }
    }

    // line 1
    public function getrenderLinksMenu($__j3__ = null, $__item__ = null, $__display__ = null, ...$__varargs__)
    {
        $context = $this->env->mergeGlobals([
            "j3" => $__j3__,
            "item" => $__item__,
            "display" => $__display__,
            "varargs" => $__varargs__,
        ]);

        $blocks = [];

        ob_start(function () { return ''; });
        try {
            // line 2
            echo "  ";
            $context["self"] = $this;
            // line 3
            echo "  <li class=\"";
            echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute(($context["item"] ?? null), "classes", [])], "method");
            echo "\">
    ";
            // line 4
            if ($this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "href", [])) {
                // line 5
                echo "      <a href=\"";
                echo $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "href", []);
                echo "\" ";
                echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute(($context["item"] ?? null), "link", [])], "method");
                echo ">
        ";
                // line 6
                echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute(($context["item"] ?? null), "title", []), 1 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "classes", [])], "method");
                echo "
        ";
                // line 7
                if ($this->getAttribute(($context["item"] ?? null), "label", [])) {
                    // line 8
                    echo "          <span class=\"menu-label\">";
                    echo $this->getAttribute(($context["item"] ?? null), "label", []);
                    echo "</span>
        ";
                }
                // line 10
                echo "      </a>
    ";
            } else {
                // line 12
                echo "      <a>
        ";
                // line 13
                echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute(($context["item"] ?? null), "title", []), 1 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "classes", [])], "method");
                echo "
        ";
                // line 14
                if ($this->getAttribute(($context["item"] ?? null), "label", [])) {
                    // line 15
                    echo "          <span class=\"menu-label\">";
                    echo $this->getAttribute(($context["item"] ?? null), "label", []);
                    echo "</span>
        ";
                }
                // line 17
                echo "      </a>
    ";
            }
            // line 19
            echo "  </li>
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
        return "journal3/template/journal3/module/links_menu.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  136 => 19,  132 => 17,  126 => 15,  124 => 14,  120 => 13,  117 => 12,  113 => 10,  107 => 8,  105 => 7,  101 => 6,  94 => 5,  92 => 4,  87 => 3,  84 => 2,  70 => 1,  63 => 31,  54 => 29,  50 => 28,  47 => 27,  41 => 25,  39 => 24,  34 => 23,  32 => 22,  30 => 21,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/module/links_menu.twig", "");
    }
}
