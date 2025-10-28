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

/* journal3/template/journal3/module/top_menu.twig */
class __TwigTemplate_304c6525396b3ab38b0b51aeb27ea9dcba77ff56ef8e9a6bac9ac37e66cf053b extends \Twig\Template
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
        // line 26
        $context["self"] = $this;
        // line 27
        if (($context["items"] ?? null)) {
            // line 28
            echo "  <div class=\"";
            echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ($context["classes"] ?? null)], "method");
            echo "\">
    <ul class=\"j-menu\">
      ";
            // line 30
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 31
                echo "        ";
                echo $context["self"]->getrenderTopMenu(($context["j3"] ?? null), $context["item"]);
                echo "
      ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 33
            echo "    </ul>
  </div>
";
        }
    }

    // line 1
    public function getrenderTopMenu($__j3__ = null, $__item__ = null, ...$__varargs__)
    {
        $context = $this->env->mergeGlobals([
            "j3" => $__j3__,
            "item" => $__item__,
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
            if ($this->getAttribute(($context["item"] ?? null), "items", [])) {
                // line 5
                echo "      ";
                if ($this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "href", [])) {
                    // line 6
                    echo "        <a href=\"";
                    echo $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "href", []);
                    echo "\" ";
                    echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute(($context["item"] ?? null), "link", [])], "method");
                    echo " class=\"dropdown-toggle\" data-toggle=\"dropdown\">";
                    echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute(($context["item"] ?? null), "title", []), 1 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "classes", [])], "method");
                    echo "</a>
      ";
                } else {
                    // line 8
                    echo "        <a class=\"dropdown-toggle\" data-toggle=\"dropdown\">";
                    echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute(($context["item"] ?? null), "title", []), 1 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "classes", [])], "method");
                    echo "</a>
      ";
                }
                // line 10
                echo "      <div class=\"dropdown-menu j-dropdown\">
        <ul class=\"j-menu\">
          ";
                // line 12
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable($this->getAttribute(($context["item"] ?? null), "items", []));
                foreach ($context['_seq'] as $context["_key"] => $context["subitem"]) {
                    // line 13
                    echo "            ";
                    echo $context["self"]->getrenderTopMenu(($context["j3"] ?? null), $context["subitem"]);
                    echo "
          ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['subitem'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 15
                echo "        </ul>
      </div>
    ";
            } else {
                // line 18
                echo "      ";
                if ($this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "href", [])) {
                    // line 19
                    echo "        <a href=\"";
                    echo $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "href", []);
                    echo "\" ";
                    echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute(($context["item"] ?? null), "link", [])], "method");
                    echo ">";
                    echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute(($context["item"] ?? null), "title", []), 1 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "classes", [])], "method");
                    echo "</a>
      ";
                } else {
                    // line 21
                    echo "        <a>";
                    echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute(($context["item"] ?? null), "title", []), 1 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "classes", [])], "method");
                    echo "</a>
      ";
                }
                // line 23
                echo "    ";
            }
            // line 24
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
        return "journal3/template/journal3/module/top_menu.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  146 => 24,  143 => 23,  137 => 21,  127 => 19,  124 => 18,  119 => 15,  110 => 13,  106 => 12,  102 => 10,  96 => 8,  86 => 6,  83 => 5,  81 => 4,  76 => 3,  73 => 2,  60 => 1,  53 => 33,  44 => 31,  40 => 30,  34 => 28,  32 => 27,  30 => 26,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/module/top_menu.twig", "");
    }
}
