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

/* partials/scoreboard_summary.html.twig */
class __TwigTemplate_be00824b1bb9c4f10bc881e312e8aa37 extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "partials/scoreboard_summary.html.twig"));

        // line 1
        if ((null === ($context["limitToTeamIds"] ?? null))) {
            // line 2
            yield "    ";
            if ((($context["showTeamSubmissions"] ?? null) || ($context["jury"] ?? null))) {
                // line 3
                yield "        <tr style=\"border-top: 2px solid black;\">
            ";
                // line 4
                $context["summaryColspan"] = 2;
                // line 5
                yield "            ";
                if ((($tmp = ($context["showAffiliationLogos"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 6
                    yield "                ";
                    $context["summaryColspan"] = (($context["summaryColspan"] ?? null) + 1);
                    // line 7
                    yield "            ";
                }
                // line 8
                yield "            ";
                if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 9
                    yield "                ";
                    $context["summaryColspan"] = (($context["summaryColspan"] ?? null) + 1);
                    // line 10
                    yield "                ";
                    if ((($tmp = ($context["medalsEnabled"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 11
                        yield "                    ";
                        $context["summaryColspan"] = (($context["summaryColspan"] ?? null) + 1);
                        // line 12
                        yield "                ";
                    }
                    // line 13
                    yield "            ";
                }
                // line 14
                yield "            ";
                if ((($tmp = ($context["public"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 15
                    yield "                ";
                    $context["summaryColspan"] = (($context["summaryColspan"] ?? null) + 1);
                    // line 16
                    yield "            ";
                }
                // line 17
                yield "            <td class=\"scoresummary\" title=\"Summary\" colspan=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["summaryColspan"] ?? null), "html", null, true);
                yield "\">Summary</td>
            ";
                // line 18
                if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 19
                    yield "                ";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "showPoints", [], "any", false, false, false, 19)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 20
                        yield "                    <td class=\"scorenc\"></td>
                ";
                    } else {
                        // line 22
                        yield "                    <td title=\"total solved\" class=\"scorenc\">
                        ";
                        // line 23
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "summary", [], "any", false, false, false, 23), "numberOfPoints", [($context["sortOrder"] ?? null)], "method", false, false, false, 23), "html", null, true);
                        yield "
                    </td>
                ";
                    }
                    // line 26
                    yield "                ";
                    if ((($tmp =  !($context["scoringScoreboard"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 27
                        yield "                    <td></td>
                ";
                    }
                    // line 29
                    yield "            ";
                }
                // line 30
                yield "            ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "problems", [], "any", false, false, false, 30));
                foreach ($context['_seq'] as $context["_key"] => $context["problem"]) {
                    // line 31
                    yield "                ";
                    $context["summary"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["scoreboard"] ?? null), "summary", [], "any", false, false, false, 31), "problem", [CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 31)], "method", false, false, false, 31);
                    // line 32
                    yield "                <td style=\"text-align: left;\">
                    ";
                    // line 33
                    $context["link"] = null;
                    // line 34
                    yield "                    ";
                    if ((($tmp = ($context["jury"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 35
                        yield "                        ";
                        $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_problem", ["probId" => CoreExtension::getAttribute($this->env, $this->source, $context["problem"], "probid", [], "any", false, false, false, 35)]);
                        // line 36
                        yield "                    ";
                    }
                    // line 37
                    yield "                    <a ";
                    if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                        yield "\"";
                    }
                    yield ">
                        <i class=\"fas fa-thumbs-up fa-fw\"></i>
                        <span class=\"submcorrect\" style=\"font-size:90%;\" title=\"number of accepted submissions\">
                                ";
                    // line 40
                    yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "numSubmissionsCorrect", [], "any", false, true, false, 40), ($context["sortOrder"] ?? null), [], "array", true, true, false, 40) &&  !(null === (($_v0 = CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "numSubmissionsCorrect", [], "any", false, false, false, 40)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[($context["sortOrder"] ?? null)] ?? null) : null)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v1 = CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "numSubmissionsCorrect", [], "any", false, false, false, 40)) && is_array($_v1) || $_v1 instanceof ArrayAccess ? ($_v1[($context["sortOrder"] ?? null)] ?? null) : null), "html", null, true)) : (0));
                    yield "
                            </span>
                        <br/>

                        <i class=\"fas fa-thumbs-down fa-fw\"></i>
                        <span class=\"submreject\" style=\"font-size:90%;\" title=\"number of rejected submissions\">
                                ";
                    // line 46
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "numSubmissions", [], "any", false, true, false, 46), ($context["sortOrder"] ?? null), [], "array", true, true, false, 46) &&  !(null === (($_v2 = CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "numSubmissions", [], "any", false, false, false, 46)) && is_array($_v2) || $_v2 instanceof ArrayAccess ? ($_v2[($context["sortOrder"] ?? null)] ?? null) : null)))) ? ((($_v3 = CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "numSubmissions", [], "any", false, false, false, 46)) && is_array($_v3) || $_v3 instanceof ArrayAccess ? ($_v3[($context["sortOrder"] ?? null)] ?? null) : null)) : (0)) - (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "numSubmissionsCorrect", [], "any", false, true, false, 46), ($context["sortOrder"] ?? null), [], "array", true, true, false, 46) &&  !(null === (($_v4 = CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "numSubmissionsCorrect", [], "any", false, false, false, 46)) && is_array($_v4) || $_v4 instanceof ArrayAccess ? ($_v4[($context["sortOrder"] ?? null)] ?? null) : null)))) ? ((($_v5 = CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "numSubmissionsCorrect", [], "any", false, false, false, 46)) && is_array($_v5) || $_v5 instanceof ArrayAccess ? ($_v5[($context["sortOrder"] ?? null)] ?? null) : null)) : (0))), "html", null, true);
                    yield "
                            </span>
                        <br/>

                        <i class=\"fas fa-question-circle fa-fw\"></i>
                        <span class=\"submpend\" style=\"font-size:90%;\" title=\"number of pending submissions\">
                                ";
                    // line 52
                    yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "numSubmissionsPending", [], "any", false, true, false, 52), ($context["sortOrder"] ?? null), [], "array", true, true, false, 52) &&  !(null === (($_v6 = CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "numSubmissionsPending", [], "any", false, false, false, 52)) && is_array($_v6) || $_v6 instanceof ArrayAccess ? ($_v6[($context["sortOrder"] ?? null)] ?? null) : null)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v7 = CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "numSubmissionsPending", [], "any", false, false, false, 52)) && is_array($_v7) || $_v7 instanceof ArrayAccess ? ($_v7[($context["sortOrder"] ?? null)] ?? null) : null), "html", null, true)) : (0));
                    yield "
                            </span>
                        <br/>

                        <i class=\"fas fa-clock fa-fw\"></i>
                        <span style=\"font-size:90%;\" title=\"first solved\">
                            ";
                    // line 58
                    if ((($tmp =  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "bestTimeInMinutes", [($context["sortOrder"] ?? null)], "method", false, false, false, 58))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 59
                        yield "                                ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["summary"] ?? null), "bestTimeInMinutes", [($context["sortOrder"] ?? null)], "method", false, false, false, 59), "html", null, true);
                        yield "min
                            ";
                    } else {
                        // line 61
                        yield "                                n/a
                            ";
                    }
                    // line 63
                    yield "                        </span>
                    </a>
                </td>
            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['problem'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 67
                yield "        </tr>
    ";
            }
        }
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "partials/scoreboard_summary.html.twig";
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
        return array (  205 => 67,  196 => 63,  192 => 61,  186 => 59,  184 => 58,  175 => 52,  166 => 46,  157 => 40,  146 => 37,  143 => 36,  140 => 35,  137 => 34,  135 => 33,  132 => 32,  129 => 31,  124 => 30,  121 => 29,  117 => 27,  114 => 26,  108 => 23,  105 => 22,  101 => 20,  98 => 19,  96 => 18,  91 => 17,  88 => 16,  85 => 15,  82 => 14,  79 => 13,  76 => 12,  73 => 11,  70 => 10,  67 => 9,  64 => 8,  61 => 7,  58 => 6,  55 => 5,  53 => 4,  50 => 3,  47 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "partials/scoreboard_summary.html.twig", "/opt/domjudge/domserver/webapp/templates/partials/scoreboard_summary.html.twig");
    }
}
