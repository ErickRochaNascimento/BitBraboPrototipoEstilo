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

/* partials/scoreboard_table.html.twig */
class __TwigTemplate_61b8a72775547f96d84bf8578892d0b2 extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "partials/scoreboard_table.html.twig"));

        // line 1
        if ((($tmp =  !array_key_exists("limitToTeams", $context)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 2
            yield "    ";
            $context["limitToTeams"] = null;
            // line 3
            yield "    ";
            $context["limitToTeamIds"] = null;
        } else {
            // line 5
            yield "    ";
            $context["limitToTeamIds"] = [];
            // line 6
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["limitToTeams"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["team"]) {
                // line 7
                yield "        ";
                $context["limitToTeamIds"] = Twig\Extension\CoreExtension::merge(($context["limitToTeamIds"] ?? null), [CoreExtension::getAttribute($this->env, $this->source, $context["team"], "teamid", [], "any", false, false, false, 7)]);
                // line 8
                yield "    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['team'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
        }
        // line 10
        if ((($tmp =  !array_key_exists("showLegends", $context)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 11
            yield "    ";
            $context["showLegends"] = false;
        }
        // line 13
        if ((($tmp =  !array_key_exists("static", $context)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 14
            yield "    ";
            $context["static"] = false;
        }
        // line 16
        $context["showPoints"] = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "showPoints", [], "any", false, false, false, 16);
        // line 17
        $context["scoringScoreboard"] = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "isScoring", [], "any", false, false, false, 17);
        // line 18
        $context["usedCategories"] = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "usedCategories", [($context["limitToTeamIds"] ?? null)], "method", false, false, false, 18);
        // line 19
        $context["hasDifferentCategoryColors"] = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "categoryColors", [($context["limitToTeamIds"] ?? null)], "method", false, false, false, 19);
        // line 20
        $context["scores"] = Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "scores", [], "any", false, false, false, 20), function ($__score__) use ($context, $macros) { $context["score"] = $__score__; return ((null === ($context["limitToTeams"] ?? null)) || CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["score"] ?? null), "team", [], "any", false, false, false, 20), "teamid", [], "any", false, false, false, 20), ($context["limitToTeamIds"] ?? null))); });
        // line 21
        $context["problems"] = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "problems", [], "any", false, false, false, 21);
        // line 22
        $context["medalsEnabled"] = CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "medalsEnabled", [], "any", false, false, false, 22);
        // line 23
        yield "
";
        // line 24
        if ((($context["maxWidth"] ?? null) > 0)) {
            // line 25
            yield "    <style>
        .forceWidth {
            max-width: ";
            // line 27
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["maxWidth"] ?? null), "html", null, true);
            yield "px;
        }
    </style>
";
        }
        // line 31
        yield "
