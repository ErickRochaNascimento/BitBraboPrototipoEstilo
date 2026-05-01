<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* partials/scoreboard.html.twig */
class __TwigTemplate_fc4947e515f14bd74b0214460e02da34 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "partials/scoreboard.html.twig"));

        // line 1
        if ((($tmp =  !array_key_exists("static", $context)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 2
            yield "    ";
            $context["static"] = false;
        }
        // line 4
        yield "
";
        // line 5
        if ((((array_key_exists("ajax", $context) && ($context["ajax"] ?? null)) &&  !($context["static"] ?? null)) && ($context["public"] ?? null))) {
            // line 6
            yield "    <div class=\"d-none\">
        ";
            // line 7
            yield from $this->load("partials/scoreboard_progress_bar.html.twig", 7)->unwrap()->yield(CoreExtension::merge($context, ["contest" => ($context["current_contest"] ?? null)]));
            // line 8
            yield "    </div>
";
        }
        // line 10
        yield "
";
        // line 11
        if ((null === ($context["current_contest"] ?? null))) {
            // line 12
            yield "    <p class=\"nodata\">No active contest</p>
";
        } else {
            // line 14
            yield "    ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["current_contest"] ?? null), "warningMessage", [], "any", false, false, false, 14)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 15
                yield "        <div class=\"alert alert-danger\" role=\"alert\">
            ";
                // line 16
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["current_contest"] ?? null), "warningMessage", [], "any", false, false, false, 16), "html", null, true);
                yield "
        </div>
    ";
            }
            // line 19
            yield "
    <div class=\"card\" ";
            // line 20
            if (array_key_exists("refreshstop", $context)) {
                yield "data-ajax-refresh-stop=\"1\"";
            }
            yield ">
        <div class=\"card-header\" style=\"font-family: Roboto, sans-serif;\">
            <div class=\"row\">
                <div class=\"col-md-6 col-12\">
                    <span style=\"font-weight: bold;\">";
            // line 24
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["current_contest"] ?? null), "name", [], "any", false, false, false, 24), "html", null, true);
            yield "</span>
                </div>
                <div class=\"col-md-6 col-12 text-md-end text-start\">
                    <span id=\"contesttimer\">
                    ";
            // line 28
            if ((null === ($context["scoreboard"] ?? null))) {
                // line 29
                yield "                        ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printContestStart(($context["current_contest"] ?? null)), "html", null, true);
                yield "
                    ";
            } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 30
