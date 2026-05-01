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

/* jury/partials/submission_list.html.twig */
class __TwigTemplate_086e6275b490ad5a0d601040d77f1458 extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "jury/partials/submission_list.html.twig"));

        // line 3
        yield "
";
        // line 4
        if ((($tmp =  !array_key_exists("showExternalResult", $context)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 5
            yield "    ";
            $context["showExternalResult"] = false;
        }
        // line 7
        if ((($tmp =  !array_key_exists("showExternalTestcases", $context)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 8
            yield "    ";
            $context["showExternalTestcases"] = false;
        }
        // line 10
        yield "
";
        // line 11
        $context["rowSpan"] = 1;
        // line 12
        $context["tdExtraClass"] = "";
        // line 13
        if ((($context["showExternalResult"] ?? null) && ($context["showExternalTestcases"] ?? null))) {
            // line 14
            yield "    ";
            $context["rowSpan"] = 3;
            // line 15
            yield "    ";
            $context["tdExtraClass"] = " thick-border";
        }
        // line 17
        yield "
";
        // line 18
        if (Twig\Extension\CoreExtension::testEmpty(($context["submissions"] ?? null))) {
            // line 19
            yield "    <div class=\"alert alert-warning\">No submissions</div>
";
        } else {
            // line 21
            yield "    <div>
        <span class=\"badge text-bg-info\">";
            // line 22
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "total", [], "any", false, false, false, 22), "html", null, true);
            yield " submitted</span>
        <span class=\"badge text-bg-success\">";
            // line 23
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "correct", [], "any", false, false, false, 23), "html", null, true);
            yield " correct</span>

        ";
            // line 25
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "unverified", [], "any", true, true, false, 25) && (CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "unverified", [], "any", false, false, false, 25) > 0))) {
                // line 26
                yield "            <span class=\"badge text-bg-warning\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "unverified", [], "any", false, false, false, 26), "html", null, true);
                yield " unverified</span>
        ";
            }
            // line 28
            yield "
        ";
            // line 29
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "shadowUnverified", [], "any", true, true, false, 29) && (CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "shadowUnverified", [], "any", false, false, false, 29) > 0))) {
                // line 30
                yield "            <span class=\"badge text-bg-warning\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "shadowUnverified", [], "any", false, false, false, 30), "html", null, true);
                yield " shadow differences unverified</span>
        ";
            }
            // line 32
            yield "
        ";
            // line 33
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "ignored", [], "any", false, false, false, 33) > 0)) {
                // line 34
                yield "            <span class=\"badge text-bg-dark\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "ignored", [], "any", false, false, false, 34), "html", null, true);
                yield " ignored</span>
        ";
            }
            // line 36
            yield "
        ";
            // line 37
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "judging", [], "any", false, false, false, 37) > 0)) {
                // line 38
                yield "            <span class=\"badge text-bg-primary\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "judging", [], "any", false, false, false, 38), "html", null, true);
                yield " judging</span>
        ";
            }
            // line 40
            yield "
        ";
            // line 41
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "queued", [], "any", false, false, false, 41) > 0)) {
                // line 42
                yield "            <span class=\"badge text-bg-danger\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "queued", [], "any", false, false, false, 42), "html", null, true);
                yield " queued (from ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "perteam", [], "any", false, false, false, 42), "html", null, true);
                yield " teams)</span>
        ";
            }
            // line 44
            yield "
        ";
            // line 45
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "inContest", [], "any", false, false, false, 45) > 0)) {
                // line 46
                yield "            <span class=\"badge text-bg-secondary\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["submissionCounts"] ?? null), "inContest", [], "any", false, false, false, 46), "html", null, true);
                yield " in contest</span>
        ";
            }
            // line 48
            yield "    </div>

    <table class=\"data-table table table-hover table";
            // line 50
            if ((($context["showExternalResult"] ?? null) && ($context["showExternalTestcases"] ?? null))) {
                yield "-3";
            }
            yield "-striped table-sm submissions-table table-full-clickable-cell\">
        <thead class=\"thead-light\">
        <tr>
            ";
            // line 53
            if ((($context["showExternalResult"] ?? null) && ($context["showExternalTestcases"] ?? null))) {
                // line 54
                yield "                <th scope=\"col\" colspan=\"2\">ID</th>
            ";
            } else {
                // line 56
                yield "                <th scope=\"col\">ID</th>
            ";
            }
            // line 58
            if ((($tmp = ($context["showContest"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 59
                yield "
                <th scope=\"col\">contest</th>";
            }
            // line 62
            yield "
            <th scope=\"col\">time</th>
            <th scope=\"col\" colspan=\"2\">team</th>
            <th scope=\"col\">problem</th>
            <th scope=\"col\">lang</th>";
            // line 67
            if (array_key_exists("rejudging", $context)) {
                // line 68
                yield "                <th scope=\"col\">old result</th>";
            }
            // line 70
            yield "            ";
            if ((($context["showExternalResult"] ?? null) && ($context["showExternalTestcases"] ?? null))) {
                // line 71
                yield "                <th scope=\"col\" colspan=\"2\">";
                if (array_key_exists("rejudging", $context)) {
                    yield "new ";
                }
                yield "result</th>
            ";
            } else {
                // line 73
                yield "                <th scope=\"col\">";
                if (array_key_exists("rejudging", $context)) {
                    yield "new ";
                }
                yield "result</th>
            ";
            }
            // line 75
            yield "            ";
            if ((($context["showExternalResult"] ?? null) &&  !($context["showExternalTestcases"] ?? null))) {
                // line 76
                yield "                <th scope=\"col\">external result</th>
            ";
            }
            // line 78
            yield "            ";
            if (( !($context["showExternalResult"] ?? null) ||  !($context["showExternalTestcases"] ?? null))) {
                // line 79
                yield "                <th scope=\"col\" class=\"table-button-head-left\">verified</th>
                <th scope=\"col\" class=\"table-button-head-right\">by</th>
            ";
            }
            // line 82
            if ((array_key_exists("showTestcases", $context) && ($context["showTestcases"] ?? null))) {
                // line 83
                yield "                <th scope=\"col\" class=\"not-sortable not-searchable table-button-head-right-right\">test results</th>";
            }
            // line 85
            yield "
        </tr>
        </thead>
        <tbody>";
            // line 89
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["submissions"] ?? null));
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
            foreach ($context['_seq'] as $context["_key"] => $context["submission"]) {
                // line 90
                if (array_key_exists("rejudging", $context)) {
                    // line 91
                    $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_submission", ["submitId" => CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submitid", [], "any", false, false, false, 91), "rejudgingid" => CoreExtension::getAttribute($this->env, $this->source, ($context["rejudging"] ?? null), "rejudgingid", [], "any", false, false, false, 91)]);
                } else {
                    // line 93
                    $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_submission", ["submitId" => CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submitid", [], "any", false, false, false, 93)]);
                }
                // line 95
                yield "
            ";
                // line 96
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "team", [], "any", false, false, false, 96), "affiliation", [], "any", false, false, false, 96)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 97
                    yield "                ";
                    $context["affilid"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "team", [], "any", false, false, false, 97), "affiliation", [], "any", false, false, false, 97), "affilid", [], "any", false, false, false, 97);
                    // line 98
                    yield "            ";
                } else {
                    // line 99
                    yield "                ";
                    $context["affilid"] = "";
                    // line 100
                    yield "            ";
                }
                // line 101
                yield "
            <tr class=\"";
                // line 102
                if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "valid", [], "any", false, false, false, 102)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "ignore";
                }
                yield "\">
                ";
                // line 103
                if ((($context["showExternalResult"] ?? null) && ($context["showExternalTestcases"] ?? null))) {
                    // line 104
                    yield "                    <td class=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                    yield "\">
                        <a href=\"";
                    // line 105
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                    yield "\">
                            Local
                        </a>
                    </td>
                ";
                }
                // line 110
                yield "                <td class=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                yield "\">
                    <a href=\"";
                // line 111
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                yield "\">
                        s";
                // line 112
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submitid", [], "any", false, false, false, 112), "html", null, true);
                yield "
                        ";
                // line 113
                if (($this->extensions['App\Twig\TwigExtension']->shadowMode() && CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "externalid", [], "any", false, false, false, 113))) {
                    // line 114
                    yield "                            (";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "externalid", [], "any", false, false, false, 114), "html", null, true);
                    yield ")
                        ";
                }
                // line 116
                yield "                    </a>
                </td>";
                // line 118
                if ((($tmp = ($context["showContest"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 119
                    yield "                    <td class=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                    yield "\"><a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                    yield "\">c";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "contest", [], "any", false, false, false, 119), "cid", [], "any", false, false, false, 119), "html", null, true);
                    yield "</a></td>";
                }
                // line 121
                yield "
                <td rowspan=\"";
                // line 122
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rowSpan"] ?? null), "html", null, true);
                yield "\" class=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                yield "\">
                    <a href=\"";
                // line 123
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printtime(CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submittime", [], "any", false, false, false, 123), null, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "contest", [], "any", false, false, false, 123)), "html", null, true);
                yield "</a>
                </td>
                <td rowspan=\"";
                // line 125
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rowSpan"] ?? null), "html", null, true);
                yield "\" class=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                yield "\" style=\"text-align: right;\">
                    <a href=\"";
                // line 126
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                yield "\">
                        ";
                // line 127
                yield $this->extensions['App\Twig\TwigExtension']->entityIdBadge(CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "team", [], "any", false, false, false, 127), "t");
                yield "
                    </a>
                </td>
                <td rowspan=\"";
                // line 130
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rowSpan"] ?? null), "html", null, true);
                yield "\" class=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                yield "\">
                    <a href=\"";
                // line 131
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                yield "\">
                        ";
                // line 132
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "team", [], "any", false, false, false, 132), "effectiveName", [], "any", false, false, false, 132)), "truncate", [($context["teamname_max_length"] ?? null), "…"], "method", false, false, false, 132), "html", null, true);
                yield "
                    </a>
                </td>
                <td class=\"probid";
                // line 135
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                yield "\" rowspan=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rowSpan"] ?? null), "html", null, true);
                yield "\">
                    <a href=\"";
                // line 136
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                yield "\"
                       title=\"";
                // line 137
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "problem", [], "any", false, false, false, 137), "name", [], "any", false, false, false, 137), "html", null, true);
                yield "\">";
                yield $this->extensions['App\Twig\TwigExtension']->problemBadge(CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "contestProblem", [], "any", false, false, false, 137));
                yield "</a>
                </td>
                <td class=\"langid";
                // line 139
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                yield "\" rowspan=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rowSpan"] ?? null), "html", null, true);
                yield "\">
                    <a href=\"";
                // line 140
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                yield "\"
                       title=\"";
                // line 141
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "language", [], "any", false, false, false, 141), "name", [], "any", false, false, false, 141), "html", null, true);
                yield "\">";
                yield $this->extensions['App\Twig\TwigExtension']->entityIdBadge(CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "language", [], "any", false, false, false, 141));
                yield "</a>
                </td>
                ";
                // line 143
                if ((($context["showExternalResult"] ?? null) && ($context["showExternalTestcases"] ?? null))) {
                    // line 144
                    yield "                    <td class=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                    yield "\">
                        <a href=\"";
                    // line 145
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                    yield "\">
                            Local
                        </a>
                    </td>
                ";
                }
                // line 150
                if (array_key_exists("rejudging", $context)) {
                    // line 151
                    yield "                    <td class=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                    yield "\"><a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_submission", ["submitId" => CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submitid", [], "any", false, false, false, 151)]), "html", null, true);
                    yield "\">
                            ";
                    // line 152
                    yield $this->extensions['App\Twig\TwigExtension']->printValidJuryResult(CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "oldResult", [], "any", false, false, false, 152));
                    yield "
                        </a></td>";
                }
                // line 155
                yield "                <td class=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                yield "\">
                    <a href=\"";
                // line 156
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                yield "\">";
                // line 157
                if (array_key_exists("rejudging", $context)) {
                    // line 158
                    yield "                            ⇝
                        ";
                }
                // line 160
                yield "                        ";
                yield $this->extensions['App\Twig\TwigExtension']->printValidJurySubmissionResult($context["submission"]);
                yield "
                    </a>
                </td>
                ";
                // line 163
                if ((($context["showExternalResult"] ?? null) &&  !($context["showExternalTestcases"] ?? null))) {
                    // line 164
                    yield "                    ";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "externalJudgements", [], "any", false, false, false, 164), "empty", [], "any", false, false, false, 164)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 165
                        yield "                        ";
                        $context["externalJudgement"] = null;
                        // line 166
                        yield "                    ";
                    } else {
                        // line 167
                        yield "                        ";
                        $context["externalJudgement"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "externalJudgements", [], "any", false, false, false, 167), "first", [], "any", false, false, false, 167);
                        // line 168
                        yield "                    ";
                    }
                    // line 169
                    yield "                    <td class=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                    yield "\">
                        <a href=\"";
                    // line 170
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                    yield "\">
                            ";
                    // line 171
                    if ((null === CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "externalid", [], "any", false, false, false, 171))) {
                        // line 172
                        yield $this->extensions['App\Twig\TwigExtension']->printValidJuryResult("n / a");
                    } elseif (((null ===                     // line 173
($context["externalJudgement"] ?? null)) || Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["externalJudgement"] ?? null), "result", [], "any", false, false, false, 173)))) {
                        // line 174
                        yield $this->extensions['App\Twig\TwigExtension']->printValidJuryResult("pending");
                    } else {
                        // line 176
                        yield $this->extensions['App\Twig\TwigExtension']->printValidJuryResult(CoreExtension::getAttribute($this->env, $this->source, ($context["externalJudgement"] ?? null), "result", [], "any", false, false, false, 176));
                    }
                    // line 178
                    yield "                        </a>
                    </td>
                ";
                }
                // line 181
                yield "                ";
                if (( !($context["showExternalResult"] ?? null) ||  !($context["showExternalTestcases"] ?? null))) {
                    // line 182
                    $context["claim"] = false;
                    // line 183
                    if ((Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 183), "first", [], "any", false, false, false, 183)) || Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 183), "first", [], "any", false, false, false, 183), "result", [], "any", false, false, false, 183)))) {
                        // line 184
                        $context["verified"] = "";
                        // line 185
                        $context["juryMember"] = "";
                    } else {
                        // line 187
                        $context["juryMember"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 187), "first", [], "any", false, false, false, 187), "juryMember", [], "any", false, false, false, 187);
                        // line 188
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 188), "first", [], "any", false, false, false, 188), "verified", [], "any", false, false, false, 188)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 189
                            $context["verified"] = "yes";
                        } else {
                            // line 191
                            $context["verified"] = "no";
                            // line 192
                            if (Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 192), "first", [], "any", false, false, false, 192), "juryMember", [], "any", false, false, false, 192))) {
                                // line 193
                                $context["claim"] = true;
                            } else {
                                // line 195
                                $context["verified"] = "claimed";
                            }
                        }
                    }
                    // line 199
                    if ((($tmp = ($context["claim"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 200
                        $context["claimArg"] = ["claim" => 1];
                    } else {
                        // line 202
                        $context["claimArg"] = ["unclaim" => 1];
                    }
                    // line 204
                    yield "                    <td class=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                    yield "\"><a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                    yield "\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["verified"] ?? null), "html", null, true);
                    yield "</a></td>
                    ";
                    // line 205
                    if (( !($context["showExternalResult"] ?? null) ||  !($context["showExternalTestcases"] ?? null))) {
                        // line 206
                        yield "                        <td class=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                        yield "\">";
                        // line 207
                        if (array_key_exists("rejudging", $context)) {
                            // line 208
                            $context["claimLink"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_submission", Twig\Extension\CoreExtension::merge(($context["claimArg"] ?? null), ["submitId" => CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submitid", [], "any", false, false, false, 208), "rejudgingid" => CoreExtension::getAttribute($this->env, $this->source, ($context["rejudging"] ?? null), "rejudgingid", [], "any", false, false, false, 208)]));
                        } else {
                            // line 210
                            $context["claimLink"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_submission", Twig\Extension\CoreExtension::merge(($context["claimArg"] ?? null), ["submitId" => CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submitid", [], "any", false, false, false, 210)]));
                        }
                        // line 212
                        if ((($tmp = ($context["claim"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 213
                            yield "<a class=\"btn btn-outline-secondary btn-sm\"
                                   href=\"";
                            // line 214
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["claimLink"] ?? null), "html", null, true);
                            yield "\">claim</a>";
                        } elseif ((( !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                         // line 215
$context["submission"], "judgings", [], "any", false, false, false, 215), "first", [], "any", false, false, false, 215) ||  !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 215), "first", [], "any", false, false, false, 215), "verified", [], "any", false, false, false, 215)) && (($context["juryMember"] ?? null) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 215), "username", [], "any", false, false, false, 215)))) {
                            // line 216
                            yield "<a class=\"btn btn-info btn-sm\" href=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["claimLink"] ?? null), "html", null, true);
                            yield "\">unclaim</a>";
                        } else {
                            // line 218
                            yield "<a href=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                            yield "\">";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["juryMember"] ?? null), "html", null, true);
                            yield "</a>";
                        }
                        // line 220
                        yield "</td>
                    ";
                    }
                    // line 222
                    yield "                ";
                }
                // line 223
                if ((array_key_exists("showTestcases", $context) && ($context["showTestcases"] ?? null))) {
                    // line 224
                    yield "                    <td class=\"testcase-results";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["tdExtraClass"] ?? null), "html", null, true);
                    yield " table-button-head-right-right\">";
                    // line 225
                    yield $this->extensions['App\Twig\TwigExtension']->testcaseResults($context["submission"]);
                    // line 226
                    yield "</td>";
                }
                // line 228
                yield "
            </tr>
            ";
                // line 230
                if ((($context["showExternalResult"] ?? null) && ($context["showExternalTestcases"] ?? null))) {
                    // line 231
                    yield "                <tr>
                    ";
                    // line 232
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "externalJudgements", [], "any", false, false, false, 232), "empty", [], "any", false, false, false, 232)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 233
                        yield "                        ";
                        $context["externalJudgement"] = null;
                        // line 234
                        yield "                    ";
                    } else {
                        // line 235
                        yield "                        ";
                        $context["externalJudgement"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "externalJudgements", [], "any", false, false, false, 235), "first", [], "any", false, false, false, 235);
                        // line 236
                        yield "                    ";
                    }
                    // line 237
                    yield "                    ";
                    if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["external_ccs_submission_url"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 238
                        yield "                        ";
                        $context["externalSubmissionUrl"] = $this->extensions['App\Twig\TwigExtension']->externalCcsUrl($context["submission"]);
                        // line 239
                        yield "                    ";
                    } else {
                        // line 240
                        yield "                        ";
                        $context["externalSubmissionUrl"] = null;
                        // line 241
                        yield "                    ";
                    }
                    // line 242
                    yield "                    <td rowspan=\"2\">
                        <a ";
                    // line 243
                    if ((($tmp =  !(null === ($context["externalSubmissionUrl"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["externalSubmissionUrl"] ?? null), "html", null, true);
                        yield "\"";
                    }
                    yield ">
                            External
                        </a>
                    </td>
                    <td rowspan=\"2\">
                        <a ";
                    // line 248
                    if ((($tmp =  !(null === ($context["externalSubmissionUrl"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["externalSubmissionUrl"] ?? null), "html", null, true);
                        yield "\"";
                    }
                    yield ">
                            ";
                    // line 249
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "externalid", [], "any", false, false, false, 249), "html", null, true);
                    yield "
                        </a>
                    </td>
                    <td>
                        <a ";
                    // line 253
                    if ((($tmp =  !(null === ($context["externalSubmissionUrl"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["externalSubmissionUrl"] ?? null), "html", null, true);
                        yield "\"";
                    }
                    yield ">
                            External
                        </a>
                    </td>
                    <td>
                        <a ";
                    // line 258
                    if ((($tmp =  !(null === ($context["externalSubmissionUrl"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["externalSubmissionUrl"] ?? null), "html", null, true);
                        yield "\"";
                    }
                    yield ">
                            ";
                    // line 259
                    if (((null === ($context["externalJudgement"] ?? null)) || Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["externalJudgement"] ?? null), "result", [], "any", false, false, false, 259)))) {
                        // line 260
                        yield $this->extensions['App\Twig\TwigExtension']->printValidJuryResult("pending");
                    } else {
                        // line 262
                        yield $this->extensions['App\Twig\TwigExtension']->printValidJuryResult(CoreExtension::getAttribute($this->env, $this->source, ($context["externalJudgement"] ?? null), "result", [], "any", false, false, false, 262));
                    }
                    // line 264
                    yield "                        </a>
                    </td>
                    <td class=\"testcase-results\">";
                    // line 267
                    yield $this->extensions['App\Twig\TwigExtension']->testcaseResults($context["submission"], true);
                    // line 268
                    yield "</td>
                </tr>
                <tr>
                    <td colspan=\"3\" class=\"inline-verify-form\">
                        ";
                    // line 272
                    if (( !(null === ($context["externalJudgement"] ?? null)) && ( !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 272), "first", [], "any", false, false, false, 272) || (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 272), "first", [], "any", false, false, false, 272), "result", [], "any", false, false, false, 272) != CoreExtension::getAttribute($this->env, $this->source, ($context["externalJudgement"] ?? null), "result", [], "any", false, false, false, 272))))) {
                        // line 273
                        yield "                            ";
                        yield from $this->load("jury/partials/verify_form.html.twig", 273)->unwrap()->yield(CoreExtension::merge($context, ["label" => "Shadow difference verified", "judging" =>                         // line 275
($context["externalJudgement"] ?? null), "form_action" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_shadow_difference_verify", ["extjudgementid" => CoreExtension::getAttribute($this->env, $this->source,                         // line 276
($context["externalJudgement"] ?? null), "extjudgementid", [], "any", false, false, false, 276)]), "show_form" => true, "show_icat" => false]));
                        // line 279
                        yield "                        ";
                    }
                    // line 280
                    yield "                    </td>
                </tr>
            ";
                }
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
            unset($context['_seq'], $context['_key'], $context['submission'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 284
            yield "
        </tbody>
    </table>

    ";
            // line 288
            yield $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->render($this->env, ($context["submissions"] ?? null));
            yield "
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
        return "jury/partials/submission_list.html.twig";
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
        return array (  764 => 288,  758 => 284,  741 => 280,  738 => 279,  736 => 276,  735 => 275,  733 => 273,  731 => 272,  725 => 268,  723 => 267,  719 => 264,  716 => 262,  713 => 260,  711 => 259,  703 => 258,  691 => 253,  684 => 249,  676 => 248,  664 => 243,  661 => 242,  658 => 241,  655 => 240,  652 => 239,  649 => 238,  646 => 237,  643 => 236,  640 => 235,  637 => 234,  634 => 233,  632 => 232,  629 => 231,  627 => 230,  623 => 228,  620 => 226,  618 => 225,  614 => 224,  612 => 223,  609 => 222,  605 => 220,  598 => 218,  593 => 216,  591 => 215,  588 => 214,  585 => 213,  583 => 212,  580 => 210,  577 => 208,  575 => 207,  571 => 206,  569 => 205,  560 => 204,  557 => 202,  554 => 200,  552 => 199,  547 => 195,  544 => 193,  542 => 192,  540 => 191,  537 => 189,  535 => 188,  533 => 187,  530 => 185,  528 => 184,  526 => 183,  524 => 182,  521 => 181,  516 => 178,  513 => 176,  510 => 174,  508 => 173,  506 => 172,  504 => 171,  500 => 170,  495 => 169,  492 => 168,  489 => 167,  486 => 166,  483 => 165,  480 => 164,  478 => 163,  471 => 160,  467 => 158,  465 => 157,  462 => 156,  457 => 155,  452 => 152,  445 => 151,  443 => 150,  435 => 145,  430 => 144,  428 => 143,  421 => 141,  417 => 140,  411 => 139,  404 => 137,  400 => 136,  394 => 135,  388 => 132,  384 => 131,  378 => 130,  372 => 127,  368 => 126,  362 => 125,  355 => 123,  349 => 122,  346 => 121,  337 => 119,  335 => 118,  332 => 116,  326 => 114,  324 => 113,  320 => 112,  316 => 111,  311 => 110,  303 => 105,  298 => 104,  296 => 103,  290 => 102,  287 => 101,  284 => 100,  281 => 99,  278 => 98,  275 => 97,  273 => 96,  270 => 95,  267 => 93,  264 => 91,  262 => 90,  245 => 89,  240 => 85,  237 => 83,  235 => 82,  230 => 79,  227 => 78,  223 => 76,  220 => 75,  212 => 73,  204 => 71,  201 => 70,  198 => 68,  196 => 67,  190 => 62,  186 => 59,  184 => 58,  180 => 56,  176 => 54,  174 => 53,  166 => 50,  162 => 48,  156 => 46,  154 => 45,  151 => 44,  143 => 42,  141 => 41,  138 => 40,  132 => 38,  130 => 37,  127 => 36,  121 => 34,  119 => 33,  116 => 32,  110 => 30,  108 => 29,  105 => 28,  99 => 26,  97 => 25,  92 => 23,  88 => 22,  85 => 21,  81 => 19,  79 => 18,  76 => 17,  72 => 15,  69 => 14,  67 => 13,  65 => 12,  63 => 11,  60 => 10,  56 => 8,  54 => 7,  50 => 5,  48 => 4,  45 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "jury/partials/submission_list.html.twig", "/opt/domjudge/domserver/webapp/templates/jury/partials/submission_list.html.twig");
    }
}
