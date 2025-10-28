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

/* journal3/template/information/contact.twig */
class __TwigTemplate_6024c47ad2c79af4f3236ff42af40b7be0ec352309b94c907f85d7d43e62fed6 extends \Twig\Template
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
        echo ($context["header"] ?? null);
        echo "
<ul class=\"breadcrumb\">
  ";
        // line 3
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["breadcrumbs"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["breadcrumb"]) {
            // line 4
            echo "  <li><a href=\"";
            echo $this->getAttribute($context["breadcrumb"], "href", []);
            echo "\">";
            echo $this->getAttribute($context["breadcrumb"], "text", []);
            echo "</a></li>
  ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['breadcrumb'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 6
        echo "</ul>
";
        // line 7
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "pageTitlePosition"], "method") == "top")) {
            // line 8
            echo "  <h1 class=\"title page-title\"><span>";
            echo ($context["heading_title"] ?? null);
            echo "</span></h1>
";
        }
        // line 10
        echo $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/layout", 1 => "top"], "method");
        echo "
<div id=\"information-contact\" class=\"container\">
  <div class=\"row\">";
        // line 12
        echo ($context["column_left"] ?? null);
        echo "
    ";
        // line 13
        if ((($context["column_left"] ?? null) && ($context["column_right"] ?? null))) {
            // line 14
            echo "    ";
            $context["class"] = "col-sm-6";
            // line 15
            echo "    ";
        } elseif ((($context["column_left"] ?? null) || ($context["column_right"] ?? null))) {
            // line 16
            echo "    ";
            $context["class"] = "col-sm-9";
            // line 17
            echo "    ";
        } else {
            // line 18
            echo "    ";
            $context["class"] = "col-sm-12";
            // line 19
            echo "    ";
        }
        // line 20
        echo "    <div id=\"content\" class=\"";
        echo ($context["class"] ?? null);
        echo "\">
      ";
        // line 21
        if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "pageTitlePosition"], "method") == "default")) {
            // line 22
            echo "        <h1 class=\"title page-title\">";
            echo ($context["heading_title"] ?? null);
            echo "</h1>
      ";
        }
        // line 24
        echo "      ";
        echo ($context["content_top"] ?? null);
        echo "
      <h2 class=\"title location-title\">";
        // line 25
        echo ($context["text_location"] ?? null);
        echo "</h2>
      <div class=\"panel panel-default our-location\">
        <div class=\"panel-body\">
          <div class=\"row store-data\">
            ";
        // line 29
        if (($context["image"] ?? null)) {
            // line 30
            echo "            <div class=\"col-sm-3 store-image\"><img src=\"";
            echo ($context["image"] ?? null);
            echo "\" alt=\"";
            echo ($context["store"] ?? null);
            echo "\" title=\"";
            echo ($context["store"] ?? null);
            echo "\" class=\"img-thumbnail\" /></div>
            ";
        }
        // line 32
        echo "            <div class=\"col-sm-3 store-address\"><strong>";
        echo ($context["store"] ?? null);
        echo "</strong><br />
              <address>
              ";
        // line 34
        echo ($context["address"] ?? null);
        echo "
              </address>
              ";
        // line 36
        if (($context["geocode"] ?? null)) {
            // line 37
            echo "              <a href=\"https://maps.google.com/maps?q=";
            echo twig_urlencode_filter(($context["geocode"] ?? null));
            echo "&hl=";
            echo ($context["geocode_hl"] ?? null);
            echo "&t=m&z=15\" target=\"_blank\" class=\"btn btn-info\"><i class=\"fa fa-map-marker\"></i> ";
            echo ($context["button_map"] ?? null);
            echo "</a>
              ";
        }
        // line 39
        echo "            </div>
            <div class=\"col-sm-3 store-tel\"><strong>";
        // line 40
        echo ($context["text_telephone"] ?? null);
        echo "</strong><br>
              ";
        // line 41
        echo ($context["telephone"] ?? null);
        echo "<br />
              <br />
              ";
        // line 43
        if (($context["fax"] ?? null)) {
            // line 44
            echo "                <div class=\"store-fax\">
                  <strong>";
            // line 45
            echo ($context["text_fax"] ?? null);
            echo "</strong><br>
                  ";
            // line 46
            echo ($context["fax"] ?? null);
            echo "
                </div>
              ";
        }
        // line 49
        echo "            </div>
            <div class=\"col-sm-3 store-info\">
              ";
        // line 51
        if (($context["open"] ?? null)) {
            // line 52
            echo "                <div class=\"store-hours\">
                  <strong>";
            // line 53
            echo ($context["text_open"] ?? null);
            echo "</strong><br />
                  ";
            // line 54
            echo ($context["open"] ?? null);
            echo "<br />
                </div>
              <br />
              ";
        }
        // line 58
        echo "              ";
        if (($context["comment"] ?? null)) {
            // line 59
            echo "                <div class=\"store-comment\">
                  <strong>";
            // line 60
            echo ($context["text_comment"] ?? null);
            echo "</strong><br />
                  ";
            // line 61
            echo ($context["comment"] ?? null);
            echo "
                </div>
              ";
        }
        // line 64
        echo "            </div>
          </div>
        </div>
      </div>
      ";
        // line 68
        if (($context["locations"] ?? null)) {
            // line 69
            echo "      <h2 class=\"title stores-title\">";
            echo ($context["text_store"] ?? null);
            echo "</h2>
      <div class=\"panel-group other-stores\" id=\"accordion\">
        ";
            // line 71
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["locations"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["location"]) {
                // line 72
                echo "        <div class=\"panel panel-default\">
          <div class=\"panel-heading\">
            <h4 class=\"panel-title\"><a href=\"#collapse-location";
                // line 74
                echo $this->getAttribute($context["location"], "location_id", []);
                echo "\" class=\"accordion-toggle\" data-toggle=\"collapse\" data-parent=\"#accordion\">";
                echo $this->getAttribute($context["location"], "name", []);
                echo " <i class=\"fa fa-caret-down\"></i></a></h4>
          </div>
          <div class=\"panel-collapse collapse\" id=\"collapse-location";
                // line 76
                echo $this->getAttribute($context["location"], "location_id", []);
                echo "\">
            <div class=\"panel-body\">
              <div class=\"row store-data\">
                ";
                // line 79
                if ($this->getAttribute($context["location"], "image", [])) {
                    // line 80
                    echo "                <div class=\"col-sm-3 store-image\"><img src=\"";
                    echo $this->getAttribute($context["location"], "image", []);
                    echo "\" alt=\"";
                    echo $this->getAttribute($context["location"], "name", []);
                    echo "\" title=\"";
                    echo $this->getAttribute($context["location"], "name", []);
                    echo "\" class=\"img-thumbnail\" /></div>
                ";
                }
                // line 82
                echo "                <div class=\"col-sm-3 store-address\"><strong>";
                echo $this->getAttribute($context["location"], "name", []);
                echo "</strong><br />
                  <address>
                  ";
                // line 84
                echo $this->getAttribute($context["location"], "address", []);
                echo "
                  </address>
                  ";
                // line 86
                if ($this->getAttribute($context["location"], "geocode", [])) {
                    // line 87
                    echo "                  <a href=\"https://maps.google.com/maps?q=";
                    echo twig_urlencode_filter($this->getAttribute($context["location"], "geocode", []));
                    echo "&hl=";
                    echo ($context["geocode_hl"] ?? null);
                    echo "&t=m&z=15\" target=\"_blank\" class=\"btn btn-info\"><i class=\"fa fa-map-marker\"></i> ";
                    echo ($context["button_map"] ?? null);
                    echo "</a>
                  ";
                }
                // line 89
                echo "                </div>
                <div class=\"col-sm-3 store-tel\"> <strong>";
                // line 90
                echo ($context["text_telephone"] ?? null);
                echo "</strong><br>
                  ";
                // line 91
                echo $this->getAttribute($context["location"], "telephone", []);
                echo "<br />
                  <br />
                  <div class=\"store-fax\">
                  ";
                // line 94
                if ($this->getAttribute($context["location"], "fax", [])) {
                    // line 95
                    echo "                  <strong>";
                    echo ($context["text_fax"] ?? null);
                    echo "</strong><br>
                  ";
                    // line 96
                    echo $this->getAttribute($context["location"], "fax", []);
                    echo "
                  ";
                }
                // line 98
                echo "                  </div>
                </div>
                <div class=\"col-sm-3 store-info\">
                  ";
                // line 101
                if ($this->getAttribute($context["location"], "open", [])) {
                    // line 102
                    echo "                  <div class=\"store-hours\">
                  <strong>";
                    // line 103
                    echo ($context["text_open"] ?? null);
                    echo "</strong><br />
                  ";
                    // line 104
                    echo $this->getAttribute($context["location"], "open", []);
                    echo "<br />
                  </div>
                  <br />
                  ";
                }
                // line 108
                echo "                  <div class=\"store-comment\">
                  ";
                // line 109
                if ($this->getAttribute($context["location"], "comment", [])) {
                    // line 110
                    echo "                  <strong>";
                    echo ($context["text_comment"] ?? null);
                    echo "</strong><br />
                  ";
                    // line 111
                    echo $this->getAttribute($context["location"], "comment", []);
                    echo "
                  ";
                }
                // line 113
                echo "                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['location'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 120
            echo "      </div>
      ";
        }
        // line 122
        echo "      ";
        if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "contactFormStatus"], "method")) {
            // line 123
            echo "      <form action=\"";
            echo ($context["action"] ?? null);
            echo "\" method=\"post\" enctype=\"multipart/form-data\" class=\"form-horizontal\">
        <fieldset>
          <legend>";
            // line 125
            echo ($context["text_contact"] ?? null);
            echo "</legend>
          <div class=\"form-group required\">
            <label class=\"col-sm-2 control-label\" for=\"input-name\">";
            // line 127
            echo ($context["entry_name"] ?? null);
            echo "</label>
            <div class=\"col-sm-10\">
              <input type=\"text\" name=\"name\" value=\"";
            // line 129
            echo ($context["name"] ?? null);
            echo "\" id=\"input-name\" class=\"form-control\" />
              ";
            // line 130
            if (($context["error_name"] ?? null)) {
                // line 131
                echo "              <div class=\"text-danger\">";
                echo ($context["error_name"] ?? null);
                echo "</div>
              ";
            }
            // line 133
            echo "            </div>
          </div>
          <div class=\"form-group required\">
            <label class=\"col-sm-2 control-label\" for=\"input-email\">";
            // line 136
            echo ($context["entry_email"] ?? null);
            echo "</label>
            <div class=\"col-sm-10\">
              <input type=\"text\" name=\"email\" value=\"";
            // line 138
            echo ($context["email"] ?? null);
            echo "\" id=\"input-email\" class=\"form-control\" />
              ";
            // line 139
            if (($context["error_email"] ?? null)) {
                // line 140
                echo "              <div class=\"text-danger\">";
                echo ($context["error_email"] ?? null);
                echo "</div>
              ";
            }
            // line 142
            echo "            </div>
          </div>
          <div class=\"form-group required\">
            <label class=\"col-sm-2 control-label\" for=\"input-enquiry\">";
            // line 145
            echo ($context["entry_enquiry"] ?? null);
            echo "</label>
            <div class=\"col-sm-10\">
              <textarea name=\"enquiry\" rows=\"10\" id=\"input-enquiry\" class=\"form-control\">";
            // line 147
            echo ($context["enquiry"] ?? null);
            echo "</textarea>
              ";
            // line 148
            if (($context["error_enquiry"] ?? null)) {
                // line 149
                echo "              <div class=\"text-danger\">";
                echo ($context["error_enquiry"] ?? null);
                echo "</div>
              ";
            }
            // line 151
            echo "            </div>
          </div>
          ";
            // line 153
            echo ($context["captcha"] ?? null);
            echo "
        </fieldset>
        <div class=\"buttons\">
          <div class=\"pull-right\">
            <button class=\"btn btn-primary\" type=\"submit\"><span>";
            // line 157
            echo ($context["button_submit"] ?? null);
            echo "</span></button>
          </div>
        </div>
      </form>
      ";
        }
        // line 162
        echo "      ";
        echo ($context["content_bottom"] ?? null);
        echo "</div>
    ";
        // line 163
        echo ($context["column_right"] ?? null);
        echo "</div>