($context["scoreboard"] ?? null), "freezeData", [], "any", false, false, false, 30), "showFinal", [($context["jury"] ?? null)], "method", false, false, false, 30)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 31
                yield "                        ";
                if (Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["current_contest"] ?? null), "finalizetime", [], "any", false, false, false, 31))) {
                    // line 32
                    yield "                            preliminary results - not final
                        ";
                } else {
                    // line 34
                    yield "                            final standings
                        ";
                }
                // line 36
                yield "                    ";
            } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "freezeData", [], "any", false, false, false, 36), "stopped", [], "any", false, false, false, 36)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 37
                yield "                        contest over, waiting for results
                    ";
            } elseif ((($tmp =             // line 38
($context["static"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 39
                yield "                        ";
                $context["now"] = $this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "U");
                // line 40
                yield "                        ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printelapsedminutes(CoreExtension::getAttribute($this->env, $this->source, ($context["current_contest"] ?? null), "starttime", [], "any", false, false, false, 40), ($context["now"] ?? null)), "html", null, true);
                yield "
                    ";
            } else {
                // line 42
                yield "                        ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["current_contest"] ?? null), "freezeData", [], "any", false, false, false, 42), "started", [], "any", false, false, false, 42)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 43
                    yield "                            started:
                        ";
                } else {
                    // line 45
                    yield "                            starts:
                        ";
                }
                // line 47
                yield "                        ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printtime(CoreExtension::getAttribute($this->env, $this->source, ($context["current_contest"] ?? null), "starttime", [], "any", false, false, false, 47)), "html", null, true);
                yield " - ends: ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printtime(CoreExtension::getAttribute($this->env, $this->source, ($context["current_contest"] ?? null), "endtime", [], "any", false, false, false, 47)), "html", null, true);
                yield "
                    ";
            }
            // line 49
            yield "                </span>
                </div>
            </div>
        </div>

        ";
            // line 54
            if ((($tmp = ($context["static"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 55
                yield "            ";
                yield from $this->load("partials/scoreboard_progress_bar.html.twig", 55)->unwrap()->yield(CoreExtension::merge($context, ["contest" => ($context["current_contest"] ?? null)]));
                // line 56
                yield "        ";
            }
            // line 57
            yield "    </div> ";
            // line 58
            yield "
    ";
            // line 59
            if (((null === ($context["scoreboard"] ?? null)) &&  !($context["jury"] ?? null))) {
                // line 60
                yield "        ";
                // line 61
                yield "        ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["groupedAffiliations"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["affiliationGroupRow"]) {
                    // line 62
                    yield "            <div class=\"row\">
                ";
                    // line 63
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable($context["affiliationGroupRow"]);
                    foreach ($context['_seq'] as $context["category"] => $context["affiliations"]) {
                        // line 64
                        yield "                    <div class=\"col-lg-4 col-sm-6 col-12 mt-4\">
                        <div class=\"card\" style=\"font-family: Roboto, sans-serif;\">
                            <div class=\"card-header\">";
                        // line 66
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["category"], "html", null, true);
                        yield "</div>
                            <div class=\"card-body\">
                                <ul class=\"list-group list-group-flush\">
                                    ";
                        // line 69
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable($context["affiliations"]);
                        foreach ($context['_seq'] as $context["_key"] => $context["affiliation"]) {
                            // line 70
                            yield "                                        ";
                            if (( !CoreExtension::getAttribute($this->env, $this->source, $context["affiliation"], "color", [], "any", true, true, false, 70) || (null === CoreExtension::getAttribute($this->env, $this->source, $context["affiliation"], "color", [], "any", false, false, false, 70)))) {
                                // line 71
                                yield "                                            ";
                                $context["color"] = "#FFFFFF";
                                // line 72
                                yield "                                            ";
                                $context["colorClass"] = "_FFFFFF";
                                // line 73
                                yield "                                        ";
                            } else {
                                // line 74
                                yield "                                            ";
                                $context["colorClass"] = Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["affiliation"], "color", [], "any", false, false, false, 74), ["#" => "_"]);
                                // line 75
                                yield "                                        ";
                            }
                            // line 76
                            yield "                                        <li class=\"list-group-item cl";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["colorClass"] ?? null), "html", null, true);
                            yield "\">
                                            ";
                            // line 77
                            if ((($context["showFlags"] ?? null) && CoreExtension::getAttribute($this->env, $this->source, $context["affiliation"], "country", [], "any", true, true, false, 77))) {
                                // line 78
                                yield "                                                ";
                                yield $this->extensions['App\Twig\TwigExtension']->countryFlag(CoreExtension::getAttribute($this->env, $this->source, $context["affiliation"], "country", [], "any", false, false, false, 78));
                                yield "
                                            ";
                            }
                            // line 80
                            yield "                                            ";
                            $context["affiliationLogo"] = $this->env->getFilter('assetPath')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["affiliation"], "id", [], "any", false, false, false, 80), "affiliation");
                            // line 81
                            yield "                                            ";
                            if ((($tmp = ($context["affiliationLogo"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                // line 82
                                yield "                                                <img loading=\"lazy\" class=\"affiliation-logo\"
                                                     src=\"";
                                // line 83
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(($context["affiliationLogo"] ?? null)), "html", null, true);
                                yield "\" alt=\"";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["affiliation"], "name", [], "any", false, false, false, 83), "html", null, true);
                                yield "\"
                                                     title=\"";
                                // line 84
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["affiliation"], "name", [], "any", false, false, false, 84), "html", null, true);
                                yield "\">
                                            ";
                            }
                            // line 86
                            yield "                                            ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["affiliation"], "name", [], "any", false, false, false, 86), "html", null, true);
                            yield "
                                        </li>
                                    ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['affiliation'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 89
                        yield "                                </ul>
                            </div>
                        </div>
                    </div>
                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['category'], $context['affiliations'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 94
                    yield "                ";
                    if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), $context["affiliationGroupRow"]) < 3)) {
                        // line 95
                        yield "                    ";
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(range((Twig\Extension\CoreExtension::length($this->env->getCharset(), $context["affiliationGroupRow"]) + 1), 3));
                        foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                            // line 96
                            yield "                        <div class=\"col\">
                            <div class=\"card\" style=\"border: none;\"></div>
                        </div>
                    ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 100
                        yield "                ";
                    }
                    // line 101
                    yield "            </div>
        ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['affiliationGroupRow'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 103
                yield "    ";
            } else {
                // line 104
                yield "
        ";
                // line 105
                if ((array_key_exists("show_balloon_public_message", $context) && ($context["show_balloon_public_message"] ?? null))) {
                    // line 106
                    yield "            <div class=\"alert alert-warning\" role=\"alert\" style=\"font-size: 80%;\">
                You are seeing the public scoreboard, since you are a balloon runner.
            </div>
        ";
                }
                // line 110
                yield "
        ";
                // line 111
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "freezeData", [], "any", false, false, false, 111), "showFrozen", [], "any", false, false, false, 111)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 112
                    yield "            <div class=\"alert alert-warning\" role=\"alert\" style=\"font-size: 80%;\">
                ";
                    // line 113
                    if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 114
                        yield "                    <a href=\"";
                        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("public_index");
                        yield "\">The public scoreboard</a>
                    was frozen with ";
                        // line 115
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["current_contest"] ?? null), "minutesRemaining", [], "any", false, false, false, 115), "html", null, true);
                        yield " minutes remaining.
                    ";
                        // line 116
                        if ((($tmp = ($context["showPending"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield "Submissions after the freeze are indicated with a blue corner.";
                        }
                        // line 117
                        yield "                ";
                    } else {
                        // line 118
                        yield "                    The scoreboard was frozen with ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["current_contest"] ?? null), "minutesRemaining", [], "any", false, false, false, 118), "html", null, true);
                        yield " minutes remaining - solutions
                    submitted in the last ";
                        // line 119
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["current_contest"] ?? null), "minutesRemaining", [], "any", false, false, false, 119), "html", null, true);
                        yield " minutes of the contest ";
                        if ((($tmp = ($context["showPending"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield "are still shown as pending";
                        } else {
                            yield "are not shown";
                        }
                        yield ".
                ";
                    }
                    // line 121
                    yield "            </div>
        ";
                }
                // line 123
                yield "
        ";
                // line 124
                if (( !($context["static"] ?? null) && (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source,                 // line 125
($context["filterValues"] ?? null), "affiliations", [], "any", false, false, false, 125)) > 1) || (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source,                 // line 126
($context["filterValues"] ?? null), "countries", [], "any", false, false, false, 126)) > 1)) || (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source,                 // line 127
($context["filterValues"] ?? null), "categories", [], "any", false, false, false, 127)) > 1)))) {
                    // line 128
                    yield "        <div class=\"dropdown\">
            <button class=\"btn btn-outline-secondary btn-sm m-2 dropdown-toggle\" data-bs-toggle=\"dropdown\"
                aria-haspopup=\"true\" aria-expanded=\"false\" id=\"filter-toggle\">
                <i class=\"fas fa-filter\"></i>
                ";
                    // line 132
                    if (Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["scoreFilter"] ?? null), "filteredOn", [], "any", false, false, false, 132))) {
                        // line 133
                        yield "                    Filter
                ";
                    } else {
                        // line 135
                        yield "                    Filtered (";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["scoreFilter"] ?? null), "filteredOn", [], "any", false, false, false, 135), "html", null, true);
                        yield ")
                ";
                    }
                    // line 137
                    yield "            </button>

            <div class=\"dropdown-menu\" aria-labelledby=\"filter-toggle\">
                <form method=\"get\">
                    <div class=\"filterbox\">
                        <div class=\"row mb-3\">
                        ";
                    // line 143
                    if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["filterValues"] ?? null), "affiliations", [], "any", false, false, false, 143)) > 1)) {
                        // line 144
                        yield "                            <div class=\"col\">
                            <label for=\"scoreboard-filter-affil\">Affiliations</label>
                            <select id=\"scoreboard-filter-affil\" class=\"form-control me-2\" multiple size=\"8\" name=\"affiliations[]\">
                                ";
                        // line 147
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["filterValues"] ?? null), "affiliations", [], "any", false, false, false, 147));
                        foreach ($context['_seq'] as $context["affiliationId"] => $context["affiliation"]) {
                            // line 148
                            yield "                                    <option ";
                            if (CoreExtension::inFilter($context["affiliationId"], CoreExtension::getAttribute($this->env, $this->source, ($context["scoreFilter"] ?? null), "affiliations", [], "any", false, false, false, 148))) {
                                yield "selected";
                            }
                            // line 149
                            yield "                                            value=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["affiliationId"], "html", null, true);
                            yield "\">";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["affiliation"], "html", null, true);
                            yield "</option>
                                ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['affiliationId'], $context['affiliation'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 151
                        yield "                            </select>
                            </div>
                        ";
                    }
                    // line 154
                    yield "                        ";
                    if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["filterValues"] ?? null), "countries", [], "any", false, false, false, 154)) > 1)) {
                        // line 155
                        yield "                            <div class=\"col\">
                            <label for=\"scoreboard-filter-country\">Countries</label>
                            <select id=\"scoreboard-filter-country\" class=\"form-control me-2\" multiple size=\"8\" name=\"countries[]\">
                                ";
                        // line 158
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["filterValues"] ?? null), "countries", [], "any", false, false, false, 158));
                        foreach ($context['_seq'] as $context["_key"] => $context["country"]) {
                            // line 159
                            yield "                                    ";
                            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty($context["country"])) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                // line 160
                                yield "                                        <option ";
                                if (CoreExtension::inFilter($context["country"], CoreExtension::getAttribute($this->env, $this->source, ($context["scoreFilter"] ?? null), "countries", [], "any", false, false, false, 160))) {
                                    yield "selected";
                                }
                                // line 161
                                yield "                                                value=\"";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["country"], "html", null, true);
                                yield "\">";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v0 = ($context["alpha3_countries"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[$context["country"]] ?? null) : null), "html", null, true);
                                yield "</option>
                                    ";
                            }
                            // line 163
                            yield "                                ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['country'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 164
                        yield "                            </select>
                            </div>
                        ";
                    }
                    // line 167
                    yield "                        ";
                    if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["filterValues"] ?? null), "categories", [], "any", false, false, false, 167)) > 1)) {
                        // line 168
                        yield "                            <div class=\"col\">
                            <label for=\"scoreboard-filter-category\">Categories</label>
                            <select id=\"scoreboard-filter-category\" class=\"form-control me-2\" multiple size=\"8\" name=\"categories[]\">
                                ";
                        // line 171
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["filterValues"] ?? null), "categories", [], "any", false, false, false, 171));
                        foreach ($context['_seq'] as $context["categoryId"] => $context["category"]) {
                            // line 172
                            yield "                                    <option ";
                            if (CoreExtension::inFilter($context["categoryId"], CoreExtension::getAttribute($this->env, $this->source, ($context["scoreFilter"] ?? null), "categories", [], "any", false, false, false, 172))) {
                                yield "selected";
                            }
                            // line 173
                            yield "                                            value=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["categoryId"], "html", null, true);
                            yield "\">";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["category"], "html", null, true);
                            yield "</option>
                                ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['categoryId'], $context['category'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 175
                        yield "                            </select>
                            </div>
                        ";
                    }
                    // line 178
                    yield "                        </div>
                        <input type=\"submit\" class=\"btn btn-primary btn-sm align-top\" name=\"filter\" value=\"filter\"/>
                        <input type=\"submit\" class=\"btn btn-secondary btn-sm align-top\" name=\"clear\" value=\"clear\"/>
                    </div>
                </form>
            </div>
        </div>
        ";
                } else {
                    // line 185
                    yield " ";
                    // line 186
                    yield "            <br/>
        ";
                }
                // line 187
                yield " ";
                // line 188
                yield "
        ";
                // line 189
                yield from $this->load("partials/scoreboard_table.html.twig", 189)->unwrap()->yield(CoreExtension::merge($context, ["displayRank" => true, "showLegends" => true]));
                // line 190
                yield "
    ";
            }
            // line 191
            yield " ";
            // line 192
            yield "
    <p id=\"lastmod\">
        Last Update: ";
            // line 194
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printtime(null, "D d M Y H:i:s T"), "html", null, true);
            yield "<br/>
        using <a href=\"https://www.domjudge.org/\" target=\"_top\">DOMjudge</a>
    </p>
