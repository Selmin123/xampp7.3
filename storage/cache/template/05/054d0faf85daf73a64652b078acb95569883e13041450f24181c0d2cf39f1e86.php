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

/* journal3/template/journal3/module/form.twig */
class __TwigTemplate_5eb09bd6aaccec376fa17db925f48666b3ce4db51d99ea4c7e84d744a1ac4a98 extends \Twig\Template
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
        $context["id"] = $this->getAttribute(($context["j3"] ?? null), "uniqueId", [0 => "field-"], "method");
        // line 2
        echo "<div class=\"";
        echo $this->getAttribute(($context["j3"] ?? null), "classes", [0 => ($context["classes"] ?? null)], "method");
        echo "\">
  ";
        // line 3
        if (($context["title"] ?? null)) {
            // line 4
            echo "    <h3 class=\"title module-title\">";
            echo ($context["title"] ?? null);
            echo "</h3>
  ";
        }
        // line 6
        echo "  <div class=\"module-body\">
    <form action=\"";
        // line 7
        echo ($context["action"] ?? null);
        echo "\" method=\"post\" enctype=\"multipart/form-data\" class=\"form-horizontal\" data-language=\"";
        echo ($context["datepicker"] ?? null);
        echo "\">
      <fieldset>
        ";
        // line 9
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["items"] ?? null));
        foreach ($context['_seq'] as $context["index"] => $context["item"]) {
            // line 10
            echo "          ";
            if (($this->getAttribute($context["item"], "type", []) == "legend")) {
                // line 11
                echo "            <legend>";
                echo $this->getAttribute($context["item"], "label", []);
                echo "</legend>
          ";
            }
            // line 13
            echo "
          ";
            // line 14
            if (($this->getAttribute($context["item"], "type", []) == "select")) {
                // line 15
                echo "            <div class=\"form-group custom-field ";
                if ($this->getAttribute($context["item"], "required", [])) {
                    echo "required";
                }
                echo "\">
              <label class=\"col-sm-2 control-label\" for=\"";
                // line 16
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\">";
                echo $this->getAttribute($context["item"], "label", []);
                echo "</label>
              <div class=\"col-sm-10\">
                <select name=\"item[";
                // line 18
                echo $context["index"];
                echo "]\" id=\"";
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\" class=\"form-control\">
                  <option value=\"\">";
                // line 19
                echo $this->getAttribute($context["item"], "placeholder", []);
                echo "</option>
                  ";
                // line 20
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["item"], "items", []));
                foreach ($context['_seq'] as $context["_key"] => $context["subitem"]) {
                    // line 21
                    echo "                    <option value=\"";
                    echo $this->getAttribute($context["subitem"], "label", []);
                    echo "\">";
                    echo $this->getAttribute($context["subitem"], "label", []);
                    echo "</option>
                  ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['subitem'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 23
                echo "                </select>
              </div>
            </div>
          ";
            }
            // line 27
            echo "
          ";
            // line 28
            if (($this->getAttribute($context["item"], "type", []) == "radio")) {
                // line 29
                echo "            <div class=\"form-group custom-field ";
                if ($this->getAttribute($context["item"], "required", [])) {
                    echo "required";
                }
                echo "\">
              <label class=\"col-sm-2 control-label\">";
                // line 30
                echo $this->getAttribute($context["item"], "label", []);
                echo "</label>
              <div class=\"col-sm-10\">
                ";
                // line 32
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["item"], "items", []));
                foreach ($context['_seq'] as $context["_key"] => $context["subitem"]) {
                    // line 33
                    echo "                  <div class=\"radio\">
                    <label>
                      <input type=\"radio\" name=\"item[";
                    // line 35
                    echo $context["index"];
                    echo "]\" value=\"";
                    echo $this->getAttribute($context["subitem"], "label", []);
                    echo "\"/>
                      ";
                    // line 36
                    echo $this->getAttribute($context["subitem"], "label", []);
                    echo "</label>
                  </div>
                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['subitem'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 39
                echo "              </div>
            </div>
          ";
            }
            // line 42
            echo "
          ";
            // line 43
            if (($this->getAttribute($context["item"], "type", []) == "checkbox")) {
                // line 44
                echo "            <div class=\"form-group custom-field ";
                if ($this->getAttribute($context["item"], "required", [])) {
                    echo "required";
                }
                echo "\">
              <label class=\"col-sm-2 control-label\">";
                // line 45
                echo $this->getAttribute($context["item"], "label", []);
                echo "</label>
              <div class=\"col-sm-10\">
                ";
                // line 47
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["item"], "items", []));
                foreach ($context['_seq'] as $context["_key"] => $context["subitem"]) {
                    // line 48
                    echo "                  <div class=\"checkbox\">
                    <label>
                      <input type=\"checkbox\" name=\"item[";
                    // line 50
                    echo $context["index"];
                    echo "][]\" value=\"";
                    echo $this->getAttribute($context["subitem"], "label", []);
                    echo "\"/>
                      ";
                    // line 51
                    echo $this->getAttribute($context["subitem"], "label", []);
                    echo "</label>
                  </div>
                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['subitem'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 54
                echo "              </div>
            </div>
          ";
            }
            // line 57
            echo "
          ";
            // line 58
            if ((($this->getAttribute($context["item"], "type", []) == "text") || ($this->getAttribute($context["item"], "type", []) == "name"))) {
                // line 59
                echo "            <div class=\"form-group custom-field ";
                if ($this->getAttribute($context["item"], "required", [])) {
                    echo "required";
                }
                echo "\">
              <label class=\"col-sm-2 control-label\" for=\"";
                // line 60
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\">";
                echo $this->getAttribute($context["item"], "label", []);
                echo "</label>
              <div class=\"col-sm-10\">
                <input type=\"text\" name=\"item[";
                // line 62
                echo $context["index"];
                echo "]\" value=\"\" placeholder=\"";
                echo $this->getAttribute($context["item"], "placeholder", []);
                echo "\" id=\"";
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\" class=\"form-control\"/>
              </div>
            </div>
          ";
            }
            // line 66
            echo "
          ";
            // line 67
            if (($this->getAttribute($context["item"], "type", []) == "email")) {
                // line 68
                echo "            <div class=\"form-group custom-field ";
                if ($this->getAttribute($context["item"], "required", [])) {
                    echo "required";
                }
                echo "\">
              <label class=\"col-sm-2 control-label\" for=\"";
                // line 69
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\">";
                echo $this->getAttribute($context["item"], "label", []);
                echo "</label>
              <div class=\"col-sm-10\">
                <input type=\"email\" name=\"item[";
                // line 71
                echo $context["index"];
                echo "]\" value=\"\" placeholder=\"";
                echo $this->getAttribute($context["item"], "placeholder", []);
                echo "\" id=\"";
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\" class=\"form-control\"/>
              </div>
            </div>
          ";
            }
            // line 75
            echo "
          ";
            // line 76
            if (($this->getAttribute($context["item"], "type", []) == "tel")) {
                // line 77
                echo "            <div class=\"form-group custom-field ";
                if ($this->getAttribute($context["item"], "required", [])) {
                    echo "required";
                }
                echo "\">
              <label class=\"col-sm-2 control-label\" for=\"";
                // line 78
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\">";
                echo $this->getAttribute($context["item"], "label", []);
                echo "</label>
              <div class=\"col-sm-10\">
                <input type=\"tel\" name=\"item[";
                // line 80
                echo $context["index"];
                echo "]\" value=\"\" placeholder=\"";
                echo $this->getAttribute($context["item"], "placeholder", []);
                echo "\" id=\"";
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\" class=\"form-control\"/>
              </div>
            </div>
          ";
            }
            // line 84
            echo "
          ";
            // line 85
            if (($this->getAttribute($context["item"], "type", []) == "textarea")) {
                // line 86
                echo "            <div class=\"form-group custom-field ";
                if ($this->getAttribute($context["item"], "required", [])) {
                    echo "required";
                }
                echo "\">
              <label class=\"col-sm-2 control-label\" for=\"";
                // line 87
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\">";
                echo $this->getAttribute($context["item"], "label", []);
                echo "</label>
              <div class=\"col-sm-10\">
                <textarea name=\"item[";
                // line 89
                echo $context["index"];
                echo "]\" rows=\"5\" placeholder=\"";
                echo $this->getAttribute($context["item"], "placeholder", []);
                echo "\" id=\"";
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\" class=\"form-control\"></textarea>
              </div>
            </div>
          ";
            }
            // line 93
            echo "
          ";
            // line 94
            if (($this->getAttribute($context["item"], "type", []) == "file")) {
                // line 95
                echo "          <div class=\"form-group custom-field ";
                if ($this->getAttribute($context["item"], "required", [])) {
                    echo "required";
                }
                echo "\">
            <label class=\"col-sm-2 control-label\" for=\"form-upload-";
                // line 96
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\">";
                echo $this->getAttribute($context["item"], "label", []);
                echo "</label>
            <div class=\"col-sm-10\">
              <button type=\"button\" id=\"form-upload-";
                // line 98
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\" data-loading-text=\"";
                echo ($context["text_loading"] ?? null);
                echo "\" class=\"btn btn-default upload-btn\"><i class=\"fa fa-upload\"></i> ";
                echo ($context["button_upload"] ?? null);
                echo "</button>
              <input type=\"hidden\" name=\"item[";
                // line 99
                echo $context["index"];
                echo "]\" value=\"\" id=\"";
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\" class=\"form-control\"/>
            </div>
          </div>
          ";
            }
            // line 103
            echo "
          ";
            // line 104
            if (($this->getAttribute($context["item"], "type", []) == "date")) {
                // line 105
                echo "            <div class=\"form-group custom-field ";
                if ($this->getAttribute($context["item"], "required", [])) {
                    echo "required";
                }
                echo "\">
              <label class=\"col-sm-2 control-label\" for=\"";
                // line 106
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\">";
                echo $this->getAttribute($context["item"], "label", []);
                echo "</label>
              <div class=\"col-sm-10\">
                <div class=\"input-group date\" data-picker-class=\"module-form-";
                // line 108
                echo ($context["module_id"] ?? null);
                echo "\">
                  <input type=\"text\" name=\"item[";
                // line 109
                echo $context["index"];
                echo "]\" value=\"\" placeholder=\"";
                echo $this->getAttribute($context["item"], "label", []);
                echo "\" data-date-format=\"YYYY-MM-DD\" id=\"";
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\" class=\"form-control\"/>
                  <div class=\"input-group-btn\">
                    <button type=\"button\" class=\"btn btn-default\"><i class=\"fa fa-calendar\"></i></button>
                  </div>
                </div>
              </div>
            </div>
          ";
            }
            // line 117
            echo "
          ";
            // line 118
            if (($this->getAttribute($context["item"], "type", []) == "time")) {
                // line 119
                echo "            <div class=\"form-group custom-field ";
                if ($this->getAttribute($context["item"], "required", [])) {
                    echo "required";
                }
                echo "\">
              <label class=\"col-sm-2 control-label\" for=\"";
                // line 120
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\">";
                echo $this->getAttribute($context["item"], "label", []);
                echo "</label>
              <div class=\"col-sm-10\">
                <div class=\"input-group time\" data-picker-class=\"module-form-";
                // line 122
                echo ($context["module_id"] ?? null);
                echo "\">
                  <input type=\"text\" name=\"item[";
                // line 123
                echo $context["index"];
                echo "]\" value=\"\" placeholder=\"";
                echo $this->getAttribute($context["item"], "label", []);
                echo "\" data-date-format=\"HH:mm\" id=\"";
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\" class=\"form-control\"/>
                  <div class=\"input-group-btn\">
                    <button type=\"button\" class=\"btn btn-default\"><i class=\"fa fa-calendar\"></i></button>
                  </div>
                </div>
              </div>
            </div>
          ";
            }
            // line 131
            echo "
          ";
            // line 132
            if (($this->getAttribute($context["item"], "type", []) == "datetime")) {
                // line 133
                echo "            <div class=\"form-group custom-field ";
                if ($this->getAttribute($context["item"], "required", [])) {
                    echo "required";
                }
                echo "\">
              <label class=\"col-sm-2 control-label\" for=\"";
                // line 134
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\">";
                echo $this->getAttribute($context["item"], "label", []);
                echo "</label>
              <div class=\"col-sm-10\">
                <div class=\"input-group datetime\" data-picker-class=\"module-form-";
                // line 136
                echo ($context["module_id"] ?? null);
                echo "\">
                  <input type=\"text\" name=\"item[";
                // line 137
                echo $context["index"];
                echo "]\" value=\"\" placeholder=\"";
                echo $this->getAttribute($context["item"], "label", []);
                echo "\" data-date-format=\"YYYY-MM-DD HH:mm\" id=\"";
                echo ($context["id"] ?? null);
                echo "-";
                echo $context["index"];
                echo "\" class=\"form-control\"/>
                  <div class=\"input-group-btn\">
                    <button type=\"button\" class=\"btn btn-default\"><i class=\"fa fa-calendar\"></i></button>
                  </div>
                </div>
              </div>
            </div>
          ";
            }
            // line 145
            echo "        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['index'], $context['item'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 146
        echo "        ";
        if (($context["captcha"] ?? null)) {
            // line 147
            echo "        <div class=\"form-group captcha\">
          ";
            // line 148
            echo ($context["captcha"] ?? null);
            echo "
        </div>
        ";
        }
        // line 151
        echo "        ";
        if (($context["agree_data"] ?? null)) {
            // line 152
            echo "          <div class=\"checkbox\">
            <label>
              <input type=\"checkbox\" name=\"agree\" value=\"1\"/>
              ";
            // line 155
            echo $this->getAttribute(($context["agree_data"] ?? null), "text", []);
            echo "
            </label>
          </div>
        ";
        }
        // line 159
        echo "      </fieldset>
      <div class=\"buttons\">
        <div class=\"pull-right\">
          <button type=\"submit\" class=\"btn btn-primary\"  data-loading-text=\"<span>";
        // line 162
        echo ($context["button_submit"] ?? null);
        echo "</span>\"><span>";
        echo ($context["button_submit"] ?? null);
        echo "</span></button>
        </div>
      </div>
    </form>
  </div>
</div>
";
    }

    public function getTemplateName()
    {
        return "journal3/template/journal3/module/form.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  554 => 162,  549 => 159,  542 => 155,  537 => 152,  534 => 151,  528 => 148,  525 => 147,  522 => 146,  516 => 145,  499 => 137,  495 => 136,  486 => 134,  479 => 133,  477 => 132,  474 => 131,  457 => 123,  453 => 122,  444 => 120,  437 => 119,  435 => 118,  432 => 117,  415 => 109,  411 => 108,  402 => 106,  395 => 105,  393 => 104,  390 => 103,  379 => 99,  369 => 98,  360 => 96,  353 => 95,  351 => 94,  348 => 93,  335 => 89,  326 => 87,  319 => 86,  317 => 85,  314 => 84,  301 => 80,  292 => 78,  285 => 77,  283 => 76,  280 => 75,  267 => 71,  258 => 69,  251 => 68,  249 => 67,  246 => 66,  233 => 62,  224 => 60,  217 => 59,  215 => 58,  212 => 57,  207 => 54,  198 => 51,  192 => 50,  188 => 48,  184 => 47,  179 => 45,  172 => 44,  170 => 43,  167 => 42,  162 => 39,  153 => 36,  147 => 35,  143 => 33,  139 => 32,  134 => 30,  127 => 29,  125 => 28,  122 => 27,  116 => 23,  105 => 21,  101 => 20,  97 => 19,  89 => 18,  80 => 16,  73 => 15,  71 => 14,  68 => 13,  62 => 11,  59 => 10,  55 => 9,  48 => 7,  45 => 6,  39 => 4,  37 => 3,  32 => 2,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/journal3/module/form.twig", "");
    }
}