</div>
";
        // line 165
        echo ($context["footer"] ?? null);
        echo "
";
    }

    public function getTemplateName()
    {
        return "journal3/template/information/contact.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  464 => 165,  459 => 163,  454 => 162,  446 => 157,  439 => 153,  435 => 151,  429 => 149,  427 => 148,  423 => 147,  418 => 145,  413 => 142,  407 => 140,  405 => 139,  401 => 138,  396 => 136,  391 => 133,  385 => 131,  383 => 130,  379 => 129,  374 => 127,  369 => 125,  363 => 123,  360 => 122,  356 => 120,  344 => 113,  339 => 111,  334 => 110,  332 => 109,  329 => 108,  322 => 104,  318 => 103,  315 => 102,  313 => 101,  308 => 98,  303 => 96,  298 => 95,  296 => 94,  290 => 91,  286 => 90,  283 => 89,  273 => 87,  271 => 86,  266 => 84,  260 => 82,  250 => 80,  248 => 79,  242 => 76,  235 => 74,  231 => 72,  227 => 71,  221 => 69,  219 => 68,  213 => 64,  207 => 61,  203 => 60,  200 => 59,  197 => 58,  190 => 54,  186 => 53,  183 => 52,  181 => 51,  177 => 49,  171 => 46,  167 => 45,  164 => 44,  162 => 43,  157 => 41,  153 => 40,  150 => 39,  140 => 37,  138 => 36,  133 => 34,  127 => 32,  117 => 30,  115 => 29,  108 => 25,  103 => 24,  97 => 22,  95 => 21,  90 => 20,  87 => 19,  84 => 18,  81 => 17,  78 => 16,  75 => 15,  72 => 14,  70 => 13,  66 => 12,  61 => 10,  55 => 8,  53 => 7,  50 => 6,  39 => 4,  35 => 3,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/information/contact.twig", "");
    }
}
