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

/* journal3/template/journal3/module/main_menu.twig */
class __TwigTemplate_3ea5442fe7a6fbf4016357484b44ae5568659b82320470f8e78d63ec97ef73b4 extends \Twig\Template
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
        // line 33
        $context["self"] = $this;
        // line 34
        if (($context["items"] ?? null)) {
            // line 35
            echo "  ";
            $context["isMobile"] = $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "hasClass", [0 => "mobile-header-active"], "method");
            // line 36
            echo "  ";
            if (($context["first"] ?? null)) {
                // line 37
                echo "  <div class=\"menu-trigger menu-item main-menu-item\"><ul class=\"j-menu\"><li><a>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "menuTriggerText"], "method");
                echo "</a></li></ul></div>
  ";
            }
            // line 39
            echo "  <div id=\"";
            echo ($context["id"] ?? null);
            echo "\" class=\"";
            echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ($context["classes"] ?? null)], "method");
            echo "\">
    <ul class=\"j-menu\">";
            // line 40
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 41
                echo "      ";
                $context["cid"] = $this->getAttribute(($context["j3"] ?? null), "uniqueId", [0 => "collapse-"], "method");
                // line 42
                echo "      <li class=\"";
                echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute($context["item"], "classes", [])], "method");
                echo " ";
                if ((($context["isMobile"] ?? null) && $this->getAttribute($context["item"], "isOpen", []))) {
                    echo "open";
                }
                echo "\" ";
                if ($this->getAttribute($context["item"], "isOpen", [])) {
                    echo "data-is-open";
                }
                echo ">
        ";
                // line 43
                if ($this->getAttribute($context["item"], "items", [])) {
                    // line 44
                    echo "          ";
                    if ($this->getAttribute($this->getAttribute($context["item"], "link", []), "href", [])) {
                        // line 45
                        echo "            <a href=\"";
                        echo $this->getAttribute($this->getAttribute($context["item"], "link", []), "href", []);
                        echo "\" ";
                        echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute($context["item"], "link", [])], "method");
                        echo " ";
                        if ((($context["display"] ?? null) == "dropdown")) {
                            echo " class=\"dropdown-toggle\" data-toggle=\"dropdown\" ";
                        } else {
                            echo " class=\"collapse-toggle\"";
                        }
                        echo ">
              ";
                        // line 46
                        echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute($context["item"], "title", []), 1 => $this->getAttribute($this->getAttribute($context["item"], "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute($context["item"], "link", []), "classes", [])], "method");
                        echo "
              <span class=\"open-menu collapsed\" data-toggle=\"collapse\" data-target=\"#";
                        // line 47
                        echo ($context["cid"] ?? null);
                        echo "\" ";
                        if ((($context["isMobile"] ?? null) && $this->getAttribute($context["item"], "isOpen", []))) {
                            echo "aria-expanded=\"true\"";
                        }
                        echo "><i class=\"fa fa-plus\"></i></span>
              ";
                        // line 48
                        if ($this->getAttribute($context["item"], "label", [])) {
                            // line 49
                            echo "                <span class=\"menu-label\">";
                            echo $this->getAttribute($context["item"], "label", []);
                            echo "</span>
              ";
                        }
                        // line 51
                        echo "            </a>
          ";
                    } else {
                        // line 53
                        echo "            <a ";
                        if ((($context["display"] ?? null) == "dropdown")) {
                            echo " class=\"dropdown-toggle\" data-toggle=\"dropdown\" ";
                        } else {
                            echo " class=\"collapse-toggle\"";
                        }
                        echo ">
              ";
                        // line 54
                        echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute($context["item"], "title", []), 1 => $this->getAttribute($this->getAttribute($context["item"], "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute($context["item"], "link", []), "classes", [])], "method");
                        echo "
              <span class=\"open-menu collapsed\" data-toggle=\"collapse\" data-target=\"#";
                        // line 55
                        echo ($context["cid"] ?? null);
                        echo "\" ";
                        if ((($context["isMobile"] ?? null) && $this->getAttribute($context["item"], "isOpen", []))) {
                            echo "aria-expanded=\"true\"";
                        }
                        echo "><i class=\"fa fa-plus\"></i></span>
              ";
                        // line 56
                        if ($this->getAttribute($context["item"], "label", [])) {
                            // line 57
                            echo "                <span class=\"menu-label\">";
                            echo $this->getAttribute($context["item"], "label", []);
                            echo "</span>
              ";
                        }
                        // line 59
                        echo "            </a>
          ";
                    }
                    // line 61
                    echo "          ";
                    if (($this->getAttribute($context["item"], "type", []) == "multilevel")) {
                        // line 62
                        echo "            <div class=\"";
                        echo (((($context["display"] ?? null) == "dropdown")) ? ("dropdown-menu j-dropdown") : ("collapse"));
                        echo " ";
                        if ((($context["isMobile"] ?? null) && $this->getAttribute($context["item"], "isOpen", []))) {
                            echo "in";
                        }
                        echo "\" id=\"";
                        echo ($context["cid"] ?? null);
                        echo "\">
              <ul class=\"j-menu\">
                ";
                        // line 64
                        $context['_parent'] = $context;
                        $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["item"], "items", []));
                        foreach ($context['_seq'] as $context["_key"] => $context["subitem"]) {
                            // line 65
                            echo "                  ";
                            echo $context["self"]->getrenderMenu(($context["j3"] ?? null), $context["subitem"], ($context["display"] ?? null));
                            echo "
                ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['subitem'], $context['_parent'], $context['loop']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 67
                        echo "              </ul>
            </div>
          ";
                    }
                    // line 70
                    echo "          ";
                    if (($this->getAttribute($context["item"], "type", []) == "megamenu")) {
                        // line 71
                        echo "            <div class=\"";
                        echo (((($context["display"] ?? null) == "dropdown")) ? ("dropdown-menu j-dropdown") : ("collapse"));
                        echo " ";
                        if ((($context["isMobile"] ?? null) && $this->getAttribute($context["item"], "isOpen", []))) {
                            echo "in";
                        }
                        echo "\" id=\"";
                        echo ($context["cid"] ?? null);
                        echo "\">
              <div class=\"mega-menu-content\">";
                        // line 72
                        echo $this->getAttribute($context["item"], "items", []);
                        echo "</div>
            </div>
          ";
                    }
                    // line 75
                    echo "          ";
                    if (($this->getAttribute($context["item"], "type", []) == "flyout")) {
                        // line 76
                        echo "            <div class=\"";
                        echo (((($context["display"] ?? null) == "dropdown")) ? ("dropdown-menu j-dropdown") : ("collapse"));
                        echo " ";
                        if ((($context["isMobile"] ?? null) && $this->getAttribute($context["item"], "isOpen", []))) {
                            echo "in";
                        }
                        echo "\" id=\"";
                        echo ($context["cid"] ?? null);
                        echo "\">
              ";
                        // line 77
                        echo $this->getAttribute($context["item"], "items", []);
                        echo "
            </div>
          ";
                    }
                    // line 80
                    echo "        ";
                } else {
                    // line 81
                    echo "          ";
                    if ($this->getAttribute($this->getAttribute($context["item"], "link", []), "href", [])) {
                        // line 82
                        echo "            <a href=\"";
                        echo $this->getAttribute($this->getAttribute($context["item"], "link", []), "href", []);
                        echo "\" ";
                        echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute($context["item"], "link", [])], "method");
                        echo ">
              ";
                        // line 83
                        echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute($context["item"], "title", []), 1 => $this->getAttribute($this->getAttribute($context["item"], "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute($context["item"], "link", []), "classes", [])], "method");
                        echo "
              ";
                        // line 84
                        if ($this->getAttribute($context["item"], "label", [])) {
                            // line 85
                            echo "                <span class=\"menu-label\">";
                            echo $this->getAttribute($context["item"], "label", []);
                            echo "</span>
              ";
                        }
                        // line 87
                        echo "            </a>
          ";
                    } else {
                        // line 89
                        echo "            <a>
              ";
                        // line 90
                        echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute($context["item"], "title", []), 1 => $this->getAttribute($this->getAttribute($context["item"], "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute($context["item"], "link", []), "classes", [])], "method");
                        echo "
              ";
                        // line 91
                        if ($this->getAttribute($context["item"], "label", [])) {
                            // line 92
                            echo "                <span class=\"menu-label\">";
                            echo $this->getAttribute($context["item"], "label", []);
                            echo "</span>
              ";
                        }
                        // line 94
                        echo "            </a>
          ";
                    }
                    // line 96
                    echo "        ";
                }
                // line 97
                echo "      </li>
    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 99
            echo "    </ul>
  </div>
";
        }
    }

    // line 1
    public function getrenderMenu($__j3__ = null, $__item__ = null, $__display__ = null, ...$__varargs__)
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
            echo "  ";
            $context["cid"] = $this->getAttribute(($context["j3"] ?? null), "uniqueId", [0 => "collapse-"], "method");
            // line 4
            echo "  <li class=\"";
            echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => $this->getAttribute(($context["item"] ?? null), "classes", [])], "method");
            echo "\">
    ";
            // line 5
            if ($this->getAttribute(($context["item"] ?? null), "items", [])) {
                // line 6
                echo "      ";
                if ($this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "href", [])) {
                    // line 7
                    echo "        <a href=\"";
                    echo $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "href", []);
                    echo "\" ";
                    echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute(($context["item"] ?? null), "link", [])], "method");
                    echo " ";
                    if ((($context["display"] ?? null) == "dropdown")) {
                        echo " class=\"dropdown-toggle\" data-toggle=\"dropdown\" ";
                    } else {
                        echo " class=\"collapse-toggle\"";
                    }
                    echo ">
          ";
                    // line 8
                    echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute(($context["item"] ?? null), "title", []), 1 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "classes", [])], "method");
                    echo "
          <span class=\"open-menu collapsed\" data-toggle=\"collapse\" data-target=\"#";
                    // line 9
                    echo ($context["cid"] ?? null);
                    echo "\"><i class=\"fa fa-plus\"></i></span>
        </a>
      ";
                } else {
                    // line 12
                    echo "        <a ";
                    if ((($context["display"] ?? null) == "dropdown")) {
                        echo " class=\"dropdown-toggle\" data-toggle=\"dropdown\" ";
                    } else {
                        echo " class=\"collapse-toggle\"";
                    }
                    echo ">
          ";
                    // line 13
                    echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute(($context["item"] ?? null), "title", []), 1 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "classes", [])], "method");
                    echo "
          <span class=\"open-menu collapsed\" data-toggle=\"collapse\" data-target=\"#";
                    // line 14
                    echo ($context["cid"] ?? null);
                    echo "\"><i class=\"fa fa-plus\"></i></span>
        </a>
      ";
                }
                // line 17
                echo "     <div class=\"";
                echo (((($context["display"] ?? null) == "dropdown")) ? ("dropdown-menu j-dropdown") : ("collapse"));
                echo "\" id=\"";
                echo ($context["cid"] ?? null);
                echo "\">
       <ul class=\"j-menu\">
         ";
                // line 19
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable($this->getAttribute(($context["item"] ?? null), "items", []));
                foreach ($context['_seq'] as $context["_key"] => $context["subitem"]) {
                    // line 20
                    echo "           ";
                    echo $context["self"]->getrenderMenu(($context["j3"] ?? null), $context["subitem"], ($context["display"] ?? null));
                    echo "
         ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['subitem'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 22
                echo "       </ul>
     </div>
    ";
            } else {
                // line 25
                echo "      ";
                if ($this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "href", [])) {
                    // line 26
                    echo "        <a href=\"";
                    echo $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "href", []);
                    echo "\" ";
                    echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute(($context["item"] ?? null), "link", [])], "method");
                    echo ">";
                    echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute(($context["item"] ?? null), "title", []), 1 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "classes", [])], "method");
                    echo "</a>
      ";
                } else {
                    // line 28
                    echo "        <a>";
                    echo $this->getAttribute(($context["j3"] ?? null), "countBadge", [0 => $this->getAttribute(($context["item"] ?? null), "title", []), 1 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "total", []), 2 => $this->getAttribute($this->getAttribute(($context["item"] ?? null), "link", []), "classes", [])], "method");
                    echo "</a>
      ";
                }
                // line 30
                echo "    ";
            }
            // line 31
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
        return "journal3/template/journal3/module/main_menu.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  406 => 31,  403 => 30,  397 => 28,  387 => 26,  384 => 25,  379 => 22,  370 => 20,  366 => 19,  358 => 17,  352 => 14,  348 => 13,  339 => 12,  333 => 9,  329 => 8,  316 => 7,  313 => 6,  311 => 5,  306 => 4,  303 => 3,  300 => 2,  286 => 1,  279 => 99,  272 => 97,  269 => 96,  265 => 94,  259 => 92,  257 => 91,  253 => 90,  250 => 89,  246 => 87,  240 => 85,  238 => 84,  234 => 83,  227 => 82,  224 => 81,  221 => 80,  215 => 77,  204 => 76,  201 => 75,  195 => 72,  184 => 71,  181 => 70,  176 => 67,  167 => 65,  163 => 64,  151 => 62,  148 => 61,  144 => 59,  138 => 57,  136 => 56,  128 => 55,  124 => 54,  115 => 53,  111 => 51,  105 => 49,  103 => 48,  95 => 47,  91 => 46,  78 => 45,  75 => 44,  73 => 43,  60 => 42,  57 => 41,  53 => 40,  46 => 39,  40 => 37,  37 => 36,  34 => 35,  32 => 34,  30 => 33,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/module/main_menu.twig", "");
    }
}
