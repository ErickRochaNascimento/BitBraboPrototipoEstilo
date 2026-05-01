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

/* partials/problem_list.html.twig */
class __TwigTemplate_91b739d68fc211ebb470ffa35b865902 extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "partials/problem_list.html.twig"));

        // line 2
        yield "
";
        // line 3
        $context["contest_problemset_add_cid"] = ((array_key_exists("contest_problemset_add_cid", $context)) ? (Twig\Extension\CoreExtension::default(($context["contest_problemset_add_cid"] ?? null), false)) : (false));
        // line 4
        yield "
<h1 class=\"mt-4 text-center\">
    ";
        // line 6
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "name", [], "any", true, true, false, 6)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "name", [], "any", false, false, false, 6), "Contest")) : ("Contest")), "html", null, true);
        yield " problems
    ";
        // line 7
        if (((($context["contest"] ?? null) && ($context["show_contest_problemset"] ?? null)) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "contestProblemsetType", [], "any", false, false, false, 7)))) {
            // line 8
            yield "        ";
            if ((($tmp = ($context["contest_problemset_add_cid"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 9
                yield "            ";
                $context["contest_problemset_url"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(($context["contest_problemset_path"] ?? null), ["cid" => CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "cid", [], "any", false, false, false, 9)]);
                // line 10
                yield "        ";
            } else {
                // line 11
                yield "            ";
                $context["contest_problemset_url"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(($context["contest_problemset_path"] ?? null));
                // line 12
                yield "        ";
            }
            // line 13
            yield "        <a class=\"btn btn-secondary\" role=\"button\"
           href=\"";
            // line 14
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["contest_problemset_url"] ?? null), "html", null, true);
            yield "\">
            <i class=\"fas fa-file-";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "contestProblemsetType", [], "any", false, false, false, 15), "html", null, true);
            yield "\"></i>
            problemset
        </a>
    ";
        }
        // line 19
        yield "</h1>

";
        // line 21
        if (Twig\Extension\CoreExtension::testEmpty(($context["problems"] ?? null))) {
            // line 22
            yield "    <div class=\"alert alert-secondary\">No problem texts available at this point.</div>
";
        } else {
            // line 24
            yield "    <div class=\"container\">
        ";
            // line 25
            if ((array_key_exists("show_jury_warning", $context) && ($context["show_jury_warning"] ?? null))) {
                // line 26
                yield "            <div class=\"alert alert-warning\">
                This is a preview of how the page will look like for teams and the public after the contest has started.
            </div>
        ";
            }
            // line 30
            yield "
        <div class=\"row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 problem-list\">
            ";
            // line 32
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["problems"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["problem"]) {
                // line 33
                yield "                <div class=\"col\">
                                ";
                // line 34
                $context["numsamples"] = (($_v0 = ($context["samples"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 34)] ?? null) : null);
                // line 35
                yield "                                ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 35), "interactiveProblem", [], "any", false, false, false, 35)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 36
                    yield "                                    ";
                    $context["numsamples"] = 0;
                    // line 37
                    yield "                                ";
                }
                // line 38
                yield "                                <div class=\"card\">
                                    <div class=\"card-body\">
                                        <h2 class=\"card-title\">
                                            ";
                // line 41
                yield $this->extensions['App\Twig\TwigExtension']->problemBadge($context["problem"]);
                yield "
                                        </h2>
                                        <h3 class=\"card-subtitle mb-2 text-muted\">
                                            ";
                // line 44
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 44), "name", [], "any", false, false, false, 44), "html", null, true);
                yield "
                                        </h3>
                                        ";
                // line 46
                if ((($tmp = ($context["showLimits"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 47
                    yield "                                            <h4 class=\"card-subtitle mb-2 text-muted\">
                                                Limits: ";
                    // line 48
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 48), "timelimit", [], "any", false, false, false, 48), "html", null, true);
                    yield "
                                                second";
                    // line 50
                    if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 50), "timelimit", [], "any", false, false, false, 50) > 1)) {
                        yield "s";
                    }
                    // line 51
                    if ((($tmp = ($context["timeFactorDiffers"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 52
                        yield "<sup>*</sup>
                                                ";
                    }
                    // line 54
                    yield "                                                /
                                                ";
                    // line 55
                    yield App\Utils\Utils::printsize((((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, true, false, 55), "memlimit", [], "any", true, true, false, 55)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 55), "memlimit", [], "any", false, false, false, 55), ($context["defaultMemoryLimit"] ?? null))) : (($context["defaultMemoryLimit"] ?? null))) * 1024));
                    yield "
                                            </h4>
                                        ";
                }
                // line 58
                yield "                                        <h4 class=\"card-subtitle mb-2 text-muted\">
                                            Type: ";
                // line 59
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 59), "typesAsString", [], "any", false, false, false, 59), "html", null, true);
                yield "
                                        </h4>

                                        ";
                // line 62
                if (array_key_exists("stats", $context)) {
                    // line 63
                    yield "                                            <div class=\"mt-3\">
                                                ";
                    // line 64
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable([true, false]);
                    foreach ($context['_seq'] as $context["_key"] => $context["correct"]) {
                        // line 65
                        yield "                                                    <div class=\"problem-stats d-flex justify-content-center\">
                                                        ";
                        // line 66
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(range(0, (CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "numBuckets", [], "any", false, false, false, 66) - 1)));
                        foreach ($context['_seq'] as $context["_key"] => $context["bucket"]) {
                            // line 67
                            yield "                                                            ";
                            if ((($tmp = $context["correct"]) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                // line 68
                                yield "                                                                ";
                                $context["index"] = "correct";
                                // line 69
                                yield "                                                                ";
                                $context["maxBucketSize"] = CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "maxBucketSizeCorrect", [], "any", false, false, false, 69);
                                // line 70
                                yield "                                                            ";
                            } else {
                                // line 71
                                yield "                                                                ";
                                $context["index"] = "incorrect";
                                // line 72
                                yield "                                                                ";
                                $context["maxBucketSize"] = CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "maxBucketSizeIncorrect", [], "any", false, false, false, 72);
                                // line 73
                                yield "                                                            ";
                            }
                            // line 74
                            yield "                                                            ";
                            $context["stat"] = (($_v1 = (($_v2 = (($_v3 = CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "problems", [], "any", false, false, false, 74)) && is_array($_v3) || $_v3 instanceof ArrayAccess ? ($_v3[CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 74), "probid", [], "any", false, false, false, 74)] ?? null) : null)) && is_array($_v2) || $_v2 instanceof ArrayAccess ? ($_v2[($context["index"] ?? null)] ?? null) : null)) && is_array($_v1) || $_v1 instanceof ArrayAccess ? ($_v1[$context["bucket"]] ?? null) : null);
                            // line 75
                            yield "                                                            ";
                            $context["count"] = CoreExtension::getAttribute($this->env, $this->source, ($context["stat"] ?? null), "count", [], "any", false, false, false, 75);
                            // line 76
                            yield "                                                            ";
                            if ((($context["maxBucketSize"] ?? null) == 0)) {
                                // line 77
                                yield "                                                                ";
                                $context["bucket"] = 0;
                                // line 78
                                yield "                                                            ";
                            } else {
                                // line 79
                                yield "                                                                ";
                                $context["bucket"] = Twig\Extension\CoreExtension::round(((($context["count"] ?? null) / ($context["maxBucketSize"] ?? null)) * 9), 0, "ceil");
                                // line 80
                                yield "                                                            ";
                            }
                            // line 81
                            yield "                                                            ";
                            if ((($context["count"] ?? null) == 1)) {
                                // line 82
                                yield "                                                                ";
                                $context["submissionText"] = "submission";
                                // line 83
                                yield "                                                            ";
                            } else {
                                // line 84
                                yield "                                                                ";
                                $context["submissionText"] = "submissions";
                                // line 85
                                yield "                                                            ";
                            }
                            // line 86
                            yield "                                                            ";
                            if ((( !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "freezeData", [], "any", false, false, false, 86), "showFinal", [], "any", false, false, false, 86) && CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "freezetime", [], "any", false, false, false, 86)) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["stat"] ?? null), "end", [], "any", false, false, false, 86), "timestamp", [], "any", false, false, false, 86) >= CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "freezetime", [], "any", false, false, false, 86)))) {
                                // line 87
                                yield "                                                                ";
                                $context["maxBucketSize"] = max(1, CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "maxBucketSizeCorrect", [], "any", false, false, false, 87), CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "maxBucketSizeIncorrect", [], "any", false, false, false, 87));
                                // line 88
                                yield "                                                                ";
                                $context["bucket"] = Twig\Extension\CoreExtension::round(((($context["count"] ?? null) / ($context["maxBucketSize"] ?? null)) * 9), 0, "ceil");
                                // line 89
                                yield "                                                                ";
                                $context["itemClass"] = (("frozen" . "-") . $context["bucket"]);
                                // line 90
                                yield "                                                                ";
                                $context["label"] = (((($context["count"] ?? null) . " ") . ($context["submissionText"] ?? null)) . " in freeze");
                                // line 91
                                yield "                                                            ";
                            } else {
                                // line 92
                                yield "                                                                ";
                                $context["itemClass"] = ((($context["index"] ?? null) . "-") . $context["bucket"]);
                                // line 93
                                yield "                                                                ";
                                $context["label"] = ((((($context["count"] ?? null) . " ") . ($context["index"] ?? null)) . " ") . ($context["submissionText"] ?? null));
                                // line 94
                                yield "                                                            ";
                            }
                            // line 95
                            yield "                                                            <div
                                                                class=\"problem-stats-item ";
                            // line 96
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["itemClass"] ?? null), "html", null, true);
                            yield "\"
                                                                data-bs-toggle=\"tooltip\"
                                                                data-bs-placement=\"top\"
                                                                data-bs-html=\"true\"
                                                                title=\"Between ";
                            // line 100
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printtime(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["stat"] ?? null), "start", [], "any", false, false, false, 100), "timestamp", [], "any", false, false, false, 100), null, ($context["contest"] ?? null)), "html", null, true);
                            yield " and ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printtime(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["stat"] ?? null), "end", [], "any", false, false, false, 100), "timestamp", [], "any", false, false, false, 100), null, ($context["contest"] ?? null)), "html", null, true);
                            yield ":<br/>";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["label"] ?? null), "html", null, true);
                            yield "\">
                                                            </div>
                                                        ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['bucket'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 103
                        yield "                                                    </div>
                                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['correct'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 105
                    yield "                                            </div>
                                            <div>
                                                <br/>
                                            </div>
                                        ";
                }
                // line 110
                yield "
                                        <div class=\"text-center\">
                                            ";
                // line 112
                if ((($tmp = ((array_key_exists("show_submit_button", $context)) ? (Twig\Extension\CoreExtension::default(($context["show_submit_button"] ?? null), false)) : (false))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 113
                    yield "                                                ";
                    if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_JURY") || ( !(null === ($context["current_team_contest"] ?? null)) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["current_team_contest"] ?? null), "freezeData", [], "any", false, false, false, 113), "started", [], "any", false, false, false, 113)))) {
                        // line 114
                        yield "                                                    <a class=\"justify-content-center\" data-ajax-modal data-ajax-modal-after=\"initSubmitModal\" href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_submit", ["problem" => CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 114)]), "html", null, true);
                        yield "\">
                                                        <span class=\"btn btn-success\">
                                                            <i class=\"fas fa-cloud-upload-alt\"></i> Submit
                                                        </span>
                                                    </a>
                                                ";
                    } else {
                        // line 120
                        yield "                                                    <a class=\"justify-content-center\">
                                                        <span class=\"btn btn-success disabled\" disabled>
                                                            <i class=\"fas fa-cloud-upload-alt\"></i> Submit
                                                        </span>
                                                    </a>
                                                ";
                    }
                    // line 126
                    yield "                                            ";
                }
                // line 127
                yield "
                                            ";
                // line 128
                $context["clarificationsCount"] = 0;
                // line 129
                yield "                                            ";
                $context["unseenClarificationCount"] = 0;
                // line 130
                yield "                                            ";
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["clarifications"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 130), [], "array", true, true, false, 130)) {
                    // line 131
                    yield "                                                ";
                    $context["clarificationsCount"] = Twig\Extension\CoreExtension::length($this->env->getCharset(), (($_v4 = ($context["clarifications"] ?? null)) && is_array($_v4) || $_v4 instanceof ArrayAccess ? ($_v4[CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 131)] ?? null) : null));
                    // line 132
                    yield "                                                ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable((($_v5 = ($context["clarifications"] ?? null)) && is_array($_v5) || $_v5 instanceof ArrayAccess ? ($_v5[CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 132)] ?? null) : null));
                    foreach ($context['_seq'] as $context["_key"] => $context["clar"]) {
                        // line 133
                        yield "                                                    ";
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["team"] ?? null), "unreadClarifications", [], "any", false, false, false, 133), "contains", [$context["clar"]], "method", false, false, false, 133)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 134
                            yield "                                                        ";
                            $context["unseenClarificationCount"] = (($context["unseenClarificationCount"] ?? null) + 1);
                            // line 135
                            yield "                                                    ";
                        }
                        // line 136
                        yield "                                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['clar'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 137
                    yield "                                            ";
                }
                // line 138
                yield "                                            ";
                if ((($context["clarificationsCount"] ?? null) > 0)) {
                    // line 139
                    yield "                                                <a data-ajax-modal class=\"btn btn-secondary\" role=\"button\"
                                                   href=\"";
                    // line 140
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_clarification_by_prob", ["probId" => CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 140)]), "html", null, true);
                    yield "\">
                                                    <i class=\"fas fa-question-circle\"></i>
                                                    ";
                    // line 142
                    if ((($context["clarificationsCount"] ?? null) > 0)) {
                        // line 143
                        yield "                                                        ";
                        $context["badgeClass"] = "text-bg-info";
                        // line 144
                        yield "                                                        ";
                        if ((($context["unseenClarificationCount"] ?? null) > 0)) {
                            // line 145
                            yield "                                                            ";
                            $context["badgeClass"] = "text-bg-danger";
                            // line 146
                            yield "                                                        ";
                        }
                        // line 147
                        yield "                                                        <span class=\"badge ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["badgeClass"] ?? null), "html", null, true);
                        yield "\">";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["clarificationsCount"] ?? null), "html", null, true);
                        yield "</span>
                                                    ";
                    }
                    // line 149
                    yield "                                                    clarifications
                                                </a>
                                            ";
                }
                // line 152
                yield "
                                            <div style=\"margin-top: 10px;\">
                                            </div>

                                            ";
                // line 156
                if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 156), "problemstatementType", [], "any", false, false, false, 156))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 157
                    yield "                                                <a class=\"btn btn-secondary\" role=\"button\"
                                                   href=\"";
                    // line 158
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(($context["problem_statement_path"] ?? null), ["probId" => CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 158)]), "html", null, true);
                    yield "\">
                                                    <i class=\"fas fa-file-";
                    // line 159
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 159), "problemstatementType", [], "any", false, false, false, 159), "html", null, true);
                    yield "\"></i>
                                                    statement
                                                </a>
                                            ";
                }
                // line 163
                yield "
                                            ";
                // line 164
                if ((($context["numsamples"] ?? null) > 0)) {
                    // line 165
                    yield "                                                <a class=\"btn btn-secondary\" role=\"button\"
                                                   href=\"";
                    // line 166
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(($context["problem_sample_zip_path"] ?? null), ["probId" => CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 166)]), "html", null, true);
                    yield "\">
                                                    <i class=\"fas fa-file-archive\"></i> samples
                                                </a>
                                            ";
                }
                // line 170
                yield "                                        </div>

                                        ";
                // line 172
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 172), "attachments", [], "any", false, false, false, 172)) > 0)) {
                    // line 173
                    yield "                                            <hr/>
                                            <ol class=\"text-center list-group list-group-flush\">
                                                ";
                    // line 175
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "problem", [], "any", false, false, false, 175), "attachments", [], "any", false, false, false, 175));
                    foreach ($context['_seq'] as $context["_key"] => $context["attachment"]) {
                        // line 176
                        yield "                                                    <li class=\"list-group-item\">
                                                        <a class=\"btn btn-outline-secondary\" role=\"button\"
                                                           href=\"";
                        // line 178
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(($context["problem_attachment_path"] ?? null), ["probId" => CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 178), "attachmentId" => CoreExtension::getAttribute($this->env, $this->source, $context["attachment"], "attachmentid", [], "any", false, false, false, 178)]), "html", null, true);
                        yield "\">
                                                            <i class=\"";
                        // line 179
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->fileTypeIcon(CoreExtension::getAttribute($this->env, $this->source, $context["attachment"], "type", [], "any", false, false, false, 179)), "html", null, true);
                        yield "\"></i> ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attachment"], "name", [], "any", false, false, false, 179), "html", null, true);
                        yield "
                                                        </a>
                                                    </li>
                                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['attachment'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 183
                    yield "                                            </ol>
                                        ";
                }
                // line 185
                yield "
                                    </div>
                                </div>
                </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['problem'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 190
            yield "        </div>

        ";
            // line 192
            if ((($context["showLimits"] ?? null) && ($context["timeFactorDiffers"] ?? null))) {
                // line 193
                yield "            <div class=\"row\">
                <div class=\"col-md-12 my-sm-3\">
                    <div class=\" alert alert-secondary\" role=\"alert\">
                        * language time factors apply
                    </div>
                </div>
            </div>
        ";
            }
            // line 201
            yield "    </div>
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
        return "partials/problem_list.html.twig";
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
        return array (  528 => 201,  518 => 193,  516 => 192,  512 => 190,  502 => 185,  498 => 183,  486 => 179,  482 => 178,  478 => 176,  474 => 175,  470 => 173,  468 => 172,  464 => 170,  457 => 166,  454 => 165,  452 => 164,  449 => 163,  442 => 159,  438 => 158,  435 => 157,  433 => 156,  427 => 152,  422 => 149,  414 => 147,  411 => 146,  408 => 145,  405 => 144,  402 => 143,  400 => 142,  395 => 140,  392 => 139,  389 => 138,  386 => 137,  380 => 136,  377 => 135,  374 => 134,  371 => 133,  366 => 132,  363 => 131,  360 => 130,  357 => 129,  355 => 128,  352 => 127,  349 => 126,  341 => 120,  331 => 114,  328 => 113,  326 => 112,  322 => 110,  315 => 105,  308 => 103,  295 => 100,  288 => 96,  285 => 95,  282 => 94,  279 => 93,  276 => 92,  273 => 91,  270 => 90,  267 => 89,  264 => 88,  261 => 87,  258 => 86,  255 => 85,  252 => 84,  249 => 83,  246 => 82,  243 => 81,  240 => 80,  237 => 79,  234 => 78,  231 => 77,  228 => 76,  225 => 75,  222 => 74,  219 => 73,  216 => 72,  213 => 71,  210 => 70,  207 => 69,  204 => 68,  201 => 67,  197 => 66,  194 => 65,  190 => 64,  187 => 63,  185 => 62,  179 => 59,  176 => 58,  170 => 55,  167 => 54,  163 => 52,  161 => 51,  157 => 50,  153 => 48,  150 => 47,  148 => 46,  143 => 44,  137 => 41,  132 => 38,  129 => 37,  126 => 36,  123 => 35,  121 => 34,  118 => 33,  114 => 32,  110 => 30,  104 => 26,  102 => 25,  99 => 24,  95 => 22,  93 => 21,  89 => 19,  82 => 15,  78 => 14,  75 => 13,  72 => 12,  69 => 11,  66 => 10,  63 => 9,  60 => 8,  58 => 7,  54 => 6,  50 => 4,  48 => 3,  45 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "partials/problem_list.html.twig", "/opt/domjudge/domserver/webapp/templates/partials/problem_list.html.twig");
    }
}