<table class=\"d-none d-md-table scoreboard desktop-scoreboard center ";
        // line 32
        if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "scoreboard_jury";
        }
        yield "\">

    ";
        // line 34
        $context["teamColspan"] = 3;
        // line 35
        yield "    ";
        if ((($tmp = ($context["showAffiliationLogos"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 36
            yield "        ";
            $context["teamColspan"] = (($context["teamColspan"] ?? null) + 1);
            // line 37
            yield "    ";
        }
        // line 38
        yield "    ";
        if ((($tmp =  !($context["public"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 39
            yield "        ";
            $context["teamColspan"] = (($context["teamColspan"] ?? null) - 1);
            // line 40
            yield "    ";
        }
        // line 41
        yield "
    ";
        // line 43
        yield "    <colgroup>
        ";
        // line 44
        if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 45
            yield "            ";
            if ((($tmp = ($context["medalsEnabled"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 46
                yield "                <col id=\"scoremedal\"/>
            ";
            }
            // line 48
            yield "            <col id=\"scorerank\"/>
        ";
        }
        // line 50
        yield "        ";
        if ((($tmp = ($context["showFlags"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 51
            yield "            <col id=\"scoreflags\"/>
        ";
        } else {
            // line 53
            yield "            <col/>
        ";
        }
        // line 55
        yield "        ";
        if ((($tmp = ($context["showAffiliationLogos"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 56
            yield "            <col id=\"scorelogos\"/>
        ";
        }
        // line 58
        yield "        ";
        if ((($tmp = ($context["public"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 59
            yield "            <col id=\"scorehearts\"/>
        ";
        }
        // line 61
        yield "        <col id=\"scoreteamname\"/>
    </colgroup>
    ";
        // line 63
        if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 64
            yield "        <colgroup>
            <col id=\"scoresolv\"/>
            ";
            // line 66
            if ((($tmp =  !($context["scoringScoreboard"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 67
                yield "                <col id=\"scoretotal\"/>
            ";
            }
            // line 69
            yield "        </colgroup>
    ";
        }
        // line 71
        yield "    <colgroup>
        ";
        // line 72
        if ((($context["showTeamSubmissions"] ?? null) || ($context["jury"] ?? null))) {
            // line 73
            yield "            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["problems"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["problem"]) {
                // line 74
                yield "                <col class=\"scoreprob\"/>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['problem'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 76
            yield "        ";
        }
        // line 77
        yield "    </colgroup>
    <thead>
    <tr class=\"scoreheader\" data-static=\"";
        // line 79
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["static"] ?? null), "html", null, true);
        yield "\">
        ";
        // line 80
        if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 81
            yield "            <th title=\"rank\" scope=\"col\" ";
            if ((($tmp = ($context["medalsEnabled"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "colspan=\"2\"";
            }
            yield ">rank</th>
        ";
        }
        // line 83
        yield "        <th title=\"team name\" scope=\"col\" colspan=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["teamColspan"] ?? null), "html", null, true);
        yield "\">team</th>
        ";
        // line 84
        if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 85
            yield "            ";
            if ((($tmp = ($context["scoringScoreboard"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 86
                yield "                <th title=\"points\" colspan=\"1\" scope=\"col\">score</th>
            ";
            } else {
                // line 88
                yield "                <th title=\"# solved / penalty time\" colspan=\"2\" scope=\"col\">score</th>
            ";
            }
            // line 90
            yield "        ";
        }
        // line 91
        yield "        ";
        if ((($context["showTeamSubmissions"] ?? null) || ($context["jury"] ?? null))) {
            // line 92
            yield "            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["problems"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["problem"]) {
                // line 93
                yield "                ";
                $context["link"] = null;
                // line 94
                yield "                ";
                $context["target"] = "_self";
                // line 95
                yield "                ";
                if ((($tmp =  !($context["static"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 96
                    yield "                    ";
                    if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 97
                        yield "                        ";
                        $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_problem", ["probId" => CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 97)]);
                        // line 98
                        yield "                    ";
                    } elseif ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 98), "problemstatementType", [], "any", false, false, false, 98))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 99
                        yield "                        ";
                        if ((($tmp = ($context["public"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 100
                            yield "                            ";
                            $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("public_problem_statement", ["probId" => CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 100)]);
                            // line 101
                            yield "                            ";
                            $context["target"] = "_blank";
                            // line 102
                            yield "                        ";
                        } else {
                            // line 103
                            yield "                            ";
                            $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_problem_statement", ["probId" => CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 103)]);
                            // line 104
                            yield "                            ";
                            $context["target"] = "_blank";
                            // line 105
                            yield "                        ";
                        }
                        // line 106
                        yield "                    ";
                    }
                    // line 107
                    yield "                ";
                }
                // line 108
                yield "                <th
                    title=\"problem ";
                // line 109
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 109), "name", [], "any", false, false, false, 109), "html", null, true);
                yield "\"
                    scope=\"col\"
                    data-problem-external-id=\"";
                // line 111
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "externalid", [], "any", false, false, false, 111), "html", null, true);
                yield "\"
                    data-problem-name=\"";
                // line 112
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 112), "name", [], "any", false, false, false, 112), "html_attr");
                yield "\"
                    data-problem-badge=\"";
                // line 113
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->problemBadge($context["problem"]), "html_attr");
                yield "\"
                >
                    <a ";
                // line 115
                if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                    yield "\"";
                }
                yield " target=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["target"] ?? null), "html", null, true);
                yield "\">
                        ";
                // line 116
                yield $this->extensions['App\Twig\TwigExtension']->problemBadge($context["problem"]);
                yield "
                        ";
                // line 117
                if ((($context["showPoints"] ?? null) &&  !($context["scoringScoreboard"] ?? null))) {
                    // line 118
                    yield "                            <br/>
                            <span class='problempoints'>
                                [";
                    // line 120
                    if ((CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "points", [], "any", false, false, false, 120) == 1)) {
                        yield "1 point";
                    } else {
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "points", [], "any", false, false, false, 120), "html", null, true);
                        yield " points";
                    }
                    yield "]
                            </span>
                        ";
                }
                // line 123
                yield "                    </a>
                </th>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['problem'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 126
            yield "        ";
        }
        // line 127
        yield "    </tr>
    </thead>
    <tbody>
    ";
        // line 130
        $context["previousSortOrder"] =  -1;
        // line 131
        yield "    ";
        $context["previousTeam"] = null;
        // line 132
        yield "    ";
        $context["backgroundColors"] = ["#FFFFFF" => 1, "#FFFFE0" => 1];
        // line 133
        yield "    ";
        $context["medalCount"] = 0;
        // line 134
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["scores"] ?? null));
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
        foreach ($context['_seq'] as $context["_key"] => $context["score"]) {
            // line 135
            yield "        ";
            $context["classes"] = [];
            // line 136
            yield "        ";
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 136), "category", [], "any", false, false, false, 136), "sortorder", [], "any", false, false, false, 136) != ($context["previousSortOrder"] ?? null))) {
                // line 137
                yield "            ";
                if ((($context["previousSortOrder"] ?? null) !=  -1)) {
                    // line 138
                    yield "                ";
                    // line 139
                    yield "                ";
                    yield from $this->load("partials/scoreboard_summary.html.twig", 139)->unwrap()->yield(CoreExtension::merge($context, ["sortOrder" => ($context["previousSortOrder"] ?? null)]));
                    // line 140
                    yield "            ";
                }
                // line 141
                yield "            ";
                $context["classes"] = Twig\Extension\CoreExtension::merge(($context["classes"] ?? null), ["sortorderswitch"]);
                // line 142
                yield "            ";
                $context["previousSortOrder"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 142), "category", [], "any", false, false, false, 142), "sortorder", [], "any", false, false, false, 142);
                // line 143
                yield "            ";
                $context["previousTeam"] = null;
                // line 144
                yield "        ";
            }
            // line 145
            yield "
        ";
            // line 147
            yield "        ";
            $context["medalColor"] = "";
            // line 148
            yield "        ";
            if ((($tmp = ($context["showLegends"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 149
                yield "            ";
                $context["medalColor"] = $this->env->getFilter('medalType')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 149), ($context["contest"] ?? null), ($context["scoreboard"] ?? null));
                // line 150
                yield "        ";
            }
            // line 151
            yield "
        ";
            // line 153
            yield "        ";
            if ((array_key_exists("myTeamId", $context) && (($context["myTeamId"] ?? null) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 153), "teamid", [], "any", false, false, false, 153)))) {
                // line 154
                yield "            ";
                $context["classes"] = Twig\Extension\CoreExtension::merge(($context["classes"] ?? null), ["scorethisisme"]);
                // line 155
                yield "            ";
                $context["color"] = "#FFFF99";
                // line 156
                yield "        ";
            } else {
                // line 157
                yield "            ";
                $context["color"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 157), "category", [], "any", false, false, false, 157), "color", [], "any", false, false, false, 157);
                // line 158
                yield "        ";
            }
            // line 159
            yield "        <tr class=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(($context["classes"] ?? null), " "), "html", null, true);
            yield "\" data-team-id=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 159), "teamid", [], "any", false, false, false, 159), "html", null, true);
            yield "\" data-team-external-id=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 159), "externalid", [], "any", false, false, false, 159), "html", null, true);
            yield "\" data-team-name=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 159), "effectiveName", [], "any", false, false, false, 159), "html_attr");
            yield "\">
            ";
            // line 160
            if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 161
                yield "                ";
                if ((($tmp = ($context["medalsEnabled"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 162
                    yield "                    <td class=\"no-border\">
                        ";
                    // line 163
                    if ((($context["medalColor"] ?? null) != "")) {
                        // line 164
                        yield "                            <i class=\"fa fa-medal ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["medalColor"] ?? null), "html", null, true);
                        yield "\" style=\"font-size: 1.5rem;\"></i>
                        ";
                    }
                    // line 166
                    yield "                    </td>
                ";
                }
                // line 168
                yield "                <td class=\"scorepl rank\">
                    ";
                // line 170
                yield "                    ";
                if ((($tmp =  !($context["displayRank"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 171
                    yield "                        ?
                    ";
                } elseif (((null ===                 // line 172
($context["previousTeam"] ?? null)) || (CoreExtension::getAttribute($this->env, $this->source, (($_v0 = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "scores", [], "any", false, false, false, 172)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[CoreExtension::getAttribute($this->env, $this->source, ($context["previousTeam"] ?? null), "teamid", [], "any", false, false, false, 172)] ?? null) : null), "rank", [], "any", false, false, false, 172) != CoreExtension::getAttribute($this->env, $this->source, $context["score"], "rank", [], "any", false, false, false, 172)))) {
                    // line 173
                    yield "                        ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["score"], "rank", [], "any", false, false, false, 173), "html", null, true);
                    yield "
                    ";
                } else {
                    // line 175
                    yield "                    ";
                }
                // line 176
                yield "                    ";
                $context["previousTeam"] = CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 176);
                // line 177
                yield "                </td>
            ";
            }
            // line 179
            yield "            ";
            if ((null === ($context["color"] ?? null))) {
                // line 180
                yield "                ";
                $context["color"] = "#FFFFFF";
                // line 181
                yield "                ";
                $context["colorClass"] = "_FFFFFF";
                // line 182
                yield "            ";
            } else {
                // line 183
                yield "                ";
                $context["colorClass"] = Twig\Extension\CoreExtension::replace(($context["color"] ?? null), ["#" => "_"]);
                // line 184
                yield "                ";
                $context["backgroundColors"] = Twig\Extension\CoreExtension::merge(($context["backgroundColors"] ?? null), [ (string)($context["color"] ?? null) => 1]);
                // line 185
                yield "            ";
            }
            // line 186
            yield "            <td class=\"scoreaf cl";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["colorClass"] ?? null), "html", null, true);
            yield "\">
                ";
            // line 187
            if ((($tmp = ($context["showFlags"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 188
                yield "                    ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 188), "affiliation", [], "any", false, false, false, 188)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 189
                    yield "                        ";
                    $context["link"] = null;
                    // line 190
                    yield "                        ";
                    if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 191
                        yield "                            ";
                        $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_team_affiliation", ["affilId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 191), "affiliation", [], "any", false, false, false, 191), "affilid", [], "any", false, false, false, 191)]);
                        // line 192
                        yield "                        ";
                    }
                    // line 193
                    yield "                        <a ";
                    if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                        yield "\"";
                    }
                    yield ">
                            ";
                    // line 194
                    yield $this->extensions['App\Twig\TwigExtension']->countryFlag(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 194), "affiliation", [], "any", false, false, false, 194), "country", [], "any", false, false, false, 194));
                    yield "
                        </a>
                    ";
                }
                // line 197
                yield "                ";
            }
            // line 198
            yield "            </td>
            ";
            // line 199
            if ((($tmp = ($context["showAffiliationLogos"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 200
                yield "                <td class=\"scoreaf cl";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["colorClass"] ?? null), "html", null, true);
                yield "\">
                    ";
                // line 201
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 201), "affiliation", [], "any", false, false, false, 201)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 202
                    yield "                        ";
                    $context["link"] = null;
                    // line 203
                    yield "                        ";
                    if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 204
                        yield "                            ";
                        $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_team_affiliation", ["affilId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 204), "affiliation", [], "any", false, false, false, 204), "affilid", [], "any", false, false, false, 204)]);
                        // line 205
                        yield "                        ";
                    }
                    // line 206
                    yield "                        <a ";
                    if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                        yield "\"";
                    }
                    yield ">
                            ";
                    // line 207
                    $context["affiliationId"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 207), "affiliation", [], "any", false, false, false, 207), "externalid", [], "any", false, false, false, 207);
                    // line 208
                    yield "                            ";
                    $context["affiliationImage"] = $this->env->getFilter('assetPath')->getCallable()(($context["affiliationId"] ?? null), "affiliation");
                    // line 209
                    yield "                            ";
                    if ((($tmp = ($context["affiliationImage"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 210
                        yield "                                <img loading=\"lazy\" class=\"affiliation-logo\"
                                     src=\"";
                        // line 211
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(($context["affiliationImage"] ?? null)), "html", null, true);
                        yield "\" alt=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 211), "affiliation", [], "any", false, false, false, 211), "name", [], "any", false, false, false, 211), "html", null, true);
                        yield "\"
                                     title=\"";
                        // line 212
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 212), "affiliation", [], "any", false, false, false, 212), "name", [], "any", false, false, false, 212), "html", null, true);
                        yield "\">
                            ";
                    } else {
                        // line 214
                        yield "                                ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["affiliationId"] ?? null), "html", null, true);
                        yield "
                            ";
                    }
                    // line 216
                    yield "                        </a>
                    ";
                }
                // line 218
                yield "                </td>
            ";
            }
            // line 220
            yield "            ";
            if ((($tmp = ($context["public"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 221
                yield "                <td class=\"scoreaf heart cl";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["colorClass"] ?? null), "html", null, true);
                yield "\"></td>
            ";
            }
            // line 223
            yield "            <td class=\"scoretn cl";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["colorClass"] ?? null), "html", null, true);
            yield "\" title=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 223), "effectiveName", [], "any", false, false, false, 223), "html", null, true);
            yield "\">
                ";
            // line 224
            $context["link"] = null;
            // line 225
            yield "                ";
            $context["extra"] = null;
            // line 226
            yield "                ";
            if ((($tmp = ($context["static"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 227
                yield "                    ";
                $context["link"] = "#";
                // line 228
                yield "                    ";
                $context["extra"] = (("data-bs-toggle=\"modal\" data-bs-target=\"#team-modal-" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 228), "teamid", [], "any", false, false, false, 228)) . "\"");
                // line 229
                yield "                ";
            } else {
                // line 230
                yield "                    ";
                if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 231
                    yield "                        ";
                    $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_team", ["teamId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 231), "teamid", [], "any", false, false, false, 231)]);
                    // line 232
                    yield "                    ";
                } elseif ((($tmp = ($context["public"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 233
                    yield "                        ";
                    $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("public_team", ["teamId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 233), "teamid", [], "any", false, false, false, 233)]);
                    // line 234
                    yield "                        ";
                    $context["extra"] = "data-ajax-modal";
                    // line 235
                    yield "                    ";
                } else {
                    // line 236
                    yield "                        ";
                    $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_team", ["teamId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 236), "teamid", [], "any", false, false, false, 236)]);
                    // line 237
                    yield "                        ";
                    $context["extra"] = "data-ajax-modal";
                    // line 238
                    yield "                    ";
                }
                // line 239
                yield "                ";
            }
            // line 240
            yield "                <a ";
            if ((($tmp =  !(null === ($context["extra"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield ($context["extra"] ?? null);
            }
            yield " ";
            if ((($tmp =  !(null === ($context["link"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                yield "\"";
            }
            yield ">
                    <span class=\"forceWidth\">
                        ";
            // line 242
            if (((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["usedCategories"] ?? null)) > 1) && CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "bestInCategory", [CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 242), ($context["limitToTeamIds"] ?? null)], "method", false, false, false, 242))) {
                // line 243
                yield "                            <span class=\"badge text-bg-warning category-best\">
                            ";
                // line 244
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 244), "category", [], "any", false, false, false, 244), "name", [], "any", false, false, false, 244), "html", null, true);
                yield "
                        </span>
                        ";
            }
            // line 247
            yield "                        ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 247), "effectiveName", [], "any", false, false, false, 247), "html", null, true);
            yield "
                    </span>
                    ";
            // line 249
            if ((($tmp = ($context["showAffiliations"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 250
                yield "                        <span class=\"univ forceWidth\">
                            ";
                // line 251
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 251), "affiliation", [], "any", false, false, false, 251)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 252
                    yield "                                ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 252), "affiliation", [], "any", false, false, false, 252), "name", [], "any", false, false, false, 252), "html", null, true);
                    yield "
                            ";
                }
                // line 254
                yield "                        </span>
                    ";
            }
            // line 256
            yield "                </a>
            </td>
            ";
            // line 258
            $context["totalTime"] = CoreExtension::getAttribute($this->env, $this->source, $context["score"], "totalTime", [], "any", false, false, false, 258);
            // line 259
            yield "            ";
            if ((($tmp = ($context["scoreInSeconds"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 260
                yield "                ";
                $context["totalTime"] = $this->extensions['App\Twig\TwigExtension']->printTimeRelative(($context["totalTime"] ?? null));
                // line 261
                yield "            ";
            }
            // line 262
            yield "            ";
            if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 263
                yield "                ";
                $context["totalPoints"] = CoreExtension::getAttribute($this->env, $this->source, $context["score"], "numPoints", [], "any", false, false, false, 263);
                // line 264
                yield "                <td class=\"scorenc\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["totalPoints"] ?? null), "html", null, true);
                yield "</td>
                ";
                // line 265
                if ((($tmp =  !($context["scoringScoreboard"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 266
                    yield "                    ";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "getRuntimeAsScoreTiebreaker", [], "method", false, false, false, 266)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 267
                        yield "                        <td class=\"scorett\">";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::sprintf("%0.3f s", (CoreExtension::getAttribute($this->env, $this->source, $context["score"], "totalRuntime", [], "any", false, false, false, 267) / 1000.0)), "html", null, true);
                        yield "</td>
                    ";
                    } else {
                        // line 269
                        yield "                        <td class=\"scorett\">";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["totalTime"] ?? null), "html", null, true);
                        yield "</td>
                    ";
                    }
                    // line 271
                    yield "                ";
                }
                // line 272
                yield "            ";
            }
            // line 273
            yield "
            ";
            // line 274
            if ((($context["showTeamSubmissions"] ?? null) || ($context["jury"] ?? null))) {
                // line 275
                yield "                ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["problems"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["problem"]) {
                    // line 276
                    yield "                    ";
                    // line 277
                    yield "                    ";
                    $context["scoreCssClass"] = "score_neutral";
                    // line 278
                    yield "                    ";
                    $context["matrixItem"] = (($_v1 = (($_v2 = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "matrix", [], "any", false, false, false, 278)) && is_array($_v2) || $_v2 instanceof ArrayAccess ? ($_v2[CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 278), "teamid", [], "any", false, false, false, 278)] ?? null) : null)) && is_array($_v1) || $_v1 instanceof ArrayAccess ? ($_v1[CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 278)] ?? null) : null);
                    // line 279
                    yield "                    ";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "isCorrect", [], "any", false, false, false, 279)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 280
                        yield "                        ";
                        $context["scoreCssClass"] = "score_correct";
                        // line 281
                        yield "                        ";
                        if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 282
                            yield "                            ";
                            if (( !CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "getRuntimeAsScoreTiebreaker", [], "method", false, false, false, 282) && CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "solvedFirst", [CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 282), $context["problem"]], "method", false, false, false, 282))) {
                                // line 283
                                yield "                                ";
                                $context["scoreCssClass"] = (($context["scoreCssClass"] ?? null) . " score_first");
                                // line 284
                                yield "                            ";
                            }
                            // line 285
                            yield "                            ";
                            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "getRuntimeAsScoreTiebreaker", [], "method", false, false, false, 285) && CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "isFastestSubmission", [CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 285), $context["problem"]], "method", false, false, false, 285))) {
                                // line 286
                                yield "                                ";
                                $context["scoreCssClass"] = (($context["scoreCssClass"] ?? null) . " score_first");
                                // line 287
                                yield "                            ";
                            }
                            // line 288
                            yield "                        ";
                        }
                        // line 289
                        yield "                    ";
                    } elseif ((($context["showPending"] ?? null) && (CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "numSubmissionsPending", [], "any", false, false, false, 289) > 0))) {
                        // line 290
                        yield "                        ";
                        $context["scoreCssClass"] = "score_pending";
                        // line 291
                        yield "                    ";
                    } elseif ((CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "numSubmissions", [], "any", false, false, false, 291) > 0)) {
                        // line 292
                        yield "                        ";
                        $context["scoreCssClass"] = "score_incorrect";
                        // line 293
                        yield "                    ";
                    }
                    // line 294
                    yield "                    ";
                    if (((($context["jury"] ?? null) && ($context["showPending"] ?? null)) && (CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "numSubmissionsInFreeze", [], "any", false, false, false, 294) > 0))) {
                        // line 295
                        yield "                        ";
                        if ((($context["scoreCssClass"] ?? null) != "score_pending")) {
                            // line 296
                            yield "                            ";
                            $context["scoreCssClass"] = (($context["scoreCssClass"] ?? null) . " score_pending");
                            // line 297
                            yield "                        ";
                        }
                        // line 298
                        yield "                    ";
                    }
                    // line 299
                    yield "
                    ";
                    // line 300
                    $context["numSubmissions"] = CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "numSubmissions", [], "any", false, false, false, 300);
                    // line 301
                    yield "                    ";
                    if ((($context["showPending"] ?? null) && (CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "numSubmissionsPending", [], "any", false, false, false, 301) > 0))) {
                        // line 302
                        yield "                        ";
                        $context["numSubmissions"] = ((($context["numSubmissions"] ?? null) . " + ") . CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "numSubmissionsPending", [], "any", false, false, false, 302));
                        // line 303
                        yield "                    ";
                    }
                    // line 304
                    yield "
                    ";
                    // line 306
                    yield "                    ";
                    $context["time"] = "";
                    // line 307
                    yield "                    ";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "isCorrect", [], "any", false, false, false, 307)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 308
                        yield "                        ";
                        $context["time"] = CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "time", [], "any", false, false, false, 308);
                        // line 309
                        yield "                        ";
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "getRuntimeAsScoreTiebreaker", [], "method", false, false, false, 309)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 310
                            yield "                            ";
                            $context["time"] = Twig\Extension\CoreExtension::sprintf("%0.3f s", (CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "runtime", [], "any", false, false, false, 310) / 1000.0));
                            // line 311
                            yield "                        ";
                        } elseif ((($tmp = ($context["scoreInSeconds"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 312
                            yield "                            ";
                            $context["time"] = $this->extensions['App\Twig\TwigExtension']->printTimeRelative($this->extensions['App\Twig\TwigExtension']->scoreTime(($context["time"] ?? null)));
                            // line 313
                            yield "                            ";
                            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "numSubmissions", [], "any", false, false, false, 313) > 1)) {
                                // line 314
                                yield "                                ";
                                $context["time"] = ((($context["time"] ?? null) . " + ") . $this->extensions['App\Twig\TwigExtension']->printTimeRelative($this->extensions['App\Twig\TwigExtension']->calculatePenaltyTime(true, CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "numSubmissions", [], "any", false, false, false, 314))));
                                // line 315
                                yield "                            ";
                            }
                            // line 316
                            yield "                        ";
                        } else {
                            // line 317
                            yield "                            ";
                            $context["time"] = $this->extensions['App\Twig\TwigExtension']->scoreTime(($context["time"] ?? null));
                            // line 318
                            yield "                        ";
                        }
                        // line 319
                        yield "                    ";
                    }
                    // line 320
                    yield "
                    ";
                    // line 321
                    $context["link"] = null;
                    // line 322
                    yield "                    ";
                    $context["extra"] = null;
                    // line 323
                    yield "                    ";
                    if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 324
                        yield "                        ";
                        $context["restrict"] = ["problemId" => CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 324)];
                        // line 325
                        yield "                        ";
                        $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_team", ["teamId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 325), "teamid", [], "any", false, false, false, 325), "restrict" => ($context["restrict"] ?? null)]);
                        // line 326
                        yield "                    ";
                    } elseif ((($tmp = ($context["static"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 327
                        yield "                        ";
                        $context["link"] = "#";
                        // line 328
                        yield "                        ";
                        $context["extra"] = (("data-submissions-url=\"" . $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("public_submissions_data")) . "\"");
                        // line 329
                        yield "                        ";
                        $context["extra"] = (((($context["extra"] ?? null) . " data-team-id=\"") . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 329), "externalid", [], "any", false, false, false, 329)) . "\"");
                        // line 330
                        yield "                        ";
                        $context["extra"] = (((($context["extra"] ?? null) . " data-problem-id=\"") . CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "externalid", [], "any", false, false, false, 330)) . "\"");
                        // line 331
                        yield "                    ";
                    } elseif ((($tmp = ($context["public"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 332
                        yield "                        ";
                        $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("public_submissions", ["teamId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 332), "externalid", [], "any", false, false, false, 332), "problemId" => CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "externalid", [], "any", false, false, false, 332)]);
                        // line 333
                        yield "                        ";
                        $context["extra"] = (("data-submissions-url=\"" . $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("public_submissions_data_cell", ["teamId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 333), "externalid", [], "any", false, false, false, 333), "problemId" => CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "externalid", [], "any", false, false, false, 333)])) . "\"");
                        // line 334
                        yield "                        ";
                        $context["extra"] = (((($context["extra"] ?? null) . " data-team-id=\"") . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 334), "externalid", [], "any", false, false, false, 334)) . "\"");
                        // line 335
                        yield "                        ";
                        $context["extra"] = (((($context["extra"] ?? null) . " data-problem-id=\"") . CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "externalid", [], "any", false, false, false, 335)) . "\"");
                        // line 336
                        yield "                    ";
                    }
                    // line 337
                    yield "
                    <td class=\"score_cell\">
                        ";
                    // line 339
                    if ((($context["numSubmissions"] ?? null) != "0")) {
                        // line 340
                        yield "                            <a ";
                        if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield "href=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                            yield "\"";
                        }
                        yield " ";
                        if ((($tmp = ($context["extra"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield ($context["extra"] ?? null);
                        }
                        yield ">
                                <div
                                    class=\"";
                        // line 342
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["scoreCssClass"] ?? null), "html", null, true);
                        yield "\"
                                ";
                        // line 343
                        if ((($tmp = ($context["scoringScoreboard"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 344
                            yield "                                    title=\"";
                            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "isCorrect", [], "any", false, false, false, 344)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["time"] ?? null), "html", null, true);
                                yield " mins";
                            }
                            yield "\"
                                ";
                        }
                        // line 346
                        yield "                                >
                                    ";
                        // line 347
                        if ((($tmp = ($context["scoringScoreboard"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 348
                            yield "                                        ";
                            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "isCorrect", [], "any", false, false, false, 348)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "points", [], "any", false, false, false, 348), "html", null, true);
                            } else {
                                yield "&nbsp;";
                            }
                            // line 349
                            yield "                                    ";
                        } else {
                            // line 350
                            yield "                                        ";
                            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["matrixItem"] ?? null), "isCorrect", [], "any", false, false, false, 350)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["time"] ?? null), "html", null, true);
                            } else {
                                yield "&nbsp;";
                            }
                            // line 351
                            yield "                                    ";
                        }
                        // line 352
                        yield "                                    <span>
                                        ";
                        // line 353
                        if ((($context["numSubmissions"] ?? null) === 1)) {
                            // line 354
                            yield "                                            1 try
                                        ";
                        } else {
                            // line 356
                            yield "                                            ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["numSubmissions"] ?? null), "html", null, true);
                            yield " tries
                                        ";
                        }
                        // line 358
                        yield "                                    </span>
                                </div>
                            </a>
                        ";
                    }
                    // line 362
                    yield "                    </td>
                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['problem'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 364
                yield "            ";
            }
            // line 365
            yield "        </tr>
    ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['score'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 367
        yield "
    ";
        // line 369
        yield "    ";
        yield from $this->load("partials/scoreboard_summary.html.twig", 369)->unwrap()->yield(CoreExtension::merge($context, ["sortOrder" => ($context["previousSortOrder"] ?? null)]));
        // line 370
        yield "    </tbody>
</table>

<table class=\"d-md-none scoreboard mobile-scoreboard center ";
        // line 373
        if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "scoreboard_jury";
        }
        yield "\">
    ";
        // line 375
        yield "    <colgroup>
        ";
        // line 376
        if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 377
            yield "            <col id=\"scorerankmobile\"/>
        ";
        }
        // line 379
        yield "        ";
        if ((($tmp = ($context["showFlags"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 380
            yield "            <col id=\"scoreflagsmobile\"/>
        ";
        } else {
            // line 382
            yield "            <col/>
        ";
        }
        // line 384
        yield "        ";
        if ((($tmp = ($context["showAffiliationLogos"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 385
            yield "            <col id=\"scorelogosmobile\"/>
        ";
        }
        // line 387
        yield "        ";
        if ((($tmp = ($context["public"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 388
            yield "            <col id=\"scoreheartmobile\"/>
        ";
        }
        // line 390
        yield "        <col id=\"scoreteamnamemobile\"/>
    </colgroup>
    ";
        // line 392
        if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 393
            yield "        <colgroup>
            <col id=\"scoresolvmobile\"/>
        </colgroup>
    ";
        }
        // line 397
        yield "    <thead>

    ";
        // line 399
        $context["teamColspan"] = 2;
        // line 400
        yield "    ";
        if ((($tmp = ($context["showAffiliationLogos"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 401
            yield "        ";
            $context["teamColspan"] = (($context["teamColspan"] ?? null) + 1);
            // line 402
            yield "    ";
        }
        // line 403
        yield "    ";
        if ((($tmp = ($context["public"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 404
            yield "        ";
            $context["teamColspan"] = (($context["teamColspan"] ?? null) + 1);
            // line 405
            yield "    ";
        }
        // line 406
        yield "
    <tr class=\"scoreheader\" data-static=\"";
        // line 407
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["static"] ?? null), "html", null, true);
        yield "\" style=\"font-size: 75%;\">
        ";
        // line 408
        if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 409
            yield "            <th title=\"rank\" scope=\"col\">rank</th>
        ";
        }
        // line 411
        yield "        <th title=\"team name\" scope=\"col\" colspan=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["teamColspan"] ?? null), "html", null, true);
        yield "\">team</th>
        ";
        // line 412
        if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 413
            yield "            <th title=\"# solved / penalty time\" colspan=\"1\" scope=\"col\">score</th>
        ";
        }
        // line 415
        yield "    </tr>
    </thead>
    <tbody>
    ";
        // line 418
        $context["previousSortOrder"] =  -1;
        // line 419
        yield "    ";
        $context["previousTeam"] = null;
        // line 420
        yield "    ";
        $context["medalCount"] = 0;
        // line 421
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["scores"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["score"]) {
            // line 422
            yield "    ";
            $context["classes"] = [];
            // line 423
            yield "    ";
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 423), "category", [], "any", false, false, false, 423), "sortorder", [], "any", false, false, false, 423) != ($context["previousSortOrder"] ?? null))) {
                // line 424
                yield "        ";
                $context["classes"] = Twig\Extension\CoreExtension::merge(($context["classes"] ?? null), ["sortorderswitch"]);
                // line 425
                yield "        ";
                $context["previousSortOrder"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 425), "category", [], "any", false, false, false, 425), "sortorder", [], "any", false, false, false, 425);
                // line 426
                yield "        ";
                $context["previousTeam"] = null;
                // line 427
                yield "    ";
            }
            // line 428
            yield "
    ";
            // line 430
            yield "    ";
            $context["medalColor"] = "";
            // line 431
            yield "    ";
            if ((($tmp = ($context["showLegends"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 432
                yield "        ";
                $context["medalColor"] = $this->env->getFilter('medalType')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 432), ($context["contest"] ?? null), ($context["scoreboard"] ?? null));
                // line 433
                yield "    ";
            }
            // line 434
            yield "
    ";
            // line 436
            yield "    ";
            if ((array_key_exists("myTeamId", $context) && (($context["myTeamId"] ?? null) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 436), "teamid", [], "any", false, false, false, 436)))) {
                // line 437
                yield "        ";
                $context["classes"] = Twig\Extension\CoreExtension::merge(($context["classes"] ?? null), ["scorethisisme"]);
                // line 438
                yield "        ";
                $context["color"] = "#FFFF99";
                // line 439
                yield "    ";
            } else {
                // line 440
                yield "        ";
                $context["color"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 440), "category", [], "any", false, false, false, 440), "color", [], "any", false, false, false, 440);
                // line 441
                yield "    ";
            }
            // line 442
            yield "    <tr
        class=\"";
            // line 443
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(($context["classes"] ?? null), " "), "html", null, true);
            yield "\"
        data-team-id=\"";
            // line 444
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 444), "teamid", [], "any", false, false, false, 444), "html", null, true);
            yield "\"
        data-team-external-id=\"";
            // line 445
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 445), "externalid", [], "any", false, false, false, 445), "html", null, true);
            yield "\"
        data-team-name=\"";
            // line 446
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 446), "effectiveName", [], "any", false, false, false, 446), "html_attr");
            yield "\"
        style=\"border-bottom-width: 0; height: 28px;\">
        ";
            // line 448
            if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 449
                yield "            <td class=\"scorepl\">
                ";
                // line 450
                if ((($context["medalsEnabled"] ?? null) && (($context["medalColor"] ?? null) != ""))) {
                    // line 451
                    yield "                    <i class=\"fa fa-medal ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["medalColor"] ?? null), "html", null, true);
                    yield " d-block me-2\" style=\"font-size: 1.5rem;\"></i>
                ";
                }
                // line 453
                yield "            </td>
        ";
            }
            // line 455
            yield "        ";
            if ((null === ($context["color"] ?? null))) {
                // line 456
                yield "            ";
                $context["color"] = "#FFFFFF";
                // line 457
                yield "            ";
                $context["colorClass"] = "_FFFFFF";
                // line 458
                yield "        ";
            } else {
                // line 459
                yield "            ";
                $context["colorClass"] = Twig\Extension\CoreExtension::replace(($context["color"] ?? null), ["#" => "_"]);
                // line 460
                yield "        ";
            }
            // line 461
            yield "        <td class=\"scoreaf cl";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["colorClass"] ?? null), "html", null, true);
            yield "\">
            ";
            // line 462
            if ((($tmp = ($context["showFlags"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 463
                yield "                ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 463), "affiliation", [], "any", false, false, false, 463)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 464
                    yield "                    ";
                    $context["link"] = null;
                    // line 465
                    yield "                    ";
                    if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 466
                        yield "                        ";
                        $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_team_affiliation", ["affilId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 466), "affiliation", [], "any", false, false, false, 466), "affilid", [], "any", false, false, false, 466)]);
                        // line 467
                        yield "                    ";
                    }
                    // line 468
                    yield "                    <a ";
                    if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                        yield "\"";
                    }
                    yield ">
                        ";
                    // line 469
                    yield $this->extensions['App\Twig\TwigExtension']->countryFlag(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 469), "affiliation", [], "any", false, false, false, 469), "country", [], "any", false, false, false, 469));
                    yield "
                    </a>
                ";
                }
                // line 472
                yield "            ";
            }
            // line 473
            yield "        </td>
        ";
            // line 474
            if ((($tmp = ($context["showAffiliationLogos"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 475
                yield "            <td class=\"scoreaf cl";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["colorClass"] ?? null), "html", null, true);
                yield "\">
                ";
                // line 476
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 476), "affiliation", [], "any", false, false, false, 476)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 477
                    yield "                    ";
                    $context["link"] = null;
                    // line 478
                    yield "                    ";
                    if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 479
                        yield "                        ";
                        $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_team_affiliation", ["affilId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 479), "affiliation", [], "any", false, false, false, 479), "affilid", [], "any", false, false, false, 479)]);
                        // line 480
                        yield "                    ";
                    }
                    // line 481
                    yield "                    <a ";
                    if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                        yield "\"";
                    }
                    yield ">
                        ";
                    // line 482
                    $context["affiliationId"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 482), "affiliation", [], "any", false, false, false, 482), "externalid", [], "any", false, false, false, 482);
                    // line 483
                    yield "                        ";
                    $context["affiliationImage"] = $this->env->getFilter('assetPath')->getCallable()(($context["affiliationId"] ?? null), "affiliation");
                    // line 484
                    yield "                        ";
                    if ((($tmp = ($context["affiliationImage"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 485
                        yield "                            <img loading=\"lazy\" width=\"16px\" height=\"16px\"
                                 src=\"";
                        // line 486
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(($context["affiliationImage"] ?? null)), "html", null, true);
                        yield "\" alt=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 486), "affiliation", [], "any", false, false, false, 486), "name", [], "any", false, false, false, 486), "html", null, true);
                        yield "\"
                                 title=\"";
                        // line 487
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 487), "affiliation", [], "any", false, false, false, 487), "name", [], "any", false, false, false, 487), "html", null, true);
                        yield "\">
                        ";
                    } else {
                        // line 489
                        yield "                            ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["affiliationId"] ?? null), "html", null, true);
                        yield "
                        ";
                    }
                    // line 491
                    yield "                    </a>
                ";
                }
                // line 493
                yield "            </td>
        ";
            }
            // line 495
            yield "        ";
            if ((($tmp = ($context["public"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 496
                yield "            <td class=\"scoreaf heart cl";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["colorClass"] ?? null), "html", null, true);
                yield "\"></td>
        ";
            }
            // line 498
            yield "        <td class=\"scoretn cl";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["colorClass"] ?? null), "html", null, true);
            yield "\" title=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 498), "effectiveName", [], "any", false, false, false, 498), "html", null, true);
            yield "\">
        ";
            // line 499
            $context["link"] = null;
            // line 500
            yield "        ";
            $context["extra"] = null;
            // line 501
            yield "        ";
            if ((($tmp = ($context["static"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 502
                yield "            ";
                $context["link"] = "#";
                // line 503
                yield "            ";
                $context["extra"] = (("data-bs-toggle=\"modal\" data-bs-target=\"#team-modal-" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 503), "teamid", [], "any", false, false, false, 503)) . "\"");
                // line 504
                yield "        ";
            } else {
                // line 505
                yield "            ";
                if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 506
                    yield "                ";
                    $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_team", ["teamId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 506), "teamid", [], "any", false, false, false, 506)]);
                    // line 507
                    yield "            ";
                } elseif ((($tmp = ($context["public"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 508
                    yield "                ";
                    $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("public_team", ["teamId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 508), "teamid", [], "any", false, false, false, 508)]);
                    // line 509
                    yield "                ";
                    $context["extra"] = "data-ajax-modal";
                    // line 510
                    yield "            ";
                } else {
                    // line 511
                    yield "                ";
                    $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_team", ["teamId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 511), "teamid", [], "any", false, false, false, 511)]);
                    // line 512
                    yield "                ";
                    $context["extra"] = "data-ajax-modal";
                    // line 513
                    yield "            ";
                }
                // line 514
                yield "        ";
            }
            // line 515
            yield "        <a ";
            if ((($tmp =  !(null === ($context["extra"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield ($context["extra"] ?? null);
            }
            yield " ";
            if ((($tmp =  !(null === ($context["link"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                yield "\"";
            }
            yield ">
                    <span class=\"forceWidth\">
                        ";
            // line 517
            if (((false && (Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["usedCategories"] ?? null)) > 1)) && CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "bestInCategory", [CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 517), ($context["limitToTeamIds"] ?? null)], "method", false, false, false, 517))) {
                // line 518
                yield "                            <span class=\"badge text-bg-warning category-best\">
                            ";
                // line 519
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 519), "category", [], "any", false, false, false, 519), "name", [], "any", false, false, false, 519), "html", null, true);
                yield "
                        </span>
                        ";
            }
            // line 522
            yield "                        ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 522), "effectiveName", [], "any", false, false, false, 522), "html", null, true);
            yield "
                    </span>
            ";
            // line 524
            if ((($tmp = ($context["showAffiliations"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 525
                yield "                <span class=\"univ forceWidth\">
                            ";
                // line 526
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 526), "affiliation", [], "any", false, false, false, 526)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 527
                    yield "                                ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 527), "affiliation", [], "any", false, false, false, 527), "name", [], "any", false, false, false, 527), "html", null, true);
                    yield "
                            ";
                }
                // line 529
                yield "                        </span>
            ";
            }
            // line 531
            yield "        </a>
        </td>
        ";
            // line 533
            if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 534
                yield "            ";
                $context["totalTime"] = CoreExtension::getAttribute($this->env, $this->source, $context["score"], "totalTime", [], "any", false, false, false, 534);
                // line 535
                yield "            ";
                if ((($tmp = ($context["scoreInSeconds"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 536
                    yield "                ";
                    $context["totalTime"] = $this->extensions['App\Twig\TwigExtension']->printTimeRelative(($context["totalTime"] ?? null));
                    // line 537
                    yield "            ";
                }
                // line 538
                yield "            ";
                $context["totalPoints"] = CoreExtension::getAttribute($this->env, $this->source, $context["score"], "numPoints", [], "any", false, false, false, 538);
                // line 539
                yield "            <td class=\"scorenc\" rowspan=\"2\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["totalPoints"] ?? null), "html", null, true);
                yield "<br/><span class=\"scorett\" style=\"font-weight: normal;\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["totalTime"] ?? null), "html", null, true);
                yield "</span></td>
        ";
            }
            // line 541
            yield "    </tr>
        <tr style=\"height: 32px;\">
            <td>
                ";
            // line 545
            yield "                <span class=\"d-block me-2 rank\">
                    ";
            // line 546
            if ((($tmp =  !($context["displayRank"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 547
                yield "                        ?
                    ";
            } elseif (((null ===             // line 548
($context["previousTeam"] ?? null)) || (CoreExtension::getAttribute($this->env, $this->source, (($_v3 = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "scores", [], "any", false, false, false, 548)) && is_array($_v3) || $_v3 instanceof ArrayAccess ? ($_v3[CoreExtension::getAttribute($this->env, $this->source, ($context["previousTeam"] ?? null), "teamid", [], "any", false, false, false, 548)] ?? null) : null), "rank", [], "any", false, false, false, 548) != CoreExtension::getAttribute($this->env, $this->source, $context["score"], "rank", [], "any", false, false, false, 548)))) {
                // line 549
                yield "                        ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["score"], "rank", [], "any", false, false, false, 549), "html", null, true);
                yield "
                    ";
            } else {
                // line 551
                yield "                    ";
            }
            // line 552
            yield "                </span>
                ";
            // line 553
            $context["previousTeam"] = CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 553);
            // line 554
            yield "            </td>
            ";
            // line 555
            if ((($tmp = ($context["showAffiliationLogos"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 556
                yield "                ";
                $context["problemSpan"] = 3;
                // line 557
                yield "            ";
            } else {
                // line 558
                yield "                ";
                $context["problemSpan"] = 2;
                // line 559
                yield "            ";
            }
            // line 560
            yield "            ";
            if ((($tmp = ($context["public"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 561
                yield "                ";
                $context["problemSpan"] = (($context["problemSpan"] ?? null) + 1);
                // line 562
                yield "            ";
            }
            // line 563
            yield "            <td colspan=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["problemSpan"] ?? null), "html", null, true);
            yield "\">
                ";
            // line 564
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["problems"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["problem"]) {
                // line 565
                yield "                    ";
                $context["matrixItem"] = (($_v4 = (($_v5 = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "matrix", [], "any", false, false, false, 565)) && is_array($_v5) || $_v5 instanceof ArrayAccess ? ($_v5[CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 565), "teamid", [], "any", false, false, false, 565)] ?? null) : null)) && is_array($_v4) || $_v4 instanceof ArrayAccess ? ($_v4[CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 565)] ?? null) : null);
                // line 566
                yield "                    ";
                yield $this->extensions['App\Twig\TwigExtension']->problemBadgeMaybe($context["problem"], ($context["matrixItem"] ?? null), $context["score"], ($context["static"] ?? null));
                yield "
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['problem'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 568
            yield "            </td>
        </tr>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['score'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 571
        yield "    </tbody>
</table>

";
        // line 574
        if ((($tmp = ($context["static"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 575
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["scores"] ?? null));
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
            foreach ($context['_seq'] as $context["_key"] => $context["score"]) {
                // line 576
                yield "        ";
                yield from $this->load("partials/scoreboard_table.html.twig", 576, "190497579")->unwrap()->yield(CoreExtension::merge($context, ["modalId" => ("team-modal-" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["score"], "team", [], "any", false, false, false, 576), "teamid", [], "any", false, false, false, 576))]));
                // line 582
                yield "    ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['score'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
        }
        // line 584
        yield "
";
        // line 585
        if ((($tmp = ($context["showLegends"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 586
            yield "    <p><br/><br/></p>

    ";
            // line 589
            yield "    ";
            if ((((null === ($context["limitToTeamIds"] ?? null)) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["usedCategories"] ?? null)) > 1)) && ($context["hasDifferentCategoryColors"] ?? null))) {
                // line 590
                yield "        <table id=\"categ_legend\" class=\"scoreboard scorelegend ";
                if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "scoreboard_jury";
                }
                yield "\">
            <thead>
            <tr>
                <th scope=\"col\">
                    ";
                // line 594
                $context["link"] = null;
                // line 595
                yield "                    ";
                if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 596
                    yield "                        ";
                    $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_team_categories");
                    // line 597
                    yield "                    ";
                }
                // line 598
                yield "                    <a ";
                if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                    yield "\"";
                }
                yield ">Categories</a>
                </th>
            </tr>
            </thead>
            <tbody>
            ";
                // line 603
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "categories", [], "any", false, false, false, 603), function ($__category__) use ($context, $macros) { $context["category"] = $__category__; return CoreExtension::getAttribute($this->env, $this->source, ($context["usedCategories"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["category"], "categoryid", [], "any", false, false, false, 603), [], "array", true, true, false, 603); }));
                foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
                    // line 604
                    yield "                <tr ";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "color", [], "any", false, false, false, 604)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "class=\"cl";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "color", [], "any", false, false, false, 604), ["#" => "_"]), "html", null, true);
                        yield "\"";
                    }
                    yield ">
                    <td>
                        ";
                    // line 606
                    $context["link"] = null;
                    // line 607
                    yield "                        ";
                    if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 608
                        yield "                            ";
                        $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_team_category", ["categoryId" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "categoryid", [], "any", false, false, false, 608)]);
                        // line 609
                        yield "                        ";
                    }
                    // line 610
                    yield "                        <a ";
                    if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                        yield "\"";
                    }
                    yield ">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 610), "html", null, true);
                    yield "</a>
                    </td>
                </tr>
            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['category'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 614
                yield "            </tbody>
        </table>
    ";
            }
            // line 617
            yield "
    ";
            // line 618
            if ((($context["showTeamSubmissions"] ?? null) || ($context["jury"] ?? null))) {
                // line 619
                yield "        ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "getRuntimeAsScoreTiebreaker", [], "method", false, false, false, 619)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 620
                    yield "            ";
                    $context["cellColors"] = ["first" => "Solved, fastest", "correct" => "Solved", "incorrect" => "Tried, incorrect", "pending" => "Tried, pending", "neutral" => "Untried"];
                    // line 621
                    yield "        ";
                } else {
                    // line 622
                    yield "            ";
                    $context["cellColors"] = ["first" => "Solved first", "correct" => "Solved", "incorrect" => "Tried, incorrect", "pending" => "Tried, pending", "neutral" => "Untried"];
                    // line 623
                    yield "        ";
                }
                // line 624
                yield "        <table id=\"cell_legend\" class=\"d-none d-md-table scoreboard scorelegend ";
                if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "scoreboard_jury";
                }
                yield "\">
            <thead>
            <tr>
                <th scope=\"col\">Cell colours</th>
            </tr>
            </thead>
            <tbody>
            ";
                // line 631
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["cellColors"] ?? null));
                foreach ($context['_seq'] as $context["color"] => $context["description"]) {
                    // line 632
                    yield "                ";
                    if ((($context["color"] != "pending") || ($context["showPending"] ?? null))) {
                        // line 633
                        yield "                    ";
                        if (($context["color"] == "first")) {
                            // line 634
                            yield "                        ";
                            $context["color"] = "correct score_first";
                            // line 635
                            yield "                    ";
                        }
                        // line 636
                        yield "                    <tr class=\"score_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["color"], "html", null, true);
                        yield "\">
                        <td>";
                        // line 637
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["description"], "html", null, true);
                        yield "</td>
                    </tr>
                ";
                    }
                    // line 640
                    yield "            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['color'], $context['description'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 641
                yield "            </tbody>
        </table>
    ";
            }
        }
        // line 645
        yield "
<script>
    document.querySelectorAll(\".forceWidth:not(.toolong)\").forEach(el => {
        if (el instanceof Element && el.scrollWidth > el.offsetWidth) {
            el.classList.add(\"toolong\");
        }
    });
</script>
";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "partials/scoreboard_table.html.twig";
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
        return array (  1902 => 645,  1896 => 641,  1890 => 640,  1884 => 637,  1879 => 636,  1876 => 635,  1873 => 634,  1870 => 633,  1867 => 632,  1863 => 631,  1850 => 624,  1847 => 623,  1844 => 622,  1841 => 621,  1838 => 620,  1835 => 619,  1833 => 618,  1830 => 617,  1825 => 614,  1808 => 610,  1805 => 609,  1802 => 608,  1799 => 607,  1797 => 606,  1787 => 604,  1783 => 603,  1770 => 598,  1767 => 597,  1764 => 596,  1761 => 595,  1759 => 594,  1749 => 590,  1746 => 589,  1742 => 586,  1740 => 585,  1737 => 584,  1722 => 582,  1719 => 576,  1701 => 575,  1699 => 574,  1694 => 571,  1686 => 568,  1677 => 566,  1674 => 565,  1670 => 564,  1665 => 563,  1662 => 562,  1659 => 561,  1656 => 560,  1653 => 559,  1650 => 558,  1647 => 557,  1644 => 556,  1642 => 555,  1639 => 554,  1637 => 553,  1634 => 552,  1631 => 551,  1625 => 549,  1623 => 548,  1620 => 547,  1618 => 546,  1615 => 545,  1610 => 541,  1602 => 539,  1599 => 538,  1596 => 537,  1593 => 536,  1590 => 535,  1587 => 534,  1585 => 533,  1581 => 531,  1577 => 529,  1571 => 527,  1569 => 526,  1566 => 525,  1564 => 524,  1558 => 522,  1552 => 519,  1549 => 518,  1547 => 517,  1533 => 515,  1530 => 514,  1527 => 513,  1524 => 512,  1521 => 511,  1518 => 510,  1515 => 509,  1512 => 508,  1509 => 507,  1506 => 506,  1503 => 505,  1500 => 504,  1497 => 503,  1494 => 502,  1491 => 501,  1488 => 500,  1486 => 499,  1479 => 498,  1473 => 496,  1470 => 495,  1466 => 493,  1462 => 491,  1456 => 489,  1451 => 487,  1445 => 486,  1442 => 485,  1439 => 484,  1436 => 483,  1434 => 482,  1425 => 481,  1422 => 480,  1419 => 479,  1416 => 478,  1413 => 477,  1411 => 476,  1406 => 475,  1404 => 474,  1401 => 473,  1398 => 472,  1392 => 469,  1383 => 468,  1380 => 467,  1377 => 466,  1374 => 465,  1371 => 464,  1368 => 463,  1366 => 462,  1361 => 461,  1358 => 460,  1355 => 459,  1352 => 458,  1349 => 457,  1346 => 456,  1343 => 455,  1339 => 453,  1333 => 451,  1331 => 450,  1328 => 449,  1326 => 448,  1321 => 446,  1317 => 445,  1313 => 444,  1309 => 443,  1306 => 442,  1303 => 441,  1300 => 440,  1297 => 439,  1294 => 438,  1291 => 437,  1288 => 436,  1285 => 434,  1282 => 433,  1279 => 432,  1276 => 431,  1273 => 430,  1270 => 428,  1267 => 427,  1264 => 426,  1261 => 425,  1258 => 424,  1255 => 423,  1252 => 422,  1247 => 421,  1244 => 420,  1241 => 419,  1239 => 418,  1234 => 415,  1230 => 413,  1228 => 412,  1223 => 411,  1219 => 409,  1217 => 408,  1213 => 407,  1210 => 406,  1207 => 405,  1204 => 404,  1201 => 403,  1198 => 402,  1195 => 401,  1192 => 400,  1190 => 399,  1186 => 397,  1180 => 393,  1178 => 392,  1174 => 390,  1170 => 388,  1167 => 387,  1163 => 385,  1160 => 384,  1156 => 382,  1152 => 380,  1149 => 379,  1145 => 377,  1143 => 376,  1140 => 375,  1134 => 373,  1129 => 370,  1126 => 369,  1123 => 367,  1108 => 365,  1105 => 364,  1098 => 362,  1092 => 358,  1086 => 356,  1082 => 354,  1080 => 353,  1077 => 352,  1074 => 351,  1067 => 350,  1064 => 349,  1057 => 348,  1055 => 347,  1052 => 346,  1043 => 344,  1041 => 343,  1037 => 342,  1023 => 340,  1021 => 339,  1017 => 337,  1014 => 336,  1011 => 335,  1008 => 334,  1005 => 333,  1002 => 332,  999 => 331,  996 => 330,  993 => 329,  990 => 328,  987 => 327,  984 => 326,  981 => 325,  978 => 324,  975 => 323,  972 => 322,  970 => 321,  967 => 320,  964 => 319,  961 => 318,  958 => 317,  955 => 316,  952 => 315,  949 => 314,  946 => 313,  943 => 312,  940 => 311,  937 => 310,  934 => 309,  931 => 308,  928 => 307,  925 => 306,  922 => 304,  919 => 303,  916 => 302,  913 => 301,  911 => 300,  908 => 299,  905 => 298,  902 => 297,  899 => 296,  896 => 295,  893 => 294,  890 => 293,  887 => 292,  884 => 291,  881 => 290,  878 => 289,  875 => 288,  872 => 287,  869 => 286,  866 => 285,  863 => 284,  860 => 283,  857 => 282,  854 => 281,  851 => 280,  848 => 279,  845 => 278,  842 => 277,  840 => 276,  835 => 275,  833 => 274,  830 => 273,  827 => 272,  824 => 271,  818 => 269,  812 => 267,  809 => 266,  807 => 265,  802 => 264,  799 => 263,  796 => 262,  793 => 261,  790 => 260,  787 => 259,  785 => 258,  781 => 256,  777 => 254,  771 => 252,  769 => 251,  766 => 250,  764 => 249,  758 => 247,  752 => 244,  749 => 243,  747 => 242,  733 => 240,  730 => 239,  727 => 238,  724 => 237,  721 => 236,  718 => 235,  715 => 234,  712 => 233,  709 => 232,  706 => 231,  703 => 230,  700 => 229,  697 => 228,  694 => 227,  691 => 226,  688 => 225,  686 => 224,  679 => 223,  673 => 221,  670 => 220,  666 => 218,  662 => 216,  656 => 214,  651 => 212,  645 => 211,  642 => 210,  639 => 209,  636 => 208,  634 => 207,  625 => 206,  622 => 205,  619 => 204,  616 => 203,  613 => 202,  611 => 201,  606 => 200,  604 => 199,  601 => 198,  598 => 197,  592 => 194,  583 => 193,  580 => 192,  577 => 191,  574 => 190,  571 => 189,  568 => 188,  566 => 187,  561 => 186,  558 => 185,  555 => 184,  552 => 183,  549 => 182,  546 => 181,  543 => 180,  540 => 179,  536 => 177,  533 => 176,  530 => 175,  524 => 173,  522 => 172,  519 => 171,  516 => 170,  513 => 168,  509 => 166,  503 => 164,  501 => 163,  498 => 162,  495 => 161,  493 => 160,  482 => 159,  479 => 158,  476 => 157,  473 => 156,  470 => 155,  467 => 154,  464 => 153,  461 => 151,  458 => 150,  455 => 149,  452 => 148,  449 => 147,  446 => 145,  443 => 144,  440 => 143,  437 => 142,  434 => 141,  431 => 140,  428 => 139,  426 => 138,  423 => 137,  420 => 136,  417 => 135,  399 => 134,  396 => 133,  393 => 132,  390 => 131,  388 => 130,  383 => 127,  380 => 126,  372 => 123,  361 => 120,  357 => 118,  355 => 117,  351 => 116,  341 => 115,  336 => 113,  332 => 112,  328 => 111,  323 => 109,  320 => 108,  317 => 107,  314 => 106,  311 => 105,  308 => 104,  305 => 103,  302 => 102,  299 => 101,  296 => 100,  293 => 99,  290 => 98,  287 => 97,  284 => 96,  281 => 95,  278 => 94,  275 => 93,  270 => 92,  267 => 91,  264 => 90,  260 => 88,  256 => 86,  253 => 85,  251 => 84,  246 => 83,  238 => 81,  236 => 80,  232 => 79,  228 => 77,  225 => 76,  218 => 74,  213 => 73,  211 => 72,  208 => 71,  204 => 69,  200 => 67,  198 => 66,  194 => 64,  192 => 63,  188 => 61,  184 => 59,  181 => 58,  177 => 56,  174 => 55,  170 => 53,  166 => 51,  163 => 50,  159 => 48,  155 => 46,  152 => 45,  150 => 44,  147 => 43,  144 => 41,  141 => 40,  138 => 39,  135 => 38,  132 => 37,  129 => 36,  126 => 35,  124 => 34,  117 => 32,  114 => 31,  107 => 27,  103 => 25,  101 => 24,  98 => 23,  96 => 22,  94 => 21,  92 => 20,  90 => 19,  88 => 18,  86 => 17,  84 => 16,  80 => 14,  78 => 13,  74 => 11,  72 => 10,  65 => 8,  62 => 7,  57 => 6,  54 => 5,  50 => 3,  47 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "partials/scoreboard_table.html.twig", "/opt/domjudge/domserver/webapp/templates/partials/scoreboard_table.html.twig");
    }
}


/* partials/scoreboard_table.html.twig */
class __TwigTemplate_61b8a72775547f96d84bf8578892d0b2___190497579 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 576
        return "partials/modal.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "partials/scoreboard_table.html.twig"));

        $this->parent = $this->load("partials/modal.html.twig", 576);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

    }

    // line 577
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["score"] ?? null), "team", [], "any", false, false, false, 577), "effectiveName", [], "any", false, false, false, 577), "html", null, true);
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    // line 578
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        // line 579
        yield "                ";
        yield from $this->load("partials/team.html.twig", 579)->unwrap()->yield(CoreExtension::merge($context, ["size" => 6, "team" => CoreExtension::getAttribute($this->env, $this->source, ($context["score"] ?? null), "team", [], "any", false, false, false, 579)]));
        // line 580
        yield "            ";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "partials/scoreboard_table.html.twig";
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
        return array (  2019 => 580,  2016 => 579,  2006 => 578,  1989 => 577,  1972 => 576,  1902 => 645,  1896 => 641,  1890 => 640,  1884 => 637,  1879 => 636,  1876 => 635,  1873 => 634,  1870 => 633,  1867 => 632,  1863 => 631,  1850 => 624,  1847 => 623,  1844 => 622,  1841 => 621,  1838 => 620,  1835 => 619,  1833 => 618,  1830 => 617,  1825 => 614,  1808 => 610,  1805 => 609,  1802 => 608,  1799 => 607,  1797 => 606,  1787 => 604,  1783 => 603,  1770 => 598,  1767 => 597,  1764 => 596,  1761 => 595,  1759 => 594,  1749 => 590,  1746 => 589,  1742 => 586,  1740 => 585,  1737 => 584,  1722 => 582,  1719 => 576,  1701 => 575,  1699 => 574,  1694 => 571,  1686 => 568,  1677 => 566,  1674 => 565,  1670 => 564,  1665 => 563,  1662 => 562,  1659 => 561,  1656 => 560,  1653 => 559,  1650 => 558,  1647 => 557,  1644 => 556,  1642 => 555,  1639 => 554,  1637 => 553,  1634 => 552,  1631 => 551,  1625 => 549,  1623 => 548,  1620 => 547,  1618 => 546,  1615 => 545,  1610 => 541,  1602 => 539,  1599 => 538,  1596 => 537,  1593 => 536,  1590 => 535,  1587 => 534,  1585 => 533,  1581 => 531,  1577 => 529,  1571 => 527,  1569 => 526,  1566 => 525,  1564 => 524,  1558 => 522,  1552 => 519,  1549 => 518,  1547 => 517,  1533 => 515,  1530 => 514,  1527 => 513,  1524 => 512,  1521 => 511,  1518 => 510,  1515 => 509,  1512 => 508,  1509 => 507,  1506 => 506,  1503 => 505,  1500 => 504,  1497 => 503,  1494 => 502,  1491 => 501,  1488 => 500,  1486 => 499,  1479 => 498,  1473 => 496,  1470 => 495,  1466 => 493,  1462 => 491,  1456 => 489,  1451 => 487,  1445 => 486,  1442 => 485,  1439 => 484,  1436 => 483,  1434 => 482,  1425 => 481,  1422 => 480,  1419 => 479,  1416 => 478,  1413 => 477,  1411 => 476,  1406 => 475,  1404 => 474,  1401 => 473,  1398 => 472,  1392 => 469,  1383 => 468,  1380 => 467,  1377 => 466,  1374 => 465,  1371 => 464,  1368 => 463,  1366 => 462,  1361 => 461,  1358 => 460,  1355 => 459,  1352 => 458,  1349 => 457,  1346 => 456,  1343 => 455,  1339 => 453,  1333 => 451,  1331 => 450,  1328 => 449,  1326 => 448,  1321 => 446,  1317 => 445,  1313 => 444,  1309 => 443,  1306 => 442,  1303 => 441,  1300 => 440,  1297 => 439,  1294 => 438,  1291 => 437,  1288 => 436,  1285 => 434,  1282 => 433,  1279 => 432,  1276 => 431,  1273 => 430,  1270 => 428,  1267 => 427,  1264 => 426,  1261 => 425,  1258 => 424,  1255 => 423,  1252 => 422,  1247 => 421,  1244 => 420,  1241 => 419,  1239 => 418,  1234 => 415,  1230 => 413,  1228 => 412,  1223 => 411,  1219 => 409,  1217 => 408,  1213 => 407,  1210 => 406,  1207 => 405,  1204 => 404,  1201 => 403,  1198 => 402,  1195 => 401,  1192 => 400,  1190 => 399,  1186 => 397,  1180 => 393,  1178 => 392,  1174 => 390,  1170 => 388,  1167 => 387,  1163 => 385,  1160 => 384,  1156 => 382,  1152 => 380,  1149 => 379,  1145 => 377,  1143 => 376,  1140 => 375,  1134 => 373,  1129 => 370,  1126 => 369,  1123 => 367,  1108 => 365,  1105 => 364,  1098 => 362,  1092 => 358,  1086 => 356,  1082 => 354,  1080 => 353,  1077 => 352,  1074 => 351,  1067 => 350,  1064 => 349,  1057 => 348,  1055 => 347,  1052 => 346,  1043 => 344,  1041 => 343,  1037 => 342,  1023 => 340,  1021 => 339,  1017 => 337,  1014 => 336,  1011 => 335,  1008 => 334,  1005 => 333,  1002 => 332,  999 => 331,  996 => 330,  993 => 329,  990 => 328,  987 => 327,  984 => 326,  981 => 325,  978 => 324,  975 => 323,  972 => 322,  970 => 321,  967 => 320,  964 => 319,  961 => 318,  958 => 317,  955 => 316,  952 => 315,  949 => 314,  946 => 313,  943 => 312,  940 => 311,  937 => 310,  934 => 309,  931 => 308,  928 => 307,  925 => 306,  922 => 304,  919 => 303,  916 => 302,  913 => 301,  911 => 300,  908 => 299,  905 => 298,  902 => 297,  899 => 296,  896 => 295,  893 => 294,  890 => 293,  887 => 292,  884 => 291,  881 => 290,  878 => 289,  875 => 288,  872 => 287,  869 => 286,  866 => 285,  863 => 284,  860 => 283,  857 => 282,  854 => 281,  851 => 280,  848 => 279,  845 => 278,  842 => 277,  840 => 276,  835 => 275,  833 => 274,  830 => 273,  827 => 272,  824 => 271,  818 => 269,  812 => 267,  809 => 266,  807 => 265,  802 => 264,  799 => 263,  796 => 262,  793 => 261,  790 => 260,  787 => 259,  785 => 258,  781 => 256,  777 => 254,  771 => 252,  769 => 251,  766 => 250,  764 => 249,  758 => 247,  752 => 244,  749 => 243,  747 => 242,  733 => 240,  730 => 239,  727 => 238,  724 => 237,  721 => 236,  718 => 235,  715 => 234,  712 => 233,  709 => 232,  706 => 231,  703 => 230,  700 => 229,  697 => 228,  694 => 227,  691 => 226,  688 => 225,  686 => 224,  679 => 223,  673 => 221,  670 => 220,  666 => 218,  662 => 216,  656 => 214,  651 => 212,  645 => 211,  642 => 210,  639 => 209,  636 => 208,  634 => 207,  625 => 206,  622 => 205,  619 => 204,  616 => 203,  613 => 202,  611 => 201,  606 => 200,  604 => 199,  601 => 198,  598 => 197,  592 => 194,  583 => 193,  580 => 192,  577 => 191,  574 => 190,  571 => 189,  568 => 188,  566 => 187,  561 => 186,  558 => 185,  555 => 184,  552 => 183,  549 => 182,  546 => 181,  543 => 180,  540 => 179,  536 => 177,  533 => 176,  530 => 175,  524 => 173,  522 => 172,  519 => 171,  516 => 170,  513 => 168,  509 => 166,  503 => 164,  501 => 163,  498 => 162,  495 => 161,  493 => 160,  482 => 159,  479 => 158,  476 => 157,  473 => 156,  470 => 155,  467 => 154,  464 => 153,  461 => 151,  458 => 150,  455 => 149,  452 => 148,  449 => 147,  446 => 145,  443 => 144,  440 => 143,  437 => 142,  434 => 141,  431 => 140,  428 => 139,  426 => 138,  423 => 137,  420 => 136,  417 => 135,  399 => 134,  396 => 133,  393 => 132,  390 => 131,  388 => 130,  383 => 127,  380 => 126,  372 => 123,  361 => 120,  357 => 118,  355 => 117,  351 => 116,  341 => 115,  336 => 113,  332 => 112,  328 => 111,  323 => 109,  320 => 108,  317 => 107,  314 => 106,  311 => 105,  308 => 104,  305 => 103,  302 => 102,  299 => 101,  296 => 100,  293 => 99,  290 => 98,  287 => 97,  284 => 96,  281 => 95,  278 => 94,  275 => 93,  270 => 92,  267 => 91,  264 => 90,  260 => 88,  256 => 86,  253 => 85,  251 => 84,  246 => 83,  238 => 81,  236 => 80,  232 => 79,  228 => 77,  225 => 76,  218 => 74,  213 => 73,  211 => 72,  208 => 71,  204 => 69,  200 => 67,  198 => 66,  194 => 64,  192 => 63,  188 => 61,  184 => 59,  181 => 58,  177 => 56,  174 => 55,  170 => 53,  166 => 51,  163 => 50,  159 => 48,  155 => 46,  152 => 45,  150 => 44,  147 => 43,  144 => 41,  141 => 40,  138 => 39,  135 => 38,  132 => 37,  129 => 36,  126 => 35,  124 => 34,  117 => 32,  114 => 31,  107 => 27,  103 => 25,  101 => 24,  98 => 23,  96 => 22,  94 => 21,  92 => 20,  90 => 19,  88 => 18,  86 => 17,  84 => 16,  80 => 14,  78 => 13,  74 => 11,  72 => 10,  65 => 8,  62 => 7,  57 => 6,  54 => 5,  50 => 3,  47 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "partials/scoreboard_table.html.twig", "/opt/domjudge/domserver/webapp/templates/partials/scoreboard_table.html.twig");
    }
}