";
        }
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "partials/scoreboard.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  540 => 194,  536 => 192,  534 => 191,  530 => 190,  528 => 189,  525 => 188,  523 => 187,  519 => 186,  517 => 185,  507 => 178,  502 => 175,  491 => 173,  486 => 172,  482 => 171,  477 => 168,  474 => 167,  469 => 164,  463 => 163,  455 => 161,  450 => 160,  447 => 159,  443 => 158,  438 => 155,  435 => 154,  430 => 151,  419 => 149,  414 => 148,  410 => 147,  405 => 144,  403 => 143,  395 => 137,  389 => 135,  385 => 133,  383 => 132,  377 => 128,  375 => 127,  374 => 126,  373 => 125,  372 => 124,  369 => 123,  365 => 121,  354 => 119,  349 => 118,  346 => 117,  342 => 116,  338 => 115,  333 => 114,  331 => 113,  328 => 112,  326 => 111,  323 => 110,  317 => 106,  315 => 105,  312 => 104,  309 => 103,  302 => 101,  299 => 100,  290 => 96,  285 => 95,  282 => 94,  272 => 89,  262 => 86,  257 => 84,  251 => 83,  248 => 82,  245 => 81,  242 => 80,  236 => 78,  234 => 77,  229 => 76,  226 => 75,  223 => 74,  220 => 73,  217 => 72,  214 => 71,  211 => 70,  207 => 69,  201 => 66,  197 => 64,  193 => 63,  190 => 62,  185 => 61,  183 => 60,  181 => 59,  178 => 58,  176 => 57,  173 => 56,  170 => 55,  168 => 54,  161 => 49,  153 => 47,  149 => 45,  145 => 43,  142 => 42,  136 => 40,  133 => 39,  131 => 38,  128 => 37,  125 => 36,  121 => 34,  117 => 32,  114 => 31,  112 => 30,  107 => 29,  105 => 28,  98 => 24,  89 => 20,  86 => 19,  80 => 16,  77 => 15,  74 => 14,  70 => 12,  68 => 11,  65 => 10,  61 => 8,  59 => 7,  56 => 6,  54 => 5,  51 => 4,  47 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "partials/scoreboard.html.twig", "/opt/domjudge/domserver/webapp/templates/partials/scoreboard.html.twig");
    }
}
