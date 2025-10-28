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

/* journal3/template/journal3/module/manufacturers.twig */
class __TwigTemplate_f764537a6bf5ad9773fefe17eee0526eb7e12867e552d5d114962f486550ff63 extends \Twig\Template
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
        // line 23
        $context["self"] = $this;
        // line 24
        echo "<div class=\"";
        echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ($context["classes"] ?? null)], "method");
        echo "\">
  <div class=\"module-body\">
  ";
        // line 27
        echo "  ";
        if ((($context["sectionsDisplay"] ?? null) == "blocks")) {
            // line 28
            echo "    ";
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 29
                echo "      <div class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "classes", [])], "method");
                echo "\">
        ";
                // line 30
                if ($this->getAttribute($context["item"], "title", [])) {
                    // line 31
                    echo "          <h3 class=\"title module-title\">";
                    echo $this->getAttribute($context["item"], "title", []);
                    echo "</h3>
        ";
                }
                // line 33
                echo "        ";
                echo $context["self"]->getrenderManufacturersItem($context["item"], $context);
                echo "
      </div>
    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 36
            echo "  ";
        }
        // line 37
        echo "  ";
        // line 38
        echo "  ";
        if ((($context["sectionsDisplay"] ?? null) == "tabs")) {
            // line 39
            echo "    <ul class=\"nav nav-tabs\">
      ";
            // line 40
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 41
                echo "        <li class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "tab_classes", [])], "method");
                echo "\">
          <a href=\"#";
                // line 42
                echo ($context["id"] ?? null);
                echo "-tab-";
                echo $this->getAttribute($context["loop"], "index", []);
                echo "\" data-toggle=\"tab\">";
                echo $this->getAttribute($context["item"], "title", []);
                echo "</a>
        </li>
      ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['length'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 45
            echo "    </ul>
    <div class=\"tab-content\">
      ";
            // line 47
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 48
                echo "        <div class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "classes", [])], "method");
                echo "\" id=\"";
                echo ($context["id"] ?? null);
                echo "-tab-";
                echo $this->getAttribute($context["loop"], "index", []);
                echo "\">
          ";
                // line 49
                echo $context["self"]->getrenderManufacturersItem($context["item"], $context);
                echo "
        </div>
      ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['length'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 52
            echo "    </div>
  ";
        }
        // line 54
        echo "  ";
        // line 55
        echo "  ";
        if ((($context["sectionsDisplay"] ?? null) == "accordion")) {
            // line 56
            echo "    <div class=\"panel-group\" id=\"";
            echo ($context["id"] ?? null);
            echo "-collapse\">
      ";
            // line 57
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 58
                echo "        <div class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "classes", [])], "method");
                echo "\">
          <div class=\"panel-heading\">
            <h4 class=\"panel-title\">
              <a href=\"#";
                // line 61
                echo ($context["id"] ?? null);
                echo "-collapse-";
                echo $this->getAttribute($context["loop"], "index", []);
                echo "\" class=\"accordion-toggle collapsed\" data-toggle=\"collapse\" data-parent=\"#";
                echo ($context["id"] ?? null);
                echo "-collapse\" aria-expanded=\"false\">
                ";
                // line 62
                echo $this->getAttribute($context["item"], "title", []);
                echo "
                <i class=\"fa fa-caret-down\"></i>
              </a>
            </h4>
          </div>
          <div class=\"";
                // line 67
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "panel_classes", [])], "method");
                echo "\" id=\"";
                echo ($context["id"] ?? null);
                echo "-collapse-";
                echo $this->getAttribute($context["loop"], "index", []);
                echo "\">
            <div class=\"panel-body\">
              ";
                // line 69
                echo $context["self"]->getrenderManufacturersItem($context["item"], $context);
                echo "
            </div>
          </div>
        </div>
      ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['length'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 74
            echo "    </div>
  ";
        }
        // line 76
        echo "  ";
        // line 77
        echo "  ";
        if ((($context["sectionsDisplay"] ?? null) == "isotope")) {
            // line 78
            echo "    <ul class=\"nav nav-tabs\">
      ";
            // line 79
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 80
                echo "        <li class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "tab_classes", [])], "method");
                echo "\">
          <a data-filter=\".";
                // line 81
                echo ($context["id"] ?? null);
                echo "-section-";
                echo $this->getAttribute($context["loop"], "index", []);
                echo "\">";
                echo $this->getAttribute($context["item"], "title", []);
                echo "</a>
        </li>
      ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['length'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 84
            echo "    </ul>
    <div class=\"manufacturer-";
            // line 85
            echo ($context["display"] ?? null);
            echo " isotope-grid\">
      ";
            // line 86
            $this->loadTemplate((("journal3/template/journal3/manufacturer_" . ($context["display"] ?? null)) . ".twig"), "journal3/template/journal3/module/manufacturers.twig", 86)->display($context);
            // line 87
            echo "    </div>
  ";
        }
        // line 89
        echo "  </div>
</div>
";
    }

    // line 1
    public function getrenderManufacturersItem($__item__ = null, $__context__ = null, ...$__varargs__)
    {
        $context = $this->env->mergeGlobals([
            "item" => $__item__,
            "context" => $__context__,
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
            $context["manufacturers"] = $this->getAttribute(($context["item"] ?? null), "manufacturers", []);
            // line 4
            echo "  ";
            if ($this->getAttribute(($context["context"] ?? null), "carousel", [])) {
                // line 5
                echo "    <div class=\"swiper\" data-items-per-row='";
                echo twig_jsonencode_filter($this->getAttribute(($context["context"] ?? null), "itemsPerRow", []), twig_constant("JSON_FORCE_OBJECT"));
                echo "' data-options='";
                echo twig_jsonencode_filter($this->getAttribute(($context["context"] ?? null), "carouselOptions", []), twig_constant("JSON_FORCE_OBJECT"));
                echo "'>
      <div class=\"swiper-container\" ";
                // line 6
                if ($this->getAttribute(($context["j3"] ?? null), "isRTL", [], "method")) {
                    echo "dir=\"rtl\"";
                }
                echo ">
        <div class=\"swiper-wrapper manufacturer-grid\">
          ";
                // line 8
                $this->loadTemplate("journal3/template/journal3/manufacturer_grid.twig", "journal3/template/journal3/module/manufacturers.twig", 8)->display(twig_array_merge($context, ($context["context"] ?? null)));
                // line 9
                echo "        </div>
      </div>
      <div class=\"swiper-buttons\">
        <div class=\"swiper-button-prev\"></div>
        <div class=\"swiper-button-next\"></div>
      </div>
      <div class=\"swiper-pagination\"></div>
    </div>
  ";
            } else {
                // line 18
                echo "    <div class=\"manufacturer-grid\">
      ";
                // line 19
                $this->loadTemplate("journal3/template/journal3/manufacturer_grid.twig", "journal3/template/journal3/module/manufacturers.twig", 19)->display(twig_array_merge($context, ($context["context"] ?? null)));
                // line 20
                echo "    </div>
  ";
            }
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
        return "journal3/template/journal3/module/manufacturers.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  380 => 20,  378 => 19,  375 => 18,  364 => 9,  362 => 8,  355 => 6,  348 => 5,  345 => 4,  342 => 3,  339 => 2,  326 => 1,  320 => 89,  316 => 87,  314 => 86,  310 => 85,  307 => 84,  286 => 81,  281 => 80,  264 => 79,  261 => 78,  258 => 77,  256 => 76,  252 => 74,  233 => 69,  224 => 67,  216 => 62,  208 => 61,  201 => 58,  184 => 57,  179 => 56,  176 => 55,  174 => 54,  170 => 52,  153 => 49,  144 => 48,  127 => 47,  123 => 45,  102 => 42,  97 => 41,  80 => 40,  77 => 39,  74 => 38,  72 => 37,  69 => 36,  59 => 33,  53 => 31,  51 => 30,  46 => 29,  41 => 28,  38 => 27,  32 => 24,  30 => 23,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/module/manufacturers.twig", "");
    }
}
