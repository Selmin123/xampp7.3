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

/* journal3/template/journal3/css.twig */
class __TwigTemplate_5cfede21b29006193f29243c966d52f55e1354caadfe63b7c1c58b40f737cb18 extends \Twig\Template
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
        echo "<style>
  /*No top bar not over*/
  ";
        // line 3
        if (((($this->getAttribute(($context["data"] ?? null), "stickyStatus", []) &&  !$this->getAttribute(($context["data"] ?? null), "stickyFullHomePadding", [])) &&  !$this->getAttribute(($context["data"] ?? null), "topBarStatus", [])) && twig_in_filter($this->getAttribute(($context["data"] ?? null), "headerType", []), [0 => "slim", 1 => "compact"]))) {
            // line 4
            echo "  .desktop body{
    padding-top: ";
            // line 5
            echo $this->getAttribute(($context["data"] ?? null), "headerCompactHeight", []);
            echo "px
  }
  .desktop header{
    width: 100%;
    top: 0;
    position: fixed;
  }
  .desktop.popup-open header.header-compact {
    padding-right: 17px;
  }
  .desktop.popup-open.webkit header.header-compact {
    padding-right: ";
            // line 16
            echo $this->getAttribute(($context["data"] ?? null), "scrollBarWidth", []);
            echo "px;
  }
  ";
        }
        // line 19
        echo "
  /*No top bar over*/
  ";
        // line 21
        if (((($this->getAttribute(($context["data"] ?? null), "stickyStatus", []) && $this->getAttribute(($context["data"] ?? null), "stickyFullHomePadding", [])) &&  !$this->getAttribute(($context["data"] ?? null), "topBarStatus", [])) && twig_in_filter($this->getAttribute(($context["data"] ?? null), "headerType", []), [0 => "slim", 1 => "compact"]))) {
            // line 22
            echo "  .desktop:not(.route-common-home) body{
    padding-top: ";
            // line 23
            echo $this->getAttribute(($context["data"] ?? null), "headerCompactHeight", []);
            echo "px
  }
  .desktop header{
    width: 100%;
    top: 0;
    position: fixed;
  }
  .desktop.popup-open header.header-compact {
    padding-right: 17px;
  }
  .desktop.popup-open.webkit header.header-compact {
    padding-right: ";
            // line 34
            echo $this->getAttribute(($context["data"] ?? null), "scrollBarWidth", []);
            echo "px;
  }
  ";
        }
        // line 37
        echo "

  /*Top bar not over*/
  ";
        // line 40
        if (((($this->getAttribute(($context["data"] ?? null), "stickyStatus", []) &&  !$this->getAttribute(($context["data"] ?? null), "stickyFullHomePadding", [])) && $this->getAttribute(($context["data"] ?? null), "topBarStatus", [])) && twig_in_filter($this->getAttribute(($context["data"] ?? null), "headerType", []), [0 => "slim", 1 => "compact"]))) {
            // line 41
            echo "  .desktop header{
    position: -webkit-sticky;
    position: sticky;
    top: -";
            // line 44
            echo $this->getAttribute(($context["data"] ?? null), "headerTopBarHeight", []);
            echo "px;
  }
  .popup-open .sticky-compact, .mobile-overlay .sticky-compact{
    padding-top:";
            // line 47
            echo ($this->getAttribute(($context["data"] ?? null), "headerCompactHeight", []) + $this->getAttribute(($context["data"] ?? null), "headerTopBarHeight", []));
            echo "px;
  }
  .popup-open .sticky-compact header, .mobile-overlay .sticky-compact header {
    position: fixed;
    width: calc(100% - 12px);
  }
  ";
        }
        // line 54
        echo "
  /*Top bar over*/
  ";
        // line 56
        if (((($this->getAttribute(($context["data"] ?? null), "stickyStatus", []) && $this->getAttribute(($context["data"] ?? null), "stickyFullHomePadding", [])) && $this->getAttribute(($context["data"] ?? null), "topBarStatus", [])) && twig_in_filter($this->getAttribute(($context["data"] ?? null), "headerType", []), [0 => "slim", 1 => "compact"]))) {
            // line 57
            echo "  .desktop header{
    position: -webkit-sticky;
    position: sticky;
    top: -";
            // line 60
            echo $this->getAttribute(($context["data"] ?? null), "headerTopBarHeight", []);
            echo "px;
  }

  /*Home*/
  .desktop.route-common-home header{
    margin-bottom: -";
            // line 65
            echo $this->getAttribute(($context["data"] ?? null), "headerCompactHeight", []);
            echo "px;
  }
  .popup-open .sticky-compact, .mobile-overlay .sticky-compact{
    padding-top:";
            // line 68
            echo ($this->getAttribute(($context["data"] ?? null), "headerCompactHeight", []) + $this->getAttribute(($context["data"] ?? null), "headerTopBarHeight", []));
            echo "px;
  }
  .popup-open.route-common-home .sticky-compact, .mobile-overlay.route-common-home .sticky-compact{
    padding-top:";
            // line 71
            echo $this->getAttribute(($context["data"] ?? null), "headerTopBarHeight", []);
            echo "px;
  }
  .popup-open .sticky-compact header, .mobile-overlay .sticky-compact header {
    position: fixed;
    width: calc(100% - 12px);
  }
  ";
        }
        // line 78
        echo "
  /*Title before breadcrumbs*/

  ";
        // line 81
        if (($this->getAttribute(($context["data"] ?? null), "titleBeforeBreadcrumbs", []) && ($this->getAttribute(($context["data"] ?? null), "pageTitlePosition", []) == "top"))) {
            // line 82
            echo "    header{
      order:-5
    }
    .breadcrumb{
      order:0
    }
    .page-title{
      order:-1
    }
  ";
        }
        // line 92
        echo "
  ";
        // line 93
        if (($this->getAttribute(($context["data"] ?? null), "headerMiniSearchDisplay", []) == "page")) {
            // line 94
            echo "  .mini-search .tt-menu{
    padding-left:";
            // line 95
            echo $this->getAttribute(($context["data"] ?? null), "headerMiniSearchDropdownPadding", []);
            echo "px;
    padding-right:";
            // line 96
            echo $this->getAttribute(($context["data"] ?? null), "headerMiniSearchDropdownPadding", []);
            echo "px;
  }
  ";
        }
        // line 99
        echo "
  /*Shipping payment visibility*/
  ";
        // line 101
        if ((($this->getAttribute(($context["data"] ?? null), "sectionShippingVisibility", []) != "true") && ($this->getAttribute(($context["data"] ?? null), "sectionPaymentVisibility", []) != "true"))) {
            // line 102
            echo "  .quick-checkout-wrapper .shipping-payment{
    display: none;
  }
  ";
        }
        // line 106
        echo "
  /*Site overlay offset*/
  @media only screen and (max-width: ";
        // line 108
        echo $this->getAttribute(($context["data"] ?? null), "globalPageContentWidth", []);
        echo "px){
    .desktop-main-menu-wrapper .main-menu>.j-menu>.first-dropdown::before{
      transform: none !important;
    }
  }
</style>

";
    }

    public function getTemplateName()
    {
        return "journal3/template/journal3/css.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  210 => 108,  206 => 106,  200 => 102,  198 => 101,  194 => 99,  188 => 96,  184 => 95,  181 => 94,  179 => 93,  176 => 92,  164 => 82,  162 => 81,  157 => 78,  147 => 71,  141 => 68,  135 => 65,  127 => 60,  122 => 57,  120 => 56,  116 => 54,  106 => 47,  100 => 44,  95 => 41,  93 => 40,  88 => 37,  82 => 34,  68 => 23,  65 => 22,  63 => 21,  59 => 19,  53 => 16,  39 => 5,  36 => 4,  34 => 3,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/css.twig", "");
    }
}
