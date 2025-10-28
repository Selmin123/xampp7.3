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

/* journal3/template/product/product.twig */
class __TwigTemplate_91919ec95c9137de3c37997659ce3d5bf4d1482d3c3bd35206ec0b0b690fc2a4 extends \Twig\Template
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
        $context["stylePrefix"] = (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "quickview"], "method")) ? ("quickviewPageStyle") : ("productPageStyle"));
        // line 2
        $context["optionPrice"] = $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "OptionPrice")], "method");
        // line 3
        $context["direction"] = (((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "AdditionalImagesPosition")], "method") == "left") || ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "AdditionalImagesPosition")], "method") == "right"))) ? ("vertical") : ("horizontal"));
        // line 4
        $context["carousel"] = ((($context["direction"] ?? null) == "vertical") || $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "AdditionalImagesCarousel")], "method"));
        // line 5
        $context["carouselOptions"] = ["slidesPerView" => "auto", "spaceBetween" => (($this->getAttribute($this->getAttribute(        // line 7
($context["j3"] ?? null), "settings", [], "any", false, true), "get", [0 => (($context["stylePrefix"] ?? null) . "AdditionalImagesSpacing")], "method", true, true)) ? (_twig_default_filter($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", [], "any", false, true), "get", [0 => (($context["stylePrefix"] ?? null) . "AdditionalImagesSpacing")], "method"), 0)) : (0)), "direction" =>         // line 8
($context["direction"] ?? null)];
        // line 10
        $context["galleryOptions"] = ["thumbWidth" => $this->getAttribute($this->getAttribute(        // line 11
($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_popup_thumb.width"], "method"), "thumbConHeight" => $this->getAttribute($this->getAttribute(        // line 12
($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_popup_thumb.height"], "method"), "addClass" => "lg-product-images", "mode" => $this->getAttribute($this->getAttribute(        // line 14
($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "GalleryMode")], "method"), "download" => $this->getAttribute($this->getAttribute(        // line 15
($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "GalleryDownload")], "method"), "fullScreen" => $this->getAttribute($this->getAttribute(        // line 16
($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "GalleryFullScreen")], "method")];
        // line 18
        $context["quickviewExpand"] = ((( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewExpandButton"], "method") || ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "globalExpandCharactersLimit"], "method") > 0) && ($context["description"] ?? null)) && (twig_length_filter($this->env, ($context["description"] ?? null)) <= $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "globalExpandCharactersLimit"], "method"))))) ? ("no-expand") : (""));
        // line 19
        if ($this->getAttribute(($context["j3"] ?? null), "isDescriptionEmpty", [0 => ($context["description"] ?? null)], "method")) {
            // line 20
            $context["description"] = "";
        }
        // line 22
        echo ($context["header"] ?? null);
        echo "
";
        // line 23
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")) {
            // line 24
            echo "<ul class=\"breadcrumb\">
  ";
            // line 25
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["breadcrumbs"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["breadcrumb"]) {
                // line 26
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
            // line 28
            echo "</ul>
";
            // line 29
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "pageTitlePosition"], "method") == "top")) {
                // line 30
                echo "  <h1 class=\"title page-title\"><span>";
                echo ($context["heading_title"] ?? null);
                echo "</span></h1>
";
            }
            // line 32
            echo $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/layout", 1 => "top"], "method");
            echo "
<div id=\"product-product\" class=\"container\">
  <div class=\"row\">";
            // line 34
            echo ($context["column_left"] ?? null);
            echo "
    <div id=\"content\" class=\"";
            // line 35
            echo ($context["class"] ?? null);
            echo "\">
      ";
        }
        // line 37
        echo "      ";
        echo ($context["content_top"] ?? null);
        echo "
      ";
        // line 38
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "options"], "method")) {
            // line 39
            echo "        ";
            if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "pageTitlePosition"], "method") == "default") || $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "quickview"], "method"))) {
                // line 40
                echo "          <h1 class=\"title page-title\">";
                echo ($context["heading_title"] ?? null);
                echo "</h1>
        ";
            }
            // line 42
            echo "      ";
        }
        // line 43
        echo "      ";
        $context["classes"] = (($this->getAttribute(($context["j3"] ?? null), "classes", [0 => ["out-of-stock" => (        // line 44
($context["product_quantity"] ?? null) <= 0), "has-countdown" =>         // line 45
($context["date_end"] ?? null), "has-zero-price" =>  !        // line 46
($context["product_price_value"] ?? null), "has-extra-button" =>         // line 47
($context["product_extra_buttons"] ?? null)]], "method") . " ") .         // line 48
($context["product_exclude_classes"] ?? null));
        // line 49
        echo "      <div class=\"product-info ";
        echo ($context["classes"] ?? null);
        echo "\">
        ";
        // line 50
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "options"], "method")) {
            // line 51
            echo "        <div class=\"product-left\">
          <div class=\"product-image direction-";
            // line 52
            echo ($context["direction"] ?? null);
            echo " position-";
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "AdditionalImagesPosition")], "method");
            echo "\">
            <div class=\"swiper main-image\" data-options='";
            // line 53
            echo twig_jsonencode_filter($this->getAttribute(($context["j3"] ?? null), "carousel", [0 => $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "getJs", [], "method"), 1 => (($context["stylePrefix"] ?? null) . "ImageCarouselStyle")], "method"), twig_constant("JSON_FORCE_OBJECT"));
            echo "' ";
            if (((((twig_length_filter($this->env, ($context["images"] ?? null)) > 1) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "AdditionalImagesStatus")], "method")) && ($context["carousel"] ?? null)) && (($context["direction"] ?? null) == "vertical"))) {
                echo "style=\"width: calc(100% - ";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_additional.width"], "method");
                echo "px)\"";
            }
            echo ">
              <div class=\"swiper-container\" ";
            // line 54
            if ($this->getAttribute(($context["j3"] ?? null), "isRTL", [], "method")) {
                echo "dir=\"rtl\"";
            }
            echo ">
                <div class=\"swiper-wrapper\">
                  ";
            // line 56
            $context["gallery"] = [];
            // line 57
            echo "                  ";
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["images"] ?? null));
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
            foreach ($context['_seq'] as $context["_key"] => $context["image"]) {
                // line 58
                echo "                    ";
                $context["gallery"] = twig_array_merge(($context["gallery"] ?? null), [0 => ["src" => $this->getAttribute($context["image"], "popup", []), "thumb" => $this->getAttribute($context["image"], "galleryThumb", []), "subHtml" => ($context["heading_title"] ?? null)]]);
                // line 59
                echo "                    <div class=\"swiper-slide\" ";
                if (( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "GalleryStatus")], "method"))) {
                    echo " data-gallery=\".lightgallery-product-images\" data-index=\"";
                    echo $this->getAttribute($context["loop"], "index0", []);
                    echo "\" ";
                }
                echo ">
                      <img src=\"";
                // line 60
                echo $this->getAttribute($context["image"], "image", []);
                echo "\" ";
                if ($this->getAttribute($context["image"], "image2x", [])) {
                    echo "srcset=\"";
                    echo $this->getAttribute($context["image"], "image", []);
                    echo " 1x, ";
                    echo $this->getAttribute($context["image"], "image2x", []);
                    echo " 2x\"";
                }
                echo " data-largeimg=\"";
                echo $this->getAttribute($context["image"], "popup", []);
                echo "\" alt=\"";
                echo ($context["heading_title"] ?? null);
                echo "\" title=\"";
                echo ($context["heading_title"] ?? null);
                echo "\" width=\"";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_thumb.width"], "method");
                echo "\" height=\"";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_thumb.height"], "method");
                echo "\" ";
                if ( !$this->getAttribute($context["loop"], "first", [])) {
                    echo "loading=\"lazy\"";
                }
                echo "/>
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
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['image'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 63
            echo "                </div>
              </div>
              <div class=\"swiper-controls\">
                <div class=\"swiper-buttons\">
                  <div class=\"swiper-button-prev\"></div>
                  <div class=\"swiper-button-next\"></div>
                </div>
                <div class=\"swiper-pagination\"></div>
              </div>
              ";
            // line 72
            if (($context["product_labels"] ?? null)) {
                // line 73
                echo "                <div class=\"product-labels\">
                  ";
                // line 74
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(($context["product_labels"] ?? null));
                foreach ($context['_seq'] as $context["id"] => $context["label"]) {
                    // line 75
                    echo "                    <span class=\"product-label product-label-";
                    echo $context["id"];
                    echo " product-label-";
                    echo $this->getAttribute($context["label"], "display", []);
                    echo "\"><b>";
                    echo $this->getAttribute($context["label"], "label", []);
                    echo "</b></span>
                  ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['id'], $context['label'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 77
                echo "                </div>
              ";
            }
            // line 79
            echo "            </div>
            ";
            // line 80
            if (((twig_length_filter($this->env, ($context["images"] ?? null)) > 1) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "AdditionalImagesStatus")], "method"))) {
                // line 81
                echo "              ";
                if (($context["carousel"] ?? null)) {
                    // line 82
                    echo "                <div class=\"swiper additional-images\" data-options='";
                    echo twig_jsonencode_filter(($context["carouselOptions"] ?? null), twig_constant("JSON_FORCE_OBJECT"));
                    echo "' ";
                    if ((($context["direction"] ?? null) == "vertical")) {
                        echo "style=\"width: ";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_additional.width"], "method");
                        echo "px\"";
                    }
                    echo ">
                  <div class=\"swiper-container\" ";
                    // line 83
                    if ($this->getAttribute(($context["j3"] ?? null), "isRTL", [], "method")) {
                        echo "dir=\"rtl\"";
                    }
                    echo ">
                    <div class=\"swiper-wrapper\">
                      ";
                    // line 85
                    $context['_parent'] = $context;
                    $context['_seq'] = twig_ensure_traversable(($context["images"] ?? null));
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
                    foreach ($context['_seq'] as $context["_key"] => $context["image"]) {
                        // line 86
                        echo "                        <div class=\"swiper-slide additional-image\" data-index=\"";
                        echo $this->getAttribute($context["loop"], "index0", []);
                        echo "\">
                          <img src=\"";
                        // line 87
                        echo $this->getAttribute($context["image"], "thumb", []);
                        echo "\" ";
                        if ($this->getAttribute($context["image"], "thumb2x", [])) {
                            echo "srcset=\"";
                            echo $this->getAttribute($context["image"], "thumb", []);
                            echo " 1x, ";
                            echo $this->getAttribute($context["image"], "thumb2x", []);
                            echo " 2x\"";
                        }
                        echo " alt=\"";
                        echo ($context["heading_title"] ?? null);
                        echo "\" title=\"";
                        echo ($context["heading_title"] ?? null);
                        echo "\" width=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_additional.width"], "method");
                        echo "\" height=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_additional.height"], "method");
                        echo "\" ";
                        if ( !$this->getAttribute($context["loop"], "first", [])) {
                            echo "loading=\"lazy\"";
                        }
                        echo "/>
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
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['image'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 90
                    echo "                    </div>
                  </div>
                  <div class=\"swiper-buttons\">
                    <div class=\"swiper-button-prev\"></div>
                    <div class=\"swiper-button-next\"></div>
                  </div>
                  <div class=\"swiper-pagination\"></div>
                </div>
              ";
                } else {
                    // line 99
                    echo "                <div class=\"additional-images\">
                  ";
                    // line 100
                    $context['_parent'] = $context;
                    $context['_seq'] = twig_ensure_traversable(($context["images"] ?? null));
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
                    foreach ($context['_seq'] as $context["_key"] => $context["image"]) {
                        // line 101
                        echo "                    <div class=\"additional-image\" data-index=\"";
                        echo $this->getAttribute($context["loop"], "index0", []);
                        echo "\">
                      <img src=\"";
                        // line 102
                        echo $this->getAttribute($context["image"], "thumb", []);
                        echo "\" alt=\"";
                        echo ($context["heading_title"] ?? null);
                        echo "\" title=\"";
                        echo ($context["heading_title"] ?? null);
                        echo "\" width=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_additional.width"], "method");
                        echo "\" height=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_additional.height"], "method");
                        echo "\"/>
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
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['image'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 105
                    echo "                </div>
              ";
                }
                // line 107
                echo "            ";
            }
            // line 108
            echo "          </div>
          ";
            // line 109
            if (( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "GalleryStatus")], "method"))) {
                // line 110
                echo "          <div class=\"lightgallery lightgallery-product-images\" data-images='";
                echo twig_escape_filter($this->env, twig_jsonencode_filter(($context["gallery"] ?? null)));
                echo "' data-options='";
                echo twig_jsonencode_filter(($context["galleryOptions"] ?? null), twig_constant("JSON_FORCE_OBJECT"));
                echo "'></div>
          ";
            }
            // line 112
            echo "          ";
            if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "options"], "method")) {
                // line 113
                echo "            ";
                if ($this->getAttribute(($context["product_blocks"] ?? null), "image", [])) {
                    // line 114
                    echo "            <div class=\"product-blocks blocks-image\">
              ";
                    // line 115
                    echo twig_join_filter($this->getAttribute(($context["product_blocks"] ?? null), "image", []));
                    echo "
            </div>
            ";
                }
                // line 118
                echo "          ";
            }
            // line 119
            echo "          ";
            if ((((($context["description"] ?? null) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "quickview"], "method")) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewDescription"], "method")) && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewDescriptionPosition"], "method") == "image"))) {
                // line 120
                echo "            <div class=\"description ";
                echo ($context["quickviewExpand"] ?? null);
                echo "\">
              <div class=\"expand-block\">
                <div class=\"expand-content\">
                  ";
                // line 123
                echo ($context["description"] ?? null);
                echo "
                </div>
                ";
                // line 125
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewExpandButton"], "method")) {
                    // line 126
                    echo "                  <div class=\"block-expand-overlay\"><a class=\"block-expand btn\"></a></div>
                ";
                }
                // line 128
                echo "              </div>
            </div>
          ";
            }
            // line 131
            echo "          ";
            if (((($context["tags"] ?? null) &&  !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")) && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "TagsPosition")], "method") == "image"))) {
                // line 132
                echo "            <div class=\"tags\">
              <span class=\"tags-title\">";
                // line 133
                echo ($context["text_tags"] ?? null);
                echo "</span>
              ";
                // line 134
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(($context["tags"] ?? null));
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
                foreach ($context['_seq'] as $context["_key"] => $context["tag"]) {
                    // line 135
                    echo "                <a href=\"";
                    echo $this->getAttribute($context["tag"], "href", []);
                    echo "\">";
                    echo $this->getAttribute($context["tag"], "tag", []);
                    echo "</a>
                ";
                    // line 136
                    if ( !$this->getAttribute($context["loop"], "last", [])) {
                        echo "<b>,</b>";
                    }
                    // line 137
                    echo "              ";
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
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['tag'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 138
                echo "            </div>
          ";
            }
            // line 140
            echo "        </div>
        ";
        }
        // line 142
        echo "        <div class=\"product-right\">
          <div id=\"product\" class=\"product-details\">
          ";
        // line 144
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "options"], "method")) {
            // line 145
            echo "          <div class=\"title page-title\">";
            echo ($context["heading_title"] ?? null);
            echo "</div>
          ";
            // line 146
            if ($this->getAttribute(($context["product_blocks"] ?? null), "top", [])) {
                // line 147
                echo "          <div class=\"product-blocks blocks-top\">
          ";
                // line 148
                echo twig_join_filter($this->getAttribute(($context["product_blocks"] ?? null), "top", []));
                echo "
          </div>
          ";
            }
            // line 151
            echo "          ";
        }
        // line 152
        echo "
          ";
        // line 153
        if ((((($context["description"] ?? null) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "quickview"], "method")) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewDescription"], "method")) && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewDescriptionPosition"], "method") == "top"))) {
            // line 154
            echo "            <div class=\"description ";
            echo ($context["quickviewExpand"] ?? null);
            echo "\">
              <div class=\"expand-block\">
                <div class=\"expand-content\">
                  ";
            // line 157
            echo ($context["description"] ?? null);
            echo "
                </div>
                ";
            // line 159
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewExpandButton"], "method")) {
                // line 160
                echo "                  <div class=\"block-expand-overlay\"><a class=\"block-expand btn\"></a></div>
                ";
            }
            // line 162
            echo "              </div>
            </div>
          ";
        }
        // line 165
        echo "
          ";
        // line 166
        if ((( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "options"], "method") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "Stats")], "method")) && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "StatsPosition")], "method") == "default"))) {
            // line 167
            echo "            <div class=\"product-stats\">
              <ul class=\"list-unstyled\">
                ";
            // line 169
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductStock")], "method")) {
                // line 170
                echo "                  <li class=\"product-stock ";
                if ((($context["product_quantity"] ?? null) > 0)) {
                    echo "in-stock";
                } else {
                    echo "out-of-stock";
                }
                echo "\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductStockText")], "method");
                echo ":</b> <span>";
                echo ($context["stock"] ?? null);
                echo "</span></li>
                ";
            }
            // line 172
            echo "                ";
            if (((($context["manufacturer"] ?? null) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductManufacturer")], "method")) && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductManufacturerDisplay")], "method") == "list"))) {
                // line 173
                echo "                  <li class=\"product-manufacturer\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductManufacturerText")], "method");
                echo ":</b> <a href=\"";
                echo ($context["manufacturers"] ?? null);
                echo "\">";
                echo ($context["manufacturer"] ?? null);
                echo "</a></li>
                ";
            }
            // line 175
            echo "                ";
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductReward")], "method") && ($context["reward"] ?? null))) {
                // line 176
                echo "                  <li class=\"product-reward\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductRewardText")], "method");
                echo ":</b> <span>";
                echo ($context["reward"] ?? null);
                echo "</span></li>
                ";
            }
            // line 178
            echo "                ";
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductModel")], "method") && ($context["model"] ?? null))) {
                // line 179
                echo "                  <li class=\"product-model\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductModelText")], "method");
                echo ":</b> <span>";
                echo ($context["model"] ?? null);
                echo "</span></li>
                ";
            }
            // line 181
            echo "                ";
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductWeight")], "method") && ($context["product_weight"] ?? null))) {
                // line 182
                echo "                  <li class=\"product-weight\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductWeightText")], "method");
                echo ":</b> <span>";
                echo ($context["product_weight"] ?? null);
                echo "</span></li>
                ";
            }
            // line 184
            echo "                ";
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductDimension")], "method") && ($context["product_dimension"] ?? null))) {
                // line 185
                echo "                  <li class=\"product-dimension\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductDimensionText")], "method");
                echo ":</b> <span>";
                echo ($context["product_length"] ?? null);
                echo " x ";
                echo ($context["product_width"] ?? null);
                echo " x ";
                echo ($context["product_height"] ?? null);
                echo "</span></li>
                ";
            }
            // line 187
            echo "                ";
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductSKU")], "method") && ($context["product_sku"] ?? null))) {
                // line 188
                echo "                  <li class=\"product-sku\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductSKUText")], "method");
                echo ":</b> <span> ";
                echo ($context["product_sku"] ?? null);
                echo "</span></li>
                ";
            }
            // line 190
            echo "                ";
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductUPC")], "method") && ($context["product_upc"] ?? null))) {
                // line 191
                echo "                  <li class=\"product-upc\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductUPCText")], "method");
                echo ":</b> <span>";
                echo ($context["product_upc"] ?? null);
                echo "</span></li>
                ";
            }
            // line 193
            echo "                ";
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductEAN")], "method") && ($context["product_ean"] ?? null))) {
                // line 194
                echo "                  <li class=\"product-ean\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductEANText")], "method");
                echo ":</b> <span>";
                echo ($context["product_ean"] ?? null);
                echo "</span></li>
                ";
            }
            // line 196
            echo "                ";
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductJAN")], "method") && ($context["product_jan"] ?? null))) {
                // line 197
                echo "                  <li class=\"product-jan\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductJANText")], "method");
                echo ":</b> <span>";
                echo ($context["product_jan"] ?? null);
                echo "</span></li>
                ";
            }
            // line 199
            echo "                ";
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductISBN")], "method") && ($context["product_isbn"] ?? null))) {
                // line 200
                echo "                  <li class=\"product-isbn\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductISBNText")], "method");
                echo ":</b> <span>";
                echo ($context["product_isbn"] ?? null);
                echo "</span></li>
                ";
            }
            // line 202
            echo "                ";
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductMPN")], "method") && ($context["product_mpn"] ?? null))) {
                // line 203
                echo "                  <li class=\"product-mpn\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductMPNText")], "method");
                echo ":</b> <span>";
                echo ($context["product_mpn"] ?? null);
                echo "</span></li>
                ";
            }
            // line 205
            echo "                ";
            if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductLocation")], "method") && ($context["product_location"] ?? null))) {
                // line 206
                echo "                  <li class=\"product-location\"><b>";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductLocationText")], "method");
                echo ":</b> <span>";
                echo ($context["product_location"] ?? null);
                echo "</span></li>
                ";
            }
            // line 208
            echo "              </ul>
              ";
            // line 209
            if (((($context["manufacturer"] ?? null) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductManufacturer")], "method")) && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductManufacturerDisplay")], "method") == "image"))) {
                // line 210
                echo "                <div class=\"brand-image product-manufacturer\">
                  <a href=\"";
                // line 211
                echo ($context["manufacturers"] ?? null);
                echo "\">
                    ";
                // line 212
                if (($context["manufacturer_image"] ?? null)) {
                    // line 213
                    echo "                      <img src=\"";
                    echo ($context["manufacturer_image"] ?? null);
                    echo "\" ";
                    if (($context["manufacturer_image2x"] ?? null)) {
                        echo "srcset=\"";
                        echo ($context["manufacturer_image"] ?? null);
                        echo " 1x, ";
                        echo ($context["manufacturer_image2x"] ?? null);
                        echo " 2x\"";
                    }
                    echo " alt=\"";
                    echo ($context["manufacturer"] ?? null);
                    echo "\" width=\"";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_manufacturer_logo.width"], "method");
                    echo "\" height=\"";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_manufacturer_logo.height"], "method");
                    echo "\"/>
                    ";
                }
                // line 215
                echo "                    <span>";
                echo ($context["manufacturer"] ?? null);
                echo "</span>
                  </a>
                </div>
              ";
            }
            // line 219
            echo "              ";
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "CustomStats")], "method")) {
                // line 220
                echo "                <div class=\"custom-stats\">
                  ";
                // line 221
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductSold")], "method")) {
                    // line 222
                    echo "                    <div class=\"product-sold\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getWithValue", [0 => (($context["stylePrefix"] ?? null) . "SoldText"), 1 => ($context["products_sold"] ?? null)], "method");
                    echo "</b></div>
                  ";
                }
                // line 224
                echo "                  ";
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductViews")], "method")) {
                    // line 225
                    echo "                    <div class=\"product-views\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getWithValue", [0 => (($context["stylePrefix"] ?? null) . "ViewsText"), 1 => ($context["product_views"] ?? null)], "method");
                    echo "</b></div>
                  ";
                }
                // line 227
                echo "                </div>
              ";
            }
            // line 229
            echo "            </div>
          ";
        }
        // line 231
        echo "
          ";
        // line 232
        if ((($context["review_status"] ?? null) &&  !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method"))) {
            // line 233
            echo "            <div class=\"rating rating-page\">
              <div class=\"rating-stars\">
                ";
            // line 235
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(range(1, 5));
            foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                // line 236
                echo "                  ";
                if ((($context["rating"] ?? null) < $context["i"])) {
                    // line 237
                    echo "                    <span class=\"fa fa-stack\">
                      <i class=\"fa fa-star-o fa-stack-1x\"></i>
                    </span>";
                } else {
                    // line 240
                    echo "                    <span class=\"fa fa-stack\">
                      <i class=\"fa fa-star fa-stack-1x\"></i>
                      <i class=\"fa fa-star-o fa-stack-1x\"></i>
                    </span>
                  ";
                }
                // line 245
                echo "                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 246
            echo "              </div>
              <div class=\"review-links\">
                <a>";
            // line 248
            echo ($context["reviews"] ?? null);
            echo "</a>
                <b>";
            // line 249
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "RatingSeparator")], "method");
            echo "</b>
                <a>";
            // line 250
            echo ($context["text_write"] ?? null);
            echo "</a>
              </div>
            </div>
          ";
        }
        // line 254
        echo "
          ";
        // line 255
        if ((($context["date_end"] ?? null) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")) ? ("quickviewCountdown") : ("countdownStatus"))], "method"))) {
            // line 256
            echo "            <div class=\"countdown-wrapper\">
              ";
            // line 257
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "CountdownText")], "method")) {
                // line 258
                echo "              <h5 class=\"countdown-title title\">";
                echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "CountdownText")], "method");
                echo "</h5>
              ";
            }
            // line 260
            echo "              <div class=\"countdown\" data-date=\"";
            echo ($context["date_end"] ?? null);
            echo "\">
                <div><i class=\"fa fa-spinner fa-spin\"></i><span>";
            // line 261
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "countdownDay"], "method");
            echo "</span></div>
                <div><i class=\"fa fa-spinner fa-spin\"></i><span>";
            // line 262
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "countdownHour"], "method");
            echo "</span></div>
                <div><i class=\"fa fa-spinner fa-spin\"></i><span>";
            // line 263
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "countdownMin"], "method");
            echo "</span></div>
                <div><i class=\"fa fa-spinner fa-spin\"></i><span>";
            // line 264
            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "countdownSec"], "method");
            echo "</span></div>
              </div>
            </div>
          ";
        }
        // line 268
        echo "
          ";
        // line 269
        if ((($context["price"] ?? null) &&  !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "options"], "method"))) {
            // line 270
            echo "          <div class=\"product-price-group\">
           <div class=\"price-wrapper\">
             <div class=\"price-group\">
               ";
            // line 273
            if ( !($context["special"] ?? null)) {
                // line 274
                echo "                 <div class=\"product-price\">";
                echo ($context["price"] ?? null);
                echo "</div>
               ";
            } else {
                // line 276
                echo "                 <div class=\"product-price-new\">";
                echo ($context["special"] ?? null);
                echo "</div>
                 <div class=\"product-price-old\">";
                // line 277
                echo ($context["price"] ?? null);
                echo "</div>
               ";
            }
            // line 279
            echo "             </div>
             ";
            // line 280
            if (($context["tax"] ?? null)) {
                // line 281
                echo "               <div class=\"product-tax\">";
                echo ($context["text_tax"] ?? null);
                echo " ";
                echo ($context["tax"] ?? null);
                echo "</div>
             ";
            }
            // line 283
            echo "             ";
            if (($context["points"] ?? null)) {
                // line 284
                echo "               <div class=\"product-points\">";
                echo ($context["text_points"] ?? null);
                echo " ";
                echo ($context["points"] ?? null);
                echo "</div>
             ";
            }
            // line 286
            echo "
             ";
            // line 287
            if (($context["discounts"] ?? null)) {
                // line 288
                echo "               <div class=\"discounts\">
                 ";
                // line 289
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(($context["discounts"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["discount"]) {
                    // line 290
                    echo "                   <div class=\"product-discount\">";
                    echo $this->getAttribute($context["discount"], "quantity", []);
                    echo ($context["text_discount"] ?? null);
                    echo $this->getAttribute($context["discount"], "price", []);
                    echo "</div>
                 ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['discount'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 292
                echo "               </div>
             ";
            }
            // line 294
            echo "           </div>
            ";
            // line 295
            if ((( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "options"], "method") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "Stats")], "method")) && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "StatsPosition")], "method") == "price"))) {
                // line 296
                echo "              <div class=\"product-stats\">
                <ul class=\"list-unstyled\">
                  ";
                // line 298
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductStock")], "method")) {
                    // line 299
                    echo "                    <li class=\"product-stock ";
                    if ((($context["product_quantity"] ?? null) > 0)) {
                        echo "in-stock";
                    } else {
                        echo "out-of-stock";
                    }
                    echo "\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductStockText")], "method");
                    echo ":</b> <span>";
                    echo ($context["stock"] ?? null);
                    echo "</span></li>
                  ";
                }
                // line 301
                echo "                  ";
                if (((($context["manufacturer"] ?? null) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductManufacturer")], "method")) && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductManufacturerDisplay")], "method") == "list"))) {
                    // line 302
                    echo "                    <li class=\"product-manufacturer\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductManufacturerText")], "method");
                    echo ":</b> <a href=\"";
                    echo ($context["manufacturers"] ?? null);
                    echo "\">";
                    echo ($context["manufacturer"] ?? null);
                    echo "</a></li>
                  ";
                }
                // line 304
                echo "                  ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductReward")], "method") && ($context["reward"] ?? null))) {
                    // line 305
                    echo "                    <li class=\"product-reward\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductRewardText")], "method");
                    echo ":</b> <span>";
                    echo ($context["reward"] ?? null);
                    echo "</span></li>
                  ";
                }
                // line 307
                echo "                  ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductModel")], "method") && ($context["model"] ?? null))) {
                    // line 308
                    echo "                    <li class=\"product-model\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductModelText")], "method");
                    echo ":</b> <span>";
                    echo ($context["model"] ?? null);
                    echo "</span></li>
                  ";
                }
                // line 310
                echo "                  ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductWeight")], "method") && ($context["product_weight"] ?? null))) {
                    // line 311
                    echo "                    <li class=\"product-weight\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductWeightText")], "method");
                    echo ":</b> <span>";
                    echo ($context["product_weight"] ?? null);
                    echo "</span></li>
                  ";
                }
                // line 313
                echo "                  ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductDimension")], "method") && ($context["product_dimension"] ?? null))) {
                    // line 314
                    echo "                    <li class=\"product-dimension\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductDimensionText")], "method");
                    echo ":</b> <span>";
                    echo ($context["product_length"] ?? null);
                    echo " x ";
                    echo ($context["product_width"] ?? null);
                    echo " x ";
                    echo ($context["product_height"] ?? null);
                    echo "</span></li>
                  ";
                }
                // line 316
                echo "                  ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductSKU")], "method") && ($context["product_sku"] ?? null))) {
                    // line 317
                    echo "                    <li class=\"product-sku\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductSKUText")], "method");
                    echo ":</b> <span> ";
                    echo ($context["product_sku"] ?? null);
                    echo "</span></li>
                  ";
                }
                // line 319
                echo "                  ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductUPC")], "method") && ($context["product_upc"] ?? null))) {
                    // line 320
                    echo "                    <li class=\"product-upc\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductUPCText")], "method");
                    echo ":</b> <span>";
                    echo ($context["product_upc"] ?? null);
                    echo "</span></li>
                  ";
                }
                // line 322
                echo "                  ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductEAN")], "method") && ($context["product_ean"] ?? null))) {
                    // line 323
                    echo "                    <li class=\"product-ean\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductEANText")], "method");
                    echo ":</b> <span>";
                    echo ($context["product_ean"] ?? null);
                    echo "</span></li>
                  ";
                }
                // line 325
                echo "                  ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductJAN")], "method") && ($context["product_jan"] ?? null))) {
                    // line 326
                    echo "                    <li class=\"product-jan\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductJANText")], "method");
                    echo ":</b> <span>";
                    echo ($context["product_jan"] ?? null);
                    echo "</span></li>
                  ";
                }
                // line 328
                echo "                  ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductISBN")], "method") && ($context["product_isbn"] ?? null))) {
                    // line 329
                    echo "                    <li class=\"product-isbn\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductISBNText")], "method");
                    echo ":</b> <span>";
                    echo ($context["product_isbn"] ?? null);
                    echo "</span></li>
                  ";
                }
                // line 331
                echo "                  ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductMPN")], "method") && ($context["product_mpn"] ?? null))) {
                    // line 332
                    echo "                    <li class=\"product-mpn\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductMPNText")], "method");
                    echo ":</b> <span>";
                    echo ($context["product_mpn"] ?? null);
                    echo "</span></li>
                  ";
                }
                // line 334
                echo "                  ";
                if (($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductLocation")], "method") && ($context["product_location"] ?? null))) {
                    // line 335
                    echo "                    <li class=\"product-location\"><b>";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductLocationText")], "method");
                    echo ":</b> <span>";
                    echo ($context["product_location"] ?? null);
                    echo "</span></li>
                  ";
                }
                // line 337
                echo "                </ul>
                ";
                // line 338
                if (((($context["manufacturer"] ?? null) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductManufacturer")], "method")) && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductManufacturerDisplay")], "method") == "image"))) {
                    // line 339
                    echo "                  <div class=\"brand-image product-manufacturer\">
                    <a href=\"";
                    // line 340
                    echo ($context["manufacturers"] ?? null);
                    echo "\">
                      ";
                    // line 341
                    if (($context["manufacturer_image"] ?? null)) {
                        // line 342
                        echo "                        <img src=\"";
                        echo ($context["manufacturer_image"] ?? null);
                        echo "\" ";
                        if (($context["manufacturer_image2x"] ?? null)) {
                            echo "srcset=\"";
                            echo ($context["manufacturer_image"] ?? null);
                            echo " 1x, ";
                            echo ($context["manufacturer_image2x"] ?? null);
                            echo " 2x\"";
                        }
                        echo " alt=\"";
                        echo ($context["manufacturer"] ?? null);
                        echo "\" width=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_manufacturer_logo.width"], "method");
                        echo "\" height=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_manufacturer_logo.height"], "method");
                        echo "\"/>
                      ";
                    }
                    // line 344
                    echo "                      <span>";
                    echo ($context["manufacturer"] ?? null);
                    echo "</span>
                    </a>
                  </div>
                ";
                }
                // line 348
                echo "                ";
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "CustomStats")], "method")) {
                    // line 349
                    echo "                  <div class=\"custom-stats\">
                    ";
                    // line 350
                    if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductSold")], "method")) {
                        // line 351
                        echo "                      <div class=\"product-sold\"><b>";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getWithValue", [0 => (($context["stylePrefix"] ?? null) . "SoldText"), 1 => ($context["products_sold"] ?? null)], "method");
                        echo "</b></div>
                    ";
                    }
                    // line 353
                    echo "                    ";
                    if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ProductViews")], "method")) {
                        // line 354
                        echo "                      <div class=\"product-views\"><b>";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "getWithValue", [0 => (($context["stylePrefix"] ?? null) . "ViewsText"), 1 => ($context["product_views"] ?? null)], "method");
                        echo "</b></div>
                    ";
                    }
                    // line 356
                    echo "                  </div>
                ";
                }
                // line 358
                echo "              </div>
            ";
            }
            // line 360
            echo "          </div>
          ";
        }
        // line 362
        echo "
          ";
        // line 363
        if (($context["options"] ?? null)) {
            // line 364
            echo "          <div class=\"product-options\">
            <h3 class=\"options-title title\">";
            // line 365
            echo ($context["text_option"] ?? null);
            echo "</h3>
            ";
            // line 366
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["options"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["option"]) {
                // line 367
                echo "            ";
                if (($this->getAttribute($context["option"], "type", []) == "select")) {
                    // line 368
                    echo "            <div class=\"form-group";
                    if ($this->getAttribute($context["option"], "required", [])) {
                        echo " required ";
                    }
                    echo " product-option-";
                    echo $this->getAttribute($context["option"], "type", []);
                    echo " ";
                    if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "OptionsPushSelect")], "method")) {
                        echo "push-option";
                    }
                    echo "\">
              <label class=\"control-label\" for=\"input-option";
                    // line 369
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\">";
                    echo $this->getAttribute($context["option"], "name", []);
                    echo "</label>
              <select name=\"option[";
                    // line 370
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "]\" id=\"input-option";
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\" class=\"form-control\">
                <option value=\"\">";
                    // line 371
                    echo ($context["text_select"] ?? null);
                    echo "</option>
                ";
                    // line 372
                    $context['_parent'] = $context;
                    $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["option"], "product_option_value", []));
                    foreach ($context['_seq'] as $context["_key"] => $context["option_value"]) {
                        // line 373
                        echo "                <option value=\"";
                        echo $this->getAttribute($context["option_value"], "product_option_value_id", []);
                        echo "\">";
                        echo $this->getAttribute($context["option_value"], "name", []);
                        echo "
                ";
                        // line 374
                        if (($this->getAttribute($context["option_value"], "price", []) && ($context["optionPrice"] ?? null))) {
                            // line 375
                            echo "                (";
                            echo $this->getAttribute($context["option_value"], "price_prefix", []);
                            echo $this->getAttribute($context["option_value"], "price", []);
                            echo ")
                ";
                        }
                        // line 376
                        echo " </option>
                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['option_value'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 378
                    echo "              </select>
            </div>
            ";
                }
                // line 381
                echo "            ";
                if (($this->getAttribute($context["option"], "type", []) == "radio")) {
                    // line 382
                    echo "            <div class=\"form-group";
                    if ($this->getAttribute($context["option"], "required", [])) {
                        echo " required ";
                    }
                    echo " product-option-";
                    echo $this->getAttribute($context["option"], "type", []);
                    echo " ";
                    if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "OptionsPushRadio")], "method")) {
                        echo "push-option";
                    }
                    echo "\">
              <label class=\"control-label\">";
                    // line 383
                    echo $this->getAttribute($context["option"], "name", []);
                    echo "</label>
              <div id=\"input-option";
                    // line 384
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\"> ";
                    $context['_parent'] = $context;
                    $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["option"], "product_option_value", []));
                    foreach ($context['_seq'] as $context["_key"] => $context["option_value"]) {
                        // line 385
                        echo "                <div class=\"radio\">
                  <label>
                    <input type=\"radio\" name=\"option[";
                        // line 387
                        echo $this->getAttribute($context["option"], "product_option_id", []);
                        echo "]\" value=\"";
                        echo $this->getAttribute($context["option_value"], "product_option_value_id", []);
                        echo "\" />
                    ";
                        // line 388
                        if ($this->getAttribute($context["option_value"], "image", [])) {
                            echo " <img width=\"";
                            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_options.width"], "method");
                            echo "\" height=\"";
                            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_options.height"], "method");
                            echo "\" src=\"";
                            echo $this->getAttribute($context["option_value"], "image", []);
                            echo "\" alt=\"";
                            echo $this->getAttribute($context["option_value"], "name", []);
                            echo " ";
                            if (($this->getAttribute($context["option_value"], "price", []) && ($context["optionPrice"] ?? null))) {
                                echo " ";
                                echo $this->getAttribute($context["option_value"], "price_prefix", []);
                                echo " ";
                                echo $this->getAttribute($context["option_value"], "price", []);
                                echo " ";
                            }
                            echo "\" data-toggle=\"tooltip\" data-tooltip-class=\"push-tooltip\" data-placement=\"";
                            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "PushTooltipPosition")], "method");
                            echo "\" title=\"";
                            echo $this->getAttribute($context["option_value"], "name", []);
                            echo " ";
                            if (($this->getAttribute($context["option_value"], "price", []) && ($context["optionPrice"] ?? null))) {
                                echo " (";
                                echo $this->getAttribute($context["option_value"], "price_prefix", []);
                                echo $this->getAttribute($context["option_value"], "price", []);
                                echo ") ";
                            }
                            echo "\"/> ";
                        }
                        // line 389
                        echo "                    <span class=\"option-value\">
                      ";
                        // line 390
                        echo $this->getAttribute($context["option_value"], "name", []);
                        echo "
                      ";
                        // line 391
                        if (($this->getAttribute($context["option_value"], "price", []) && ($context["optionPrice"] ?? null))) {
                            // line 392
                            echo "                        <span class=\"option-price\">
                          (";
                            // line 393
                            echo $this->getAttribute($context["option_value"], "price_prefix", []);
                            echo $this->getAttribute($context["option_value"], "price", []);
                            echo ")
                        </span>
                      ";
                        }
                        // line 396
                        echo "                    </span>
                  </label>
                </div>
                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['option_value'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 399
                    echo " </div>
            </div>
            ";
                }
                // line 402
                echo "            ";
                if (($this->getAttribute($context["option"], "type", []) == "checkbox")) {
                    // line 403
                    echo "            <div class=\"form-group";
                    if ($this->getAttribute($context["option"], "required", [])) {
                        echo " required ";
                    }
                    echo " product-option-";
                    echo $this->getAttribute($context["option"], "type", []);
                    echo " ";
                    if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "OptionsPushCheckbox")], "method")) {
                        echo "push-option";
                    }
                    echo "\">
              <label class=\"control-label\">";
                    // line 404
                    echo $this->getAttribute($context["option"], "name", []);
                    echo "</label>
              <div id=\"input-option";
                    // line 405
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\"> ";
                    $context['_parent'] = $context;
                    $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["option"], "product_option_value", []));
                    foreach ($context['_seq'] as $context["_key"] => $context["option_value"]) {
                        // line 406
                        echo "                <div class=\"checkbox\">
                  <label>
                    <input type=\"checkbox\" name=\"option[";
                        // line 408
                        echo $this->getAttribute($context["option"], "product_option_id", []);
                        echo "][]\" value=\"";
                        echo $this->getAttribute($context["option_value"], "product_option_value_id", []);
                        echo "\" />
                    ";
                        // line 409
                        if ($this->getAttribute($context["option_value"], "image", [])) {
                            echo " <img width=\"";
                            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_options.width"], "method");
                            echo "\" height=\"";
                            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "image_dimensions_options.height"], "method");
                            echo "\" src=\"";
                            echo $this->getAttribute($context["option_value"], "image", []);
                            echo "\" alt=\"";
                            echo $this->getAttribute($context["option_value"], "name", []);
                            echo " ";
                            if (($this->getAttribute($context["option_value"], "price", []) && ($context["optionPrice"] ?? null))) {
                                echo " ";
                                echo $this->getAttribute($context["option_value"], "price_prefix", []);
                                echo " ";
                                echo $this->getAttribute($context["option_value"], "price", []);
                                echo " ";
                            }
                            echo "\" data-toggle=\"tooltip\" data-tooltip-class=\"push-tooltip\" data-placement=\"";
                            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "PushTooltipPosition")], "method");
                            echo "\" title=\"";
                            echo $this->getAttribute($context["option_value"], "name", []);
                            echo " ";
                            if (($this->getAttribute($context["option_value"], "price", []) && ($context["optionPrice"] ?? null))) {
                                echo " (";
                                echo $this->getAttribute($context["option_value"], "price_prefix", []);
                                echo $this->getAttribute($context["option_value"], "price", []);
                                echo ") ";
                            }
                            echo "\"/> ";
                        }
                        // line 410
                        echo "                    <span class=\"option-value\">
                      ";
                        // line 411
                        echo $this->getAttribute($context["option_value"], "name", []);
                        echo "
                      ";
                        // line 412
                        if (($this->getAttribute($context["option_value"], "price", []) && ($context["optionPrice"] ?? null))) {
                            // line 413
                            echo "                        <span class=\"option-price\">(";
                            echo $this->getAttribute($context["option_value"], "price_prefix", []);
                            echo $this->getAttribute($context["option_value"], "price", []);
                            echo ")</span>
                      ";
                        }
                        // line 415
                        echo "                    </span>
                  </label>
                </div>
                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['option_value'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 418
                    echo " </div>
            </div>
            ";
                }
                // line 421
                echo "            ";
                if (($this->getAttribute($context["option"], "type", []) == "text")) {
                    // line 422
                    echo "            <div class=\"form-group";
                    if ($this->getAttribute($context["option"], "required", [])) {
                        echo " required ";
                    }
                    echo " product-option-";
                    echo $this->getAttribute($context["option"], "type", []);
                    echo "\">
              <label class=\"control-label\" for=\"input-option";
                    // line 423
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\">";
                    echo $this->getAttribute($context["option"], "name", []);
                    echo "</label>
              <input type=\"text\" name=\"option[";
                    // line 424
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "]\" value=\"";
                    echo $this->getAttribute($context["option"], "value", []);
                    echo "\" placeholder=\"";
                    echo $this->getAttribute($context["option"], "name", []);
                    echo "\" id=\"input-option";
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\" class=\"form-control\" />
            </div>
            ";
                }
                // line 427
                echo "            ";
                if (($this->getAttribute($context["option"], "type", []) == "textarea")) {
                    // line 428
                    echo "            <div class=\"form-group";
                    if ($this->getAttribute($context["option"], "required", [])) {
                        echo " required ";
                    }
                    echo " product-option-";
                    echo $this->getAttribute($context["option"], "type", []);
                    echo "\">
              <label class=\"control-label\" for=\"input-option";
                    // line 429
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\">";
                    echo $this->getAttribute($context["option"], "name", []);
                    echo "</label>
              <textarea name=\"option[";
                    // line 430
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "]\" rows=\"5\" placeholder=\"";
                    echo $this->getAttribute($context["option"], "name", []);
                    echo "\" id=\"input-option";
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\" class=\"form-control\">";
                    echo $this->getAttribute($context["option"], "value", []);
                    echo "</textarea>
            </div>
            ";
                }
                // line 433
                echo "            ";
                if (($this->getAttribute($context["option"], "type", []) == "file")) {
                    // line 434
                    echo "            <div class=\"form-group";
                    if ($this->getAttribute($context["option"], "required", [])) {
                        echo " required ";
                    }
                    echo " product-option-";
                    echo $this->getAttribute($context["option"], "type", []);
                    echo "\">
              <label class=\"control-label\">";
                    // line 435
                    echo $this->getAttribute($context["option"], "name", []);
                    echo "</label>
              <button type=\"button\" id=\"button-upload";
                    // line 436
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\" data-loading-text=\"";
                    echo ($context["text_loading"] ?? null);
                    echo "\" class=\"btn btn-default btn-block\"><i class=\"fa fa-upload\"></i> ";
                    echo ($context["button_upload"] ?? null);
                    echo "</button>
              <input type=\"hidden\" name=\"option[";
                    // line 437
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "]\" value=\"\" id=\"input-option";
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\" />
            </div>
            ";
                }
                // line 440
                echo "            ";
                if (($this->getAttribute($context["option"], "type", []) == "date")) {
                    // line 441
                    echo "            <div class=\"form-group";
                    if ($this->getAttribute($context["option"], "required", [])) {
                        echo " required ";
                    }
                    echo " product-option-";
                    echo $this->getAttribute($context["option"], "type", []);
                    echo "\">
              <label class=\"control-label\" for=\"input-option";
                    // line 442
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\">";
                    echo $this->getAttribute($context["option"], "name", []);
                    echo "</label>
              <div class=\"input-group date\" data-picker-class=\"product-options pp-date-time-picker\">
                <input type=\"text\" name=\"option[";
                    // line 444
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "]\" value=\"";
                    echo $this->getAttribute($context["option"], "value", []);
                    echo "\" data-date-format=\"YYYY-MM-DD\" id=\"input-option";
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\" class=\"form-control\" />
                <span class=\"input-group-btn\">
                <button class=\"btn btn-default\" type=\"button\"><i class=\"fa fa-calendar\"></i></button>
                </span></div>
            </div>
            ";
                }
                // line 450
                echo "            ";
                if (($this->getAttribute($context["option"], "type", []) == "datetime")) {
                    // line 451
                    echo "            <div class=\"form-group";
                    if ($this->getAttribute($context["option"], "required", [])) {
                        echo " required ";
                    }
                    echo " product-option-";
                    echo $this->getAttribute($context["option"], "type", []);
                    echo "\">
              <label class=\"control-label\" for=\"input-option";
                    // line 452
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\">";
                    echo $this->getAttribute($context["option"], "name", []);
                    echo "</label>
              <div class=\"input-group datetime\" data-picker-class=\"product-options pp-date-time-picker\">
                <input type=\"text\" name=\"option[";
                    // line 454
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "]\" value=\"";
                    echo $this->getAttribute($context["option"], "value", []);
                    echo "\" data-date-format=\"YYYY-MM-DD HH:mm\" id=\"input-option";
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\" class=\"form-control\" />
                <span class=\"input-group-btn\">
                <button type=\"button\" class=\"btn btn-default\"><i class=\"fa fa-calendar\"></i></button>
                </span></div>
            </div>
            ";
                }
                // line 460
                echo "            ";
                if (($this->getAttribute($context["option"], "type", []) == "time")) {
                    // line 461
                    echo "            <div class=\"form-group";
                    if ($this->getAttribute($context["option"], "required", [])) {
                        echo " required ";
                    }
                    echo " product-option-";
                    echo $this->getAttribute($context["option"], "type", []);
                    echo "\">
              <label class=\"control-label\" for=\"input-option";
                    // line 462
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\">";
                    echo $this->getAttribute($context["option"], "name", []);
                    echo "</label>
              <div class=\"input-group time\" data-picker-class=\"product-options pp-date-time-picker\">
                <input type=\"text\" name=\"option[";
                    // line 464
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "]\" value=\"";
                    echo $this->getAttribute($context["option"], "value", []);
                    echo "\" data-date-format=\"HH:mm\" id=\"input-option";
                    echo $this->getAttribute($context["option"], "product_option_id", []);
                    echo "\" class=\"form-control\" />
                <span class=\"input-group-btn\">
                <button type=\"button\" class=\"btn btn-default\"><i class=\"fa fa-calendar\"></i></button>
                </span></div>
            </div>
            ";
                }
                // line 470
                echo "            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['option'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 471
            echo "          </div>
          ";
        }
        // line 473
        echo "
          ";
        // line 474
        if (($context["recurrings"] ?? null)) {
            // line 475
            echo "            <h3 class=\"title recurring-title\">";
            echo ($context["text_payment_recurring"] ?? null);
            echo "</h3>
            <div class=\"form-group required\">
              <select name=\"recurring_id\" class=\"form-control\">
                <option value=\"\">";
            // line 478
            echo ($context["text_select"] ?? null);
            echo "</option>
                ";
            // line 479
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["recurrings"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["recurring"]) {
                // line 480
                echo "                <option value=\"";
                echo $this->getAttribute($context["recurring"], "recurring_id", []);
                echo "\">";
                echo $this->getAttribute($context["recurring"], "name", []);
                echo "</option>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['recurring'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 482
            echo "              </select>
              <div class=\"help-block\" id=\"recurring-description\"></div>
            </div>
          ";
        }
        // line 486
        echo "
          ";
        // line 487
        if (((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCartStatus"], "method") || $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogWishlistStatus"], "method")) || $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCompareStatus"], "method")) || (($context["product_extra_buttons"] ?? null) &&  !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")))) {
            // line 488
            echo "          <div class=\"button-group-page\">
            <div class=\"buttons-wrapper\">
              <div class=\"stepper-group cart-group\">
                ";
            // line 491
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCartStatus"], "method")) {
                // line 492
                echo "                <div class=\"stepper\">
                  <label class=\"control-label\" for=\"product-quantity\">";
                // line 493
                echo ($context["entry_qty"] ?? null);
                echo "</label>
                  <input id=\"product-quantity\" type=\"text\" name=\"quantity\" value=\"";
                // line 494
                echo (((($context["journal3_product_quantity"] ?? null) > 0)) ? (($context["journal3_product_quantity"] ?? null)) : (($context["minimum"] ?? null)));
                echo "\" data-minimum=\"";
                echo ($context["minimum"] ?? null);
                echo "\" class=\"form-control\"/>
                  <input id=\"product-id\" type=\"hidden\" name=\"product_id\" value=\"";
                // line 495
                echo ($context["product_id"] ?? null);
                echo "\" />
                  <span>
                  <i class=\"fa fa-angle-up\"></i>
                  <i class=\"fa fa-angle-down\"></i>
                </span>
                </div>
                <a id=\"button-cart\" data-loading-text=\"<span class='btn-text'>";
                // line 501
                echo ($context["button_cart"] ?? null);
                echo "</span>\" class=\"btn btn-cart\" ";
                if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "CartDisplay")], "method") == "icon") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "CartTooltipStatus")], "method"))) {
                    echo " data-toggle=\"tooltip\" data-tooltip-class=\"pp-cart-tooltip\" data-placement=\"";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "CartTooltipPosition")], "method");
                    echo "\" title=\"";
                    echo ($context["button_cart"] ?? null);
                    echo "\" ";
                }
                echo "><span class=\"btn-text\">";
                echo ($context["button_cart"] ?? null);
                echo "</span></a>
                ";
            }
            // line 503
            echo "                ";
            if ((($context["product_extra_buttons"] ?? null) &&  !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method"))) {
                // line 504
                echo "                  <div class=\"extra-group\">
                    ";
                // line 505
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(($context["product_extra_buttons"] ?? null));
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
                foreach ($context['_seq'] as $context["id"] => $context["extra_button"]) {
                    // line 506
                    echo "                      <a class=\"btn btn-extra btn-extra-";
                    echo $context["id"];
                    echo " btn-";
                    echo $this->getAttribute($context["loop"], "index", []);
                    echo "-extra\" ";
                    if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (((($context["stylePrefix"] ?? null) . "Extra") . $this->getAttribute($context["loop"], "index", [])) . "ButtonDisplay")], "method") == "icon") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ExtraTooltipStatus")], "method"))) {
                        echo " data-toggle=\"tooltip\" data-tooltip-class=\"extra-tooltip pp-extra-tooltip\" data-placement=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "ExtraTooltipPosition")], "method");
                        echo "\" title=\"";
                        echo $this->getAttribute($context["extra_button"], "label", []);
                        echo "\" ";
                    }
                    echo " ";
                    if (($this->getAttribute($context["extra_button"], "action", []) == "quickbuy")) {
                        echo "data-quick-buy";
                    }
                    echo " ";
                    if ((($this->getAttribute($context["extra_button"], "action", []) == "link") && $this->getAttribute($this->getAttribute($context["extra_button"], "link", []), "href", []))) {
                        echo "href=\"";
                        echo $this->getAttribute($this->getAttribute($context["extra_button"], "link", []), "href", []);
                        echo "\" ";
                        echo $this->getAttribute(($context["j3"] ?? null), "linkAttrs", [0 => $this->getAttribute($context["extra_button"], "link", [])], "method");
                        echo " data-product_id=\"";
                        echo ($context["product_id"] ?? null);
                        echo "\"";
                    }
                    echo " data-loading-text=\"<span class='btn-text'>";
                    echo $this->getAttribute($context["extra_button"], "label", []);
                    echo "</span>\"><span class=\"btn-text\">";
                    echo $this->getAttribute($context["extra_button"], "label", []);
                    echo "</span></a>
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
                unset($context['_seq'], $context['_iterated'], $context['id'], $context['extra_button'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 508
                echo "                  </div>
                ";
            }
            // line 510
            echo "              </div>

              ";
            // line 512
            if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogWishlistStatus"], "method") || $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCompareStatus"], "method")) || $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "quickview"], "method"))) {
                // line 513
                echo "              <div class=\"wishlist-compare\">
                ";
                // line 514
                if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "options"], "method")) {
                    // line 515
                    echo "                  ";
                    if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogWishlistStatus"], "method")) {
                        // line 516
                        echo "                  <a class=\"btn btn-wishlist\" ";
                        if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "WishlistDisplay")], "method") == "icon") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "WishlistTooltipStatus")], "method"))) {
                            echo " data-toggle=\"tooltip\" data-tooltip-class=\"pp-wishlist-tooltip\" data-placement=\"";
                            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "WishlistTooltipPosition")], "method");
                            echo "\" title=\"";
                            echo ($context["button_wishlist"] ?? null);
                            echo "\" ";
                        }
                        echo " onclick=\"parent.wishlist.add(";
                        echo ($context["product_id"] ?? null);
                        echo ");\"><span class=\"btn-text\">";
                        echo ($context["button_wishlist"] ?? null);
                        echo "</span></a>
                  ";
                    }
                    // line 518
                    echo "
                  ";
                    // line 519
                    if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "catalogCompareStatus"], "method")) {
                        // line 520
                        echo "                  <a class=\"btn btn-compare\" ";
                        if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "CompareDisplay")], "method") == "icon") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "CompareTooltipStatus")], "method"))) {
                            echo " data-toggle=\"tooltip\" data-tooltip-class=\"pp-compare-tooltip\" data-placement=\"";
                            echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "CompareTooltipPosition")], "method");
                            echo "\" title=\"";
                            echo ($context["button_compare"] ?? null);
                            echo "\" ";
                        }
                        echo " onclick=\"parent.compare.add(";
                        echo ($context["product_id"] ?? null);
                        echo ");\"><span class=\"btn-text\">";
                        echo ($context["button_compare"] ?? null);
                        echo "</span></a>
                  ";
                    }
                    // line 522
                    echo "                ";
                }
                // line 523
                echo "                ";
                if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "quickview"], "method")) {
                    // line 524
                    echo "                  <a class=\"btn btn-more-details\" href=\"";
                    echo ($context["view_more_url"] ?? null);
                    echo "\" target=\"_top\" ";
                    if ((($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "MoreDetailsDisplay")], "method") == "icon") && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "MoreDetailsTooltipStatus")], "method"))) {
                        echo " data-toggle=\"tooltip\" data-tooltip-class=\"more-details-tooltip\" data-placement=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "MoreDetailsTooltipPosition")], "method");
                        echo "\" title=\"";
                        echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewExtraText"], "method");
                        echo "\" ";
                    }
                    echo "><span class=\"btn-text\">";
                    echo $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewExtraText"], "method");
                    echo "</span></a>
                ";
                }
                // line 526
                echo "              </div>
              ";
            }
            // line 528
            echo "            </div>
          </div>
          ";
        }
        // line 531
        echo "
          ";
        // line 532
        if ((($context["minimum"] ?? null) > 1)) {
            // line 533
            echo "            <div class=\"minimum alert alert-info\"><i class=\"fa fa-info-circle\"></i> ";
            echo ($context["text_minimum"] ?? null);
            echo "</div>
          ";
        }
        // line 535
        echo "
          ";
        // line 536
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "options"], "method")) {
            // line 537
            echo "            ";
            if ($this->getAttribute(($context["product_blocks"] ?? null), "details", [])) {
                // line 538
                echo "                ";
                echo twig_join_filter($this->getAttribute(($context["product_blocks"] ?? null), "details", []));
                echo "
            ";
            }
            // line 540
            echo "          ";
        }
        // line 541
        echo "          </div>
          ";
        // line 542
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "options"], "method")) {
            // line 543
            echo "          ";
            if ($this->getAttribute(($context["product_blocks"] ?? null), "bottom", [])) {
                // line 544
                echo "          <div class=\"product-blocks blocks-bottom\">
            ";
                // line 545
                echo twig_join_filter($this->getAttribute(($context["product_blocks"] ?? null), "bottom", []));
                echo "
          </div>
          ";
            }
            // line 548
            echo "          ";
        }
        // line 549
        echo "          ";
        if (((($context["tags"] ?? null) &&  !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")) && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "TagsPosition")], "method") == "details"))) {
            // line 550
            echo "            <div class=\"tags\">
              <span class=\"tags-title\">";
            // line 551
            echo ($context["text_tags"] ?? null);
            echo "</span>
              ";
            // line 552
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["tags"] ?? null));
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
            foreach ($context['_seq'] as $context["_key"] => $context["tag"]) {
                // line 553
                echo "                <a href=\"";
                echo $this->getAttribute($context["tag"], "href", []);
                echo "\">";
                echo $this->getAttribute($context["tag"], "tag", []);
                echo "</a>
                ";
                // line 554
                if ( !$this->getAttribute($context["loop"], "last", [])) {
                    echo "<b>,</b>";
                }
                // line 555
                echo "              ";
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
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['tag'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 556
            echo "            </div>
          ";
        }
        // line 558
        echo "        </div>
      </div>
      ";
        // line 560
        if ((((($context["description"] ?? null) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "quickview"], "method")) && $this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewDescription"], "method")) && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewDescriptionPosition"], "method") == "default"))) {
            // line 561
            echo "        <div class=\"description ";
            echo ($context["quickviewExpand"] ?? null);
            echo "\">
          <div class=\"expand-block\">
            <div class=\"expand-content\">
              ";
            // line 564
            echo ($context["description"] ?? null);
            echo "
            </div>
            ";
            // line 566
            if ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => "quickviewExpandButton"], "method")) {
                // line 567
                echo "              <div class=\"block-expand-overlay\"><a class=\"block-expand btn\"></a></div>
            ";
            }
            // line 569
            echo "          </div>
        </div>
      ";
        }
        // line 572
        echo "      ";
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [0 => "options"], "method")) {
            // line 573
            echo "        ";
            if ($this->getAttribute(($context["product_blocks"] ?? null), "default", [])) {
                // line 574
                echo "        <div class=\"product-blocks blocks-default\">
          ";
                // line 575
                echo twig_join_filter($this->getAttribute(($context["product_blocks"] ?? null), "default", []));
                echo "
        </div>
        ";
            }
            // line 578
            echo "      ";
        }
        // line 579
        echo "      ";
        if (((($context["tags"] ?? null) &&  !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")) && ($this->getAttribute($this->getAttribute(($context["j3"] ?? null), "settings", []), "get", [0 => (($context["stylePrefix"] ?? null) . "TagsPosition")], "method") == "default"))) {
            // line 580
            echo "        <div class=\"tags\">
          <span class=\"tags-title\">";
            // line 581
            echo ($context["text_tags"] ?? null);
            echo "</span>
          ";
            // line 582
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["tags"] ?? null));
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
            foreach ($context['_seq'] as $context["_key"] => $context["tag"]) {
                // line 583
                echo "            <a href=\"";
                echo $this->getAttribute($context["tag"], "href", []);
                echo "\">";
                echo $this->getAttribute($context["tag"], "tag", []);
                echo "</a>
            ";
                // line 584
                if ( !$this->getAttribute($context["loop"], "last", [])) {
                    echo "<b>,</b>";
                }
                // line 585
                echo "          ";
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
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['tag'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 586
            echo "        </div>
      ";
        }
        // line 588
        echo "      ";
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")) {
            // line 589
            echo "      ";
            echo ($context["content_bottom"] ?? null);
            echo "</div>
    ";
            // line 590
            echo ($context["column_right"] ?? null);
            echo "</div>
</div>
";
        }
        // line 593
        echo "<script type=\"text/javascript\"><!--
\$('select[name=\\'recurring_id\\'], input[name=\"quantity\"]').change(function(){
\t\$.ajax({
\t\turl: 'index.php?route=product/product/getRecurringDescription',
\t\ttype: 'post',
\t\tdata: \$('input[name=\\'product_id\\'], input[name=\\'quantity\\'], select[name=\\'recurring_id\\']'),
\t\tdataType: 'json',
\t\tbeforeSend: function() {
\t\t\t\$('#recurring-description').html('');
\t\t},
\t\tsuccess: function(json) {
\t\t\t\$('.alert-dismissible, .text-danger').remove();

\t\t\tif (json['success']) {
\t\t\t\t\$('#recurring-description').html(json['success']);
\t\t\t}
\t\t}
\t});
});
//--></script>
<script type=\"text/javascript\"><!--
\$('#button-cart, [data-quick-buy]').on('click', function () {
  var \$btn = \$(this);
  \$.ajax({
    url: 'index.php?route=checkout/cart/add',
    type: 'post',
    data: \$(
      '#product .button-group-page input[type=\\'text\\'], #product .button-group-page input[type=\\'hidden\\'], #product .button-group-page input[type=\\'radio\\']:checked, #product .button-group-page input[type=\\'checkbox\\']:checked, #product .button-group-page select, #product .button-group-page textarea, ' +
      '#product .product-options input[type=\\'text\\'], #product .product-options input[type=\\'hidden\\'], #product .product-options input[type=\\'radio\\']:checked, #product .product-options input[type=\\'checkbox\\']:checked, #product .product-options select, #product .product-options textarea, ' +
      '#product select[name=\"recurring_id\"]'
    ),
    dataType: 'json',
    beforeSend: function () {
      \$('#button-cart').button('loading');
    },
    complete: function () {
      \$('#button-cart').button('reset');
    },
    success: function (json) {
      \$('.alert-dismissible, .text-danger').remove();
      \$('.form-group').removeClass('has-error');

      if (json['error']) {
        if (json['error']['option']) {
          for (i in json['error']['option']) {
            var element = \$('#input-option' + i.replace('_', '-'));

            if (element.parent().hasClass('input-group')) {
              element.parent().after('<div class=\"text-danger\">' + json['error']['option'][i] + '</div>');
            } else {
              element.after('<div class=\"text-danger\">' + json['error']['option'][i] + '</div>');
            }
          }
        }

        if (json['error']['recurring']) {
          \$('select[name=\\'recurring_id\\']').after('<div class=\"text-danger\">' + json['error']['recurring'] + '</div>');
        }

        // Highlight any found errors
        \$('.text-danger').parent().addClass('has-error');

        try {
          \$('html, body').animate({ scrollTop: \$('.form-group.has-error').offset().top - 50 }, 'slow');
        } catch (e) {
        }
      }

      if (json['success']) {
        if (\$('html').hasClass('popup-options')) {
          parent.\$(\".popup-options .popup-close\").trigger('click');
        }

        if (json['notification']) {
          parent.show_notification(json['notification']);
        } else {
          parent.\$('#content').parent().before('<div class=\"alert alert-success alert-dismissible\"><i class=\"fa fa-check-circle\"></i> ' + json['success'] + ' <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button></div>');
        }

        parent.\$('#cart-total').html(json['total']);
        parent.\$('#cart-items,.cart-badge').html(json['items_count']);

        if (json['items_count']) {
          parent.\$('#cart-items,.cart-badge').removeClass('count-zero');
        } else {
          parent.\$('#cart-items,.cart-badge').addClass('count-zero');
        }

        if (Journal['scrollToTop']) {
          parent.\$('html, body').animate({ scrollTop: 0 }, 'slow');
        }

        parent.\$('.cart-content ul').load('index.php?route=common/cart/info ul li');

        if (window.location.href.indexOf('quick_buy=true') !== -1) {
          parent.location.href = Journal['checkoutUrl'];
        }

        if (\$btn.data('quick-buy') !== undefined) {
          location = Journal['checkoutUrl'];
        }

        if (parent.window['_QuickCheckout']) {
          parent.window['_QuickCheckout'].save();
        }

        if (json['redirect']) {
          parent.location.href = json['redirect'];
        }
      }
    },
    error: function (xhr, ajaxOptions, thrownError) {
      alert(thrownError + '\\r\\n' + xhr.statusText + '\\r\\n' + xhr.responseText);
    }
  });
});
//--></script>
<script type=\"text/javascript\"><!--
\$('.date').datetimepicker({
\tlanguage: '";
        // line 712
        echo ($context["datepicker"] ?? null);
        echo "',
\tpickTime: false
});

\$('.datetime').datetimepicker({
\tlanguage: '";
        // line 717
        echo ($context["datepicker"] ?? null);
        echo "',
\tpickDate: true,
\tpickTime: true
});

\$('.time').datetimepicker({
\tlanguage: '";
        // line 723
        echo ($context["datepicker"] ?? null);
        echo "',
\tpickDate: false
});

\$('button[id^=\\'button-upload\\']').on('click', function() {
\tvar node = this;

\t\$('#form-upload').remove();

\t\$('body').prepend('<form enctype=\"multipart/form-data\" id=\"form-upload\" style=\"display: none;\"><input type=\"file\" name=\"file\" /></form>');

\t\$('#form-upload input[name=\\'file\\']').trigger('click');

\tif (typeof timer != 'undefined') {
    \tclearInterval(timer);
\t}

\ttimer = setInterval(function() {
\t\tif (\$('#form-upload input[name=\\'file\\']').val() != '') {
\t\t\tclearInterval(timer);

\t\t\t\$.ajax({
\t\t\t\turl: 'index.php?route=tool/upload',
\t\t\t\ttype: 'post',
\t\t\t\tdataType: 'json',
\t\t\t\tdata: new FormData(\$('#form-upload')[0]),
\t\t\t\tcache: false,
\t\t\t\tcontentType: false,
\t\t\t\tprocessData: false,
\t\t\t\tbeforeSend: function() {
\t\t\t\t\t\$(node).button('loading');
\t\t\t\t},
\t\t\t\tcomplete: function() {
\t\t\t\t\t\$(node).button('reset');
\t\t\t\t},
\t\t\t\tsuccess: function(json) {
\t\t\t\t\t\$('.text-danger').remove();

\t\t\t\t\tif (json['error']) {
\t\t\t\t\t\t\$(node).parent().find('input').after('<div class=\"text-danger\">' + json['error'] + '</div>');
\t\t\t\t\t}

\t\t\t\t\tif (json['success']) {
\t\t\t\t\t\talert(json['success']);

\t\t\t\t\t\t\$(node).parent().find('input').val(json['code']);
\t\t\t\t\t}
\t\t\t\t},
\t\t\t\terror: function(xhr, ajaxOptions, thrownError) {
\t\t\t\t\talert(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
\t\t\t\t}
\t\t\t});
\t\t}
\t}, 500);
});
//--></script>
<script type=\"text/javascript\"><!--
\$(function () {
  \$('#review').delegate('.pagination a', 'click', function(e) {
    e.preventDefault();

    \$('#review').fadeOut('slow');

    \$('#review').load(this.href);

    \$('#review').fadeIn('slow');
  });

  \$('#review').load('index.php?route=product/product/review&product_id=";
        // line 791
        echo ($context["product_id"] ?? null);
        echo "');

  \$('#button-review').on('click', function() {
    \$.ajax({
      url: 'index.php?route=product/product/write&product_id=";
        // line 795
        echo ($context["product_id"] ?? null);
        echo "',
      type: 'post',
      dataType: 'json',
      data: \$(\"#form-review\").serialize(),
      beforeSend: function() {
        \$('#button-review').button('loading');
      },
      complete: function() {
        \$('#button-review').button('reset');
      },
      success: function(json) {
        \$('.alert-dismissible').remove();

        if (json['error']) {
          \$('#review').after('<div class=\"alert alert-danger alert-dismissible\"><i class=\"fa fa-exclamation-circle\"></i> ' + json['error'] + '</div>');
        }

        if (json['success']) {
          \$('#review').after('<div class=\"alert alert-success alert-dismissible\"><i class=\"fa fa-check-circle\"></i> ' + json['success'] + '</div>');

          \$('input[name=\\'name\\']').val('');
          \$('textarea[name=\\'text\\']').val('');
          \$('input[name=\\'rating\\']:checked').prop('checked', false);
        }
      }
    });
  });
});

\$(document).ready(function() {
\t\$('.thumbnails').magnificPopup({
\t\ttype:'image',
\t\tdelegate: 'a',
\t\tgallery: {
\t\t\tenabled: true
\t\t}
\t});
});

\$(document).ready(function () {
  \$('.review-links a').on('click', function () {
    var \$review = \$('#review');
    if (\$review.length) {
      \$('a[href=\"#' + \$review.closest('.module-item').attr('id') + '\"]').trigger('click');
      \$('a[href=\"#' + \$review.closest('.tab-pane').attr('id') + '\"]').trigger('click');
      \$('a[href=\"#' + \$review.closest('.panel-collapse').attr('id') + '\"]').trigger('click');
      \$review.closest('.expand-block').find('.block-expand.btn').trigger('click');

      \$([document.documentElement, document.body]).animate({
        scrollTop: \$review.offset().top - 100
      }, 200);
    }
  });
});
//--></script>
";
        // line 850
        if ( !$this->getAttribute($this->getAttribute(($context["j3"] ?? null), "document", []), "isPopup", [], "method")) {
            // line 851
            echo $this->getAttribute(($context["j3"] ?? null), "loadController", [0 => "journal3/seo/rich_snippets", 1 => ($context["breadcrumbs"] ?? null)], "method");
            echo "
";
        }
        // line 853
        echo ($context["footer"] ?? null);
        echo "
";
    }

    public function getTemplateName()
    {
        return "journal3/template/product/product.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  2461 => 853,  2456 => 851,  2454 => 850,  2396 => 795,  2389 => 791,  2318 => 723,  2309 => 717,  2301 => 712,  2180 => 593,  2174 => 590,  2169 => 589,  2166 => 588,  2162 => 586,  2148 => 585,  2144 => 584,  2137 => 583,  2120 => 582,  2116 => 581,  2113 => 580,  2110 => 579,  2107 => 578,  2101 => 575,  2098 => 574,  2095 => 573,  2092 => 572,  2087 => 569,  2083 => 567,  2081 => 566,  2076 => 564,  2069 => 561,  2067 => 560,  2063 => 558,  2059 => 556,  2045 => 555,  2041 => 554,  2034 => 553,  2017 => 552,  2013 => 551,  2010 => 550,  2007 => 549,  2004 => 548,  1998 => 545,  1995 => 544,  1992 => 543,  1990 => 542,  1987 => 541,  1984 => 540,  1978 => 538,  1975 => 537,  1973 => 536,  1970 => 535,  1964 => 533,  1962 => 532,  1959 => 531,  1954 => 528,  1950 => 526,  1934 => 524,  1931 => 523,  1928 => 522,  1912 => 520,  1910 => 519,  1907 => 518,  1891 => 516,  1888 => 515,  1886 => 514,  1883 => 513,  1881 => 512,  1877 => 510,  1873 => 508,  1828 => 506,  1811 => 505,  1808 => 504,  1805 => 503,  1790 => 501,  1781 => 495,  1775 => 494,  1771 => 493,  1768 => 492,  1766 => 491,  1761 => 488,  1759 => 487,  1756 => 486,  1750 => 482,  1739 => 480,  1735 => 479,  1731 => 478,  1724 => 475,  1722 => 474,  1719 => 473,  1715 => 471,  1709 => 470,  1696 => 464,  1689 => 462,  1680 => 461,  1677 => 460,  1664 => 454,  1657 => 452,  1648 => 451,  1645 => 450,  1632 => 444,  1625 => 442,  1616 => 441,  1613 => 440,  1605 => 437,  1597 => 436,  1593 => 435,  1584 => 434,  1581 => 433,  1569 => 430,  1563 => 429,  1554 => 428,  1551 => 427,  1539 => 424,  1533 => 423,  1524 => 422,  1521 => 421,  1516 => 418,  1507 => 415,  1500 => 413,  1498 => 412,  1494 => 411,  1491 => 410,  1460 => 409,  1454 => 408,  1450 => 406,  1444 => 405,  1440 => 404,  1427 => 403,  1424 => 402,  1419 => 399,  1410 => 396,  1403 => 393,  1400 => 392,  1398 => 391,  1394 => 390,  1391 => 389,  1360 => 388,  1354 => 387,  1350 => 385,  1344 => 384,  1340 => 383,  1327 => 382,  1324 => 381,  1319 => 378,  1312 => 376,  1305 => 375,  1303 => 374,  1296 => 373,  1292 => 372,  1288 => 371,  1282 => 370,  1276 => 369,  1263 => 368,  1260 => 367,  1256 => 366,  1252 => 365,  1249 => 364,  1247 => 363,  1244 => 362,  1240 => 360,  1236 => 358,  1232 => 356,  1226 => 354,  1223 => 353,  1217 => 351,  1215 => 350,  1212 => 349,  1209 => 348,  1201 => 344,  1181 => 342,  1179 => 341,  1175 => 340,  1172 => 339,  1170 => 338,  1167 => 337,  1159 => 335,  1156 => 334,  1148 => 332,  1145 => 331,  1137 => 329,  1134 => 328,  1126 => 326,  1123 => 325,  1115 => 323,  1112 => 322,  1104 => 320,  1101 => 319,  1093 => 317,  1090 => 316,  1078 => 314,  1075 => 313,  1067 => 311,  1064 => 310,  1056 => 308,  1053 => 307,  1045 => 305,  1042 => 304,  1032 => 302,  1029 => 301,  1015 => 299,  1013 => 298,  1009 => 296,  1007 => 295,  1004 => 294,  1000 => 292,  989 => 290,  985 => 289,  982 => 288,  980 => 287,  977 => 286,  969 => 284,  966 => 283,  958 => 281,  956 => 280,  953 => 279,  948 => 277,  943 => 276,  937 => 274,  935 => 273,  930 => 270,  928 => 269,  925 => 268,  918 => 264,  914 => 263,  910 => 262,  906 => 261,  901 => 260,  895 => 258,  893 => 257,  890 => 256,  888 => 255,  885 => 254,  878 => 250,  874 => 249,  870 => 248,  866 => 246,  860 => 245,  853 => 240,  848 => 237,  845 => 236,  841 => 235,  837 => 233,  835 => 232,  832 => 231,  828 => 229,  824 => 227,  818 => 225,  815 => 224,  809 => 222,  807 => 221,  804 => 220,  801 => 219,  793 => 215,  773 => 213,  771 => 212,  767 => 211,  764 => 210,  762 => 209,  759 => 208,  751 => 206,  748 => 205,  740 => 203,  737 => 202,  729 => 200,  726 => 199,  718 => 197,  715 => 196,  707 => 194,  704 => 193,  696 => 191,  693 => 190,  685 => 188,  682 => 187,  670 => 185,  667 => 184,  659 => 182,  656 => 181,  648 => 179,  645 => 178,  637 => 176,  634 => 175,  624 => 173,  621 => 172,  607 => 170,  605 => 169,  601 => 167,  599 => 166,  596 => 165,  591 => 162,  587 => 160,  585 => 159,  580 => 157,  573 => 154,  571 => 153,  568 => 152,  565 => 151,  559 => 148,  556 => 147,  554 => 146,  549 => 145,  547 => 144,  543 => 142,  539 => 140,  535 => 138,  521 => 137,  517 => 136,  510 => 135,  493 => 134,  489 => 133,  486 => 132,  483 => 131,  478 => 128,  474 => 126,  472 => 125,  467 => 123,  460 => 120,  457 => 119,  454 => 118,  448 => 115,  445 => 114,  442 => 113,  439 => 112,  431 => 110,  429 => 109,  426 => 108,  423 => 107,  419 => 105,  394 => 102,  389 => 101,  372 => 100,  369 => 99,  358 => 90,  321 => 87,  316 => 86,  299 => 85,  292 => 83,  281 => 82,  278 => 81,  276 => 80,  273 => 79,  269 => 77,  256 => 75,  252 => 74,  249 => 73,  247 => 72,  236 => 63,  197 => 60,  188 => 59,  185 => 58,  167 => 57,  165 => 56,  158 => 54,  148 => 53,  142 => 52,  139 => 51,  137 => 50,  132 => 49,  130 => 48,  129 => 47,  128 => 46,  127 => 45,  126 => 44,  124 => 43,  121 => 42,  115 => 40,  112 => 39,  110 => 38,  105 => 37,  100 => 35,  96 => 34,  91 => 32,  85 => 30,  83 => 29,  80 => 28,  69 => 26,  65 => 25,  62 => 24,  60 => 23,  56 => 22,  53 => 20,  51 => 19,  49 => 18,  47 => 16,  46 => 15,  45 => 14,  44 => 12,  43 => 11,  42 => 10,  40 => 8,  39 => 7,  38 => 5,  36 => 4,  34 => 3,  32 => 2,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/product/product.twig", "");
    }
}
