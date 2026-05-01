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

/* team/partials/submission_list.html.twig */
class __TwigTemplate_fa98fcb9bbe6c1bffdddc4d015dc0d1f extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "team/partials/submission_list.html.twig"));

        // line 3
        yield "
";
        // line 4
        if (Twig\Extension\CoreExtension::testEmpty(($context["submissions"] ?? null))) {
            // line 5
            yield "    <div class=\"alert alert-warning\">No submissions</div>
";
        } else {
            // line 7
            yield "    <table class=\"data-table table table-hover table-striped table-sm submissions-table\">
        <thead class=\"thead-light\">
        <tr>
            <th scope=\"col\">time</th>
            <th scope=\"col\">problem</th>
            <th scope=\"col\">lang</th>
            <th scope=\"col\">result</th>
            ";
            // line 14
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "getRuntimeAsScoreTiebreaker", [], "method", false, false, false, 14)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 15
                yield "                <th scope=\"col\">runtime</th>
            ";
            }
            // line 17
            yield "            ";
            if ((($tmp = ($context["allowDownload"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 18
                yield "                <th scope=\"col\"></th>
            ";
            }
            // line 20
            yield "        </tr>
        </thead>
        <tbody>";
            // line 23
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["submissions"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["submission"]) {
                // line 24
                yield "            ";
                $context["link"] = null;
                // line 25
                yield "            ";
                if (((((((CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submittime", [], "any", false, false, false, 25) < CoreExtension::getAttribute($this->env, $this->source, ($context["current_team_contest"] ?? null), "endtime", [], "any", false, false, false, 25)) || ($context["showTooLateResult"] ?? null)) && CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "result", [], "any", false, false, false, 25)) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 25), "first", [], "any", false, false, false, 25))) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 25), "first", [], "any", false, false, false, 25), "result", [], "any", false, false, false, 25))) && ( !($context["verificationRequired"] ?? null) || CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 25), "first", [], "any", false, false, false, 25), "verified", [], "any", false, false, false, 25)))) {
                    // line 26
                    yield "                ";
                    $context["link"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_submission", ["submitId" => CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submitid", [], "any", false, false, false, 26)]);
                    // line 27
                    yield "            ";
                }
                // line 28
                yield "
            ";
                // line 29
                $context["classes"] = "";
                // line 30
                yield "            ";
                if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "valid", [], "any", false, false, false, 30)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 31
                    yield "                ";
                    $context["classes"] = (($context["classes"] ?? null) . " ignore");
                    // line 32
                    yield "            ";
                }
                // line 33
                yield "            ";
                if ((Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 33), "first", [], "any", false, false, false, 33)) ||  !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 33), "first", [], "any", false, false, false, 33), "seen", [], "any", false, false, false, 33))) {
                    // line 34
                    yield "                ";
                    $context["classes"] = (($context["classes"] ?? null) . " unseen");
                    // line 35
                    yield "            ";
                }
                // line 36
                yield "            <tr class=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["classes"] ?? null), "html", null, true);
                yield "\">
                <td>
                    <a data-ajax-modal data-ajax-modal-after=\"markSeen\" ";
                // line 38
                if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                    yield "\"";
                }
                yield ">
                        ";
                // line 39
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printtime(CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submittime", [], "any", false, false, false, 39), null, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "contest", [], "any", false, false, false, 39)), "html", null, true);
                yield "
                    </a>
                </td>
                <td class=\"probid\">
                    <a data-ajax-modal data-ajax-modal-after=\"markSeen\" ";
                // line 43
                if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                    yield "\"";
                }
                yield " title=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "problem", [], "any", false, false, false, 43), "name", [], "any", false, false, false, 43), "html", null, true);
                yield "\">
                        ";
                // line 44
                yield $this->extensions['App\Twig\TwigExtension']->problemBadge(CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "contestProblem", [], "any", false, false, false, 44));
                yield "
                    </a>
                </td>
                <td class=\"langid\">
                    <a data-ajax-modal data-ajax-modal-after=\"markSeen\" ";
                // line 48
                if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                    yield "\"";
                }
                yield " title=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "language", [], "any", false, false, false, 48), "name", [], "any", false, false, false, 48), "html", null, true);
                yield "\">
                        ";
                // line 49
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "language", [], "any", false, false, false, 49), "langid", [], "any", false, false, false, 49), "html", null, true);
                yield "
                    </a>
                </td>
                <td>
                    <a data-ajax-modal data-ajax-modal-after=\"markSeen\" ";
                // line 53
                if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                    yield "\"";
                }
                yield ">";
                // line 54
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submittime", [], "any", false, false, false, 54) >= CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "contest", [], "any", false, false, false, 54), "endtime", [], "any", false, false, false, 54))) {
                    // line 55
                    yield "                            ";
                    yield $this->extensions['App\Twig\TwigExtension']->printResult("too-late");
                }
                // line 57
                if (((CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submittime", [], "any", false, false, false, 57) < CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "contest", [], "any", false, false, false, 57), "endtime", [], "any", false, false, false, 57)) || ($context["showTooLateResult"] ?? null))) {
                    // line 58
                    if ((CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submittime", [], "any", false, false, false, 58) >= CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "contest", [], "any", false, false, false, 58), "endtime", [], "any", false, false, false, 58))) {
                        // line 59
                        yield "                                /
                            ";
                    }
                    // line 61
                    if ((Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 61), "first", [], "any", false, false, false, 61)) || Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 61), "first", [], "any", false, false, false, 61), "result", [], "any", false, false, false, 61)))) {
                        // line 62
                        yield $this->extensions['App\Twig\TwigExtension']->printResult("");
                    } elseif ((                    // line 63
($context["verificationRequired"] ?? null) &&  !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 63), "first", [], "any", false, false, false, 63), "verified", [], "any", false, false, false, 63))) {
                        // line 64
                        yield $this->extensions['App\Twig\TwigExtension']->printResult("");
                    } else {
                        // line 66
                        yield $this->extensions['App\Twig\TwigExtension']->printResult(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 66), "first", [], "any", false, false, false, 66), "result", [], "any", false, false, false, 66));
                    }
                }
                // line 69
                yield "                    </a>
                </td>
        ";
                // line 71
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "getRuntimeAsScoreTiebreaker", [], "method", false, false, false, 71)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 72
                    yield "                <td>
                    <a data-ajax-modal data-ajax-modal-after=\"markSeen\" ";
                    // line 73
                    if ((($tmp = ($context["link"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["link"] ?? null), "html", null, true);
                        yield "\"";
                    }
                    yield ">
                        ";
                    // line 74
                    if ((($context["link"] ?? null) && (CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "getResult", [], "method", false, false, false, 74) == "correct"))) {
                        // line 75
                        yield "                            ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::sprintf("%0.3f s", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "judgings", [], "any", false, false, false, 75), "first", [], "any", false, false, false, 75), "getMaxRuntime", [], "method", false, false, false, 75)), "html", null, true);
                        yield "
                        ";
                    } else {
                        // line 77
                        yield "                            -
                        ";
                    }
                    // line 79
                    yield "                    </a>
                </td>
        ";
                }
                // line 82
                yield "        ";
                if ((($tmp = ($context["allowDownload"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 83
                    yield "                <td>
                    <a title=\"Download submission ZIP\" aria-label=\"download submission zip\" class=\"btn btn-light\" href=\"";
                    // line 84
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_submission_download", ["submitId" => CoreExtension::getAttribute($this->env, $this->source, $context["submission"], "submitid", [], "any", false, false, false, 84)]), "html", null, true);
                    yield "\">
                        <i class=\"fa fa-file-archive\"></i>
                    </a>
                </td>
        ";
                }
                // line 89
                yield "            </tr>";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['submission'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 91
            yield "        </tbody>
    </table>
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
        return "team/partials/submission_list.html.twig";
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
        return array (  262 => 91,  256 => 89,  248 => 84,  245 => 83,  242 => 82,  237 => 79,  233 => 77,  227 => 75,  225 => 74,  217 => 73,  214 => 72,  212 => 71,  208 => 69,  204 => 66,  201 => 64,  199 => 63,  197 => 62,  195 => 61,  191 => 59,  189 => 58,  187 => 57,  183 => 55,  181 => 54,  174 => 53,  167 => 49,  157 => 48,  150 => 44,  140 => 43,  133 => 39,  125 => 38,  119 => 36,  116 => 35,  113 => 34,  110 => 33,  107 => 32,  104 => 31,  101 => 30,  99 => 29,  96 => 28,  93 => 27,  90 => 26,  87 => 25,  84 => 24,  80 => 23,  76 => 20,  72 => 18,  69 => 17,  65 => 15,  63 => 14,  54 => 7,  50 => 5,  48 => 4,  45 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "team/partials/submission_list.html.twig", "/opt/domjudge/domserver/webapp/templates/team/partials/submission_list.html.twig");
    }
}
