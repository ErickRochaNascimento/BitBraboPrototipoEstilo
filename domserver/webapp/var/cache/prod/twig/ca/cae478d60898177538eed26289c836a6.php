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

/* team/partials/index_content.html.twig */
class __TwigTemplate_6e3933d252c1bef5d945527e0db6d307 extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "team/partials/index_content.html.twig"));

        // line 1
        if (Twig\Extension\CoreExtension::testEmpty(($context["contest"] ?? null))) {
            // line 2
            yield "    <h1 id=\"teamwelcome\" class=\"text-center\">Welcome team <span id=\"teamwelcometeam\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["team"] ?? null), "effectiveName", [], "any", false, false, false, 2), "html", null, true);
            yield "</span>!</h1>
    <h2 id=\"contestnotstarted\" class=\"text-center\">There's no active contest for you (yet).</h2>
";
        } elseif ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 4
($context["contest"] ?? null), "freezeData", [], "any", false, false, false, 4), "started", [], "any", false, false, false, 4)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 5
            yield "    <h1 id=\"teamwelcome\" class=\"text-center\">Welcome team <span id=\"teamwelcometeam\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["team"] ?? null), "effectiveName", [], "any", false, false, false, 5), "html", null, true);
            yield "</span>!</h1>
    <h2 id=\"contestnotstarted\" class=\"text-center\">
        Contest ";
            // line 7
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printContestStart(($context["contest"] ?? null)), "html", null, true);
            yield "
    </h2>
";
        } else {
            // line 10
            yield "
    <div id=\"teamscoresummary\">
        ";
            // line 12
            $context["displayRank"] =  !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "freezeData", [], "any", false, false, false, 12), "showFrozen", [], "any", false, false, false, 12);
            // line 13
            yield "        ";
            yield from $this->load("partials/scoreboard_table.html.twig", 13)->unwrap()->yield(CoreExtension::merge($context, ["displayRank" => ($context["displayRank"] ?? null), "jury" => false, "public" => false]));
            // line 14
            yield "    </div>

    <div class=\"mt-4\" data-flash-messages>
        ";
            // line 17
            yield from $this->load("partials/messages.html.twig", 17)->unwrap()->yield($context);
            // line 18
            yield "        ";
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "allowSubmit", [], "any", false, false, false, 18)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 19
                yield "            ";
                yield from $this->load("partials/alert.html.twig", 19)->unwrap()->yield(CoreExtension::merge($context, ["type" => "danger", "message" => "Submissions (temporarily) disabled."]));
                // line 20
                yield "        ";
            }
            // line 21
            yield "    </div>

    <div class=\"row\">
        <div class=\"col\">
            <h1 class=\"teamoverview\">Submissions</h1>

            ";
            // line 27
            yield from $this->load("team/partials/submission_list.html.twig", 27)->unwrap()->yield($context);
            // line 28
            yield "        </div>
        <div class=\"col\">
            <h1 class=\"teamoverview\">Clarifications</h1>
            ";
            // line 31
            if (Twig\Extension\CoreExtension::testEmpty(($context["clarifications"] ?? null))) {
                // line 32
                yield "                <p class=\"nodata\">No clarifications.</p>
            ";
            } else {
                // line 34
                yield "                ";
                yield from $this->load("team/partials/clarification_list.html.twig", 34)->unwrap()->yield(CoreExtension::merge($context, ["clarifications" => ($context["clarifications"] ?? null)]));
                // line 35
                yield "            ";
            }
            // line 36
            yield "
            <h1 class=\"teamoverview\">Clarification Requests</h1>
            ";
            // line 38
            if (Twig\Extension\CoreExtension::testEmpty(($context["clarificationRequests"] ?? null))) {
                // line 39
                yield "                <p class=\"nodata\">No clarification request.</p>
            ";
            } else {
                // line 41
                yield "                ";
                yield from $this->load("team/partials/clarification_list.html.twig", 41)->unwrap()->yield(CoreExtension::merge($context, ["clarifications" => ($context["clarificationRequests"] ?? null)]));
                // line 42
                yield "            ";
            }
            // line 43
            yield "
            <div class=\"m-1\">
                <a href=\"";
            // line 45
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_clarification_add");
            yield "\" class=\"btn btn-secondary btn-sm\" data-ajax-modal data-ajax-modal-after=\"initModalClarificationPreviewAdd\">
                    Request clarification
                </a>
            </div>
        </div>
    </div>
";
        }
        // line 52
        yield "
";
        // line 53
        if ((array_key_exists("ajax", $context) && ($context["ajax"] ?? null))) {
            // line 54
            yield "    ";
            yield from $this->load("partials/scoreboard_progress_bar.html.twig", 54)->unwrap()->yield(CoreExtension::merge($context, ["margin" =>  -9, "contest" => ($context["current_team_contest"] ?? null)]));
        }
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "team/partials/index_content.html.twig";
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
        return array (  154 => 54,  152 => 53,  149 => 52,  139 => 45,  135 => 43,  132 => 42,  129 => 41,  125 => 39,  123 => 38,  119 => 36,  116 => 35,  113 => 34,  109 => 32,  107 => 31,  102 => 28,  100 => 27,  92 => 21,  89 => 20,  86 => 19,  83 => 18,  81 => 17,  76 => 14,  73 => 13,  71 => 12,  67 => 10,  61 => 7,  55 => 5,  53 => 4,  47 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "team/partials/index_content.html.twig", "/opt/domjudge/domserver/webapp/templates/team/partials/index_content.html.twig");
    }
}
