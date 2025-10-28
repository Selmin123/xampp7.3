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

/* journal3/template/common/search.twig */
class __TwigTemplate_56f388e74a432e2195a4916a02f4a10f837d971e7e9850be4d35d54d9a238ff3 extends \Twig\Template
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
        // line 9
        $context["self"] = $this;
        // line 10
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogSearchStatus"], "method")) {
            // line 11
            echo "<div id=\"search\" class=\"dropdown\">
  <button class=\"dropdown-toggle search-trigger\" data-toggle=\"dropdown\"></button>
  <div class=\"dropdown-menu j-dropdown\">
    <div class=\"header-search\">
      ";
            // line 15
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "searchStyleSearchCategoriesSelectorStatus"], "method") && ($context["categories"] ?? null))) {
                // line 16
                echo "        <div class=\"search-categories dropdown drop-menu\">
          <div class=\"search-categories-button dropdown-toggle\" data-toggle=\"dropdown\">";
                // line 17
                echo ((($context["category_id"] ?? null)) ? (($context["category"] ?? null)) : ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "searchStyleSearchCategories"], "method")));
                echo "</div>

          <div class=\"dropdown-menu j-dropdown\">
              <ul class=\"j-menu\">
                <li data-category_id=\"0\" class=\"category-level-1\"><a>";
                // line 21
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "searchStyleSearchCategories"], "method");
                echo "</a></li>
                ";
                // line 22
                echo $context["self"]->getrenderSearchCategories(($context["j3"] ?? null), ($context["categories"] ?? null), ($context["category_id"] ?? null), 1);
                echo "
              </ul>
          </div>
        </div>
      ";
            }
            // line 27
            echo "      <input type=\"text\" name=\"search\" value=\"";
            echo ($context["search"] ?? null);
            echo "\" placeholder=\"";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "searchStyleSearchPlaceholder"], "method");
            echo "\" class=\"search-input\" data-category_id=\"";
            echo ($context["category_id"] ?? null);
            echo "\"/>
      <button type=\"button\" class=\"search-button\" data-search-url=\"";
            // line 28
            echo ($context["search_url"] ?? null);
            echo "\"></button>
    </div>
  </div>
</div>
";
        }
    }

    // line 1
    public function getrenderSearchCategories($__j3__ = null, $__categories__ = null, $__category_id__ = null, $__index__ = null, ...$__varargs__)
    {
        $context = $this->env->mergeGlobals([
            "j3" => $__j3__,
            "categories" => $__categories__,
            "category_id" => $__category_id__,
            "index" => $__index__,
            "varargs" => $__varargs__,
        ]);

        $blocks = [];

        ob_start(function () { return ''; });
        try {
            // line 2
            echo "  ";
            $context["self"] = $this;
            // line 3
            echo "  ";
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["categories"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
                // line 4
                echo "    ";
                $context["classes"] = ["selected" => ($this->getAttribute($context["category"], "category_id", []) == ($context["category_id"] ?? null))];
                // line 5
                echo "    <li data-category_id=\"";
                echo $this->getAttribute($context["category"], "category_id", []);
                echo "\" class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ($context["classes"] ?? null)], "method");
                echo " category-level-";
                echo ($context["index"] ?? null);
                echo "\"><a>";
                echo $this->getAttribute($context["category"], "title", []);
                echo "</a></li>
    ";
                // line 6
                echo $context["self"]->getrenderSearchCategories(($context["j3"] ?? null), $this->getAttribute($context["category"], "items", []), ($context["category_id"] ?? null), (($context["index"] ?? null) + 1));
                echo "
  ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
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
        return "journal3/template/common/search.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  120 => 6,  109 => 5,  106 => 4,  101 => 3,  98 => 2,  83 => 1,  73 => 28,  64 => 27,  56 => 22,  52 => 21,  45 => 17,  42 => 16,  40 => 15,  34 => 11,  32 => 10,  30 => 9,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/common/search.twig", "");
    }
}
